<?php

namespace Tests\Feature;

use App\Support\UserManual\UserManualIndex;
use App\Support\UserManual\UserManualRenderer;
use App\Support\UserManual\UserManualRepository;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use Symfony\Component\Yaml\Yaml;
use Tests\TestCase;

class UserManualRepositoryTest extends TestCase
{
    private string $pagesPath;

    protected function setUp(): void
    {
        parent::setUp();

        $this->pagesPath = storage_path('framework/testing/user-manual-'.Str::random(12));
        File::ensureDirectoryExists($this->pagesPath);
    }

    protected function tearDown(): void
    {
        File::deleteDirectory($this->pagesPath);

        parent::tearDown();
    }

    public function test_only_published_and_listed_pages_are_listed_in_order(): void
    {
        $this->writePage('beta', ['summary' => 'Beta', 'order' => 20]);
        $this->writePage('alpha', ['summary' => 'Alpha', 'order' => 10]);
        $this->writePage('oculta', ['listed' => false]);
        $this->writePage('borrador', ['status' => 'draft']);

        $repository = $this->repository();
        $pages = $repository->list();

        $this->assertSame(['alpha', 'beta'], array_column($pages, 'id'));
        $this->assertSame('Alpha', $pages[0]['summary']);
        $this->assertSame(10, $pages[0]['order']);
        $this->assertNotNull($repository->find('oculta'));
        $this->assertNull($repository->find('borrador'));
    }

    public function test_context_lookup_falls_back_to_general_for_a_draft_or_missing_page(): void
    {
        $this->writePage('general', ['summary' => 'General', 'order' => 999, 'listed' => false]);
        $this->writePage('comges', ['status' => 'draft']);
        $this->writePage('publicada', ['summary' => 'Publicada']);

        $repository = $this->repository();

        $this->assertSame('general', $repository->findForContext('comges')?->id);
        $this->assertSame('general', $repository->findForContext('no-existe')?->id);
        $this->assertSame('publicada', $repository->findForContext('publicada')?->id);
    }

    public function test_context_lookup_returns_null_when_there_is_no_fallback_page(): void
    {
        $this->writePage('comges', ['status' => 'draft']);

        $this->assertNull($this->repository()->findForContext('comges'));
    }

    private function repository(): UserManualRepository
    {
        return new UserManualRepository(
            new UserManualIndex,
            new UserManualRenderer,
            $this->pagesPath,
        );
    }

    /**
     * @param  array<string, mixed>  $overrides
     */
    private function writePage(string $id, array $overrides = []): void
    {
        $frontMatter = array_merge([
            'id' => $id,
            'title' => Str::headline($id),
            'summary' => 'Resumen de '.$id,
            'status' => 'published',
            'owner' => 'Test',
            'updated_at' => '2026-12-29',
            'order' => 10,
        ], $overrides);

        File::put(
            $this->pagesPath.'/'.$id.'.md',
            "---\n".Yaml::dump($frontMatter)."---\n\n## Objetivo\n\nContenido de prueba.",
        );
    }
}
