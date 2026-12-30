<?php

namespace Tests\Feature;

use App\Http\Controllers\UserManualController;
use App\Models\CenHieDependency;
use App\Models\Role;
use App\Models\User;
use App\Models\Year;
use App\Support\UserManual\UserManualIndex;
use App\Support\UserManual\UserManualRenderer;
use App\Support\UserManual\UserManualRepository;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use Tests\TestCase;

class UserManualFeatureFlagTest extends TestCase
{
    use RefreshDatabase;

    private User $user;

    private Year $year;

    protected function setUp(): void
    {
        parent::setUp();

        $adminRole = Role::firstOrCreate(['name' => 'admin'], ['display_name' => 'Administrador']);

        $this->year = Year::unguarded(fn () => Year::create(['ano' => 2025, 'default' => 1]));

        CenHieDependency::unguarded(fn () => CenHieDependency::firstOrCreate(
            ['id' => 1],
            ['codigo' => 'SS01', 'nombre' => 'Servicio Test', 'tipo_dependencia' => 'SERVICIO']
        ));

        $this->user = User::factory()->create([
            'role_id' => $adminRole->id,
            'cen_hie_dependency_id' => 1,
        ]);
    }

    /** @test */
    public function user_manual_responds_with_not_found_when_feature_disabled(): void
    {
        config(['centinela.user_manual.enabled' => false]);

        $this->actingAs($this->user)
            ->withSession(['indicator_year' => $this->year])
            ->get(route('user-manual.index'))
            ->assertNotFound();

        $this->actingAs($this->user)
            ->withSession(['indicator_year' => $this->year])
            ->getJson(route('user-manual.context', ['path' => '/admin']))
            ->assertNotFound();
    }

    /** @test */
    public function user_manual_index_is_ok_when_feature_enabled(): void
    {
        config(['centinela.user_manual.enabled' => true]);

        $this->actingAs($this->user)
            ->withSession(['indicator_year' => $this->year])
            ->get(route('user-manual.index'))
            ->assertOk()
            ->assertSee('um-card-grid', false)
            ->assertSee('id="um-page-search"', false)
            ->assertSee('um-hero__title', false);
    }

    /** @test */
    public function user_manual_show_renders_the_page_hero_and_section_toc(): void
    {
        config(['centinela.user_manual.enabled' => true]);

        $this->actingAs($this->user)
            ->withSession(['indicator_year' => $this->year])
            ->get(route('user-manual.show', ['id' => 'comges']))
            ->assertOk()
            ->assertSee('um-hero__title', false)
            ->assertSee('um-toc', false)
            ->assertSee('um-section--intro', false)
            ->assertSee('um-section--roles', false)
            ->assertSee('um-section--related', false);
    }

    /** @test */
    public function user_manual_drawer_exposes_dialog_markup_and_loading_state(): void
    {
        config(['centinela.user_manual.enabled' => true]);

        $this->actingAs($this->user)
            ->withSession(['indicator_year' => $this->year])
            ->get(route('user-manual.index'))
            ->assertOk()
            ->assertSee('class="um-help-trigger"', false)
            ->assertSee('aria-controls="user-manual-drawer"', false)
            ->assertSee('aria-haspopup="dialog"', false)
            ->assertSee('role="dialog"', false)
            ->assertSee('aria-modal="true"', false)
            ->assertSee('id="user-manual-summary"', false)
            ->assertSee('um-skeleton', false);
    }

    /** @test */
    public function user_manual_context_resolves_centinela_dashboard_for_admin_home_path(): void
    {
        config(['centinela.user_manual.enabled' => true]);

        $this->actingAs($this->user)
            ->withSession(['indicator_year' => $this->year])
            ->getJson(route('user-manual.context', ['path' => '/admin']))
            ->assertOk()
            ->assertJson(['id' => 'centinela-dashboard']);

        $this->actingAs($this->user)
            ->withSession(['indicator_year' => $this->year])
            ->getJson(route('user-manual.context', ['path' => '/admin/']))
            ->assertOk()
            ->assertJson(['id' => 'centinela-dashboard']);
    }

    /** @test */
    public function user_manual_context_falls_back_to_general_for_unmapped_admin_path_without_route_name(): void
    {
        config(['centinela.user_manual.enabled' => true]);

        $this->actingAs($this->user)
            ->withSession(['indicator_year' => $this->year])
            ->getJson(route('user-manual.context', ['path' => '/admin/ruta-sin-ficha']))
            ->assertOk()
            ->assertJson(['id' => 'general']);
    }

    /** @test */
    public function user_manual_guest_is_redirected_to_login(): void
    {
        config(['centinela.user_manual.enabled' => true]);

        $this->get(route('user-manual.index'))
            ->assertRedirect(route('login'));
    }

    /** @test */
    public function user_manual_context_normalizes_the_app_url_base_path_for_the_dashboard(): void
    {
        $originalAppUrl = config('app.url');

        try {
            config([
                'centinela.user_manual.enabled' => true,
                'app.url' => 'https://example.test/centinela',
            ]);

            $request = Request::create('/admin/user-manual/context', 'GET', [
                'path' => '/centinela/admin',
            ]);
            $response = app(UserManualController::class)->context($request);

            $this->assertSame(200, $response->getStatusCode());
            $this->assertSame('centinela-dashboard', $response->getData(true)['id']);
        } finally {
            config(['app.url' => $originalAppUrl]);
        }
    }

    /** @test */
    public function user_manual_context_falls_back_when_the_rule_target_is_not_published_and_show_returns_not_found(): void
    {
        config(['centinela.user_manual.enabled' => true]);

        $pagesPath = storage_path('framework/testing/user-manual-'.Str::random(12));
        File::ensureDirectoryExists($pagesPath);

        try {
            File::put(
                $pagesPath.'/general.md',
                "---\nid: general\ntitle: Ayuda general\nstatus: published\nlisted: false\n---\n\n## General\n\nAyuda general.",
            );
            File::put(
                $pagesPath.'/comges.md',
                "---\nid: comges\ntitle: COMGES\nstatus: draft\n---\n\n## Borrador\n\nContenido en borrador.",
            );

            $this->app->instance(
                UserManualRepository::class,
                new UserManualRepository(new UserManualIndex, new UserManualRenderer, $pagesPath),
            );

            $this->actingAs($this->user)
                ->withSession(['indicator_year' => $this->year])
                ->getJson(route('user-manual.context', ['route_name' => 'voyager.compromisos.index']))
                ->assertOk()
                ->assertJson(['id' => 'general', 'title' => 'Ayuda general']);

            $this->actingAs($this->user)
                ->withSession(['indicator_year' => $this->year])
                ->get(route('user-manual.show', ['id' => 'comges']))
                ->assertNotFound();
        } finally {
            File::deleteDirectory($pagesPath);
        }
    }
}
