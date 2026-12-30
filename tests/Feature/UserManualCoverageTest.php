<?php

namespace Tests\Feature;

use App\Support\UserManual\UserManualIndex;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Route;
use Tests\TestCase;

class UserManualCoverageTest extends TestCase
{
    /** @var list<string> */
    private const NON_VIEW_ROUTES = [
        'voyager.login',
        'voyager.voyager_assets',
        'api.provinces.by.region',
        'api.communes.by.province',
        'setIndicatorYear',
    ];

    public function test_every_admin_view_route_resolves_to_a_manual_page(): void
    {
        $index = new UserManualIndex;
        $unresolved = [];
        $checked = 0;

        // Instantánea de `php artisan route:list --json` (GET/HEAD, admin/*, sin user-manual).
        // El entorno de PHPUnit no registra los BREAD dinámicos de Voyager, por eso la lista es un fixture.
        $routes = json_decode(File::get(base_path('tests/Fixtures/user-manual/admin-routes.json')), true);
        $this->assertIsArray($routes);

        foreach ($routes as $route) {
            $uri = (string) $route['uri'];
            if (! str_starts_with($uri, 'admin') || str_starts_with($uri, 'admin/user-manual')) {
                continue;
            }
            $routeName = (string) $route['name'];
            if (in_array($routeName, self::NON_VIEW_ROUTES, true)) {
                continue;
            }

            $path = '/'.preg_replace('/\{[^}]+\}/', 'x', $uri);
            $pageId = $index->resolveIdForContext($routeName !== '' ? $routeName : null, $path);
            $checked++;

            if ($pageId === 'general') {
                $unresolved[] = ($routeName !== '' ? $routeName : '(sin nombre)').' /'.$uri;
            }
        }

        $this->assertSame(252, $checked);
        $this->assertSame([], $unresolved, 'Vistas sin ficha: '.implode(', ', $unresolved));
    }

    public function test_registered_admin_view_routes_resolve_to_a_manual_page(): void
    {
        $index = new UserManualIndex;
        $unresolved = [];
        $checked = 0;

        foreach (Route::getRoutes()->getRoutes() as $route) {
            $uri = $route->uri();
            if (! in_array('GET', $route->methods(), true)
                || ($uri !== 'admin' && ! str_starts_with($uri, 'admin/'))
                || str_starts_with($uri, 'admin/user-manual')) {
                continue;
            }

            $routeName = (string) $route->getName();
            if (in_array($routeName, self::NON_VIEW_ROUTES, true)) {
                continue;
            }

            $path = '/'.preg_replace('/\{[^}]+\}/', 'x', $uri);
            $checked++;

            if ($index->resolveIdForContext($routeName !== '' ? $routeName : null, $path) === 'general') {
                $unresolved[] = ($routeName !== '' ? $routeName : '(sin nombre)').' /'.$uri;
            }
        }

        $this->assertGreaterThan(0, $checked);
        $this->assertSame([], $unresolved, 'Vistas sin ficha: '.implode(', ', $unresolved));
    }
}
