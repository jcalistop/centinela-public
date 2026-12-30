<?php

namespace Tests\Feature;

use App\Support\UserManual\UserManualIndex;
use App\Support\UserManual\UserManualRenderer;
use App\Support\UserManual\UserManualRepository;
use Illuminate\Support\Facades\File;
use Symfony\Component\Yaml\Yaml;
use Tests\TestCase;

class UserManualContentIntegrityTest extends TestCase
{
    /** @var list<string> */
    private const EXPECTED_PAGES = [
        'centinela-dashboard',
        'comges',
        'comges-carga',
        'metas-consulta',
        'metas-carga',
        'metas-configuracion',
        'establecimientos',
        'soporte',
        'usuarios-roles',
        'parametrizacion',
        'admin-catalogos',
        'configuracion-plataforma',
        'paneles-publicos',
        'mensajeria',
        'perfil',
        'comges-configuracion',
        'documentos',
        'herramientas-avanzadas',
        'acerca-de-centinela',
        'adp-en-pausa',
        'general',
    ];

    public function test_pages_have_valid_front_matter_and_unique_ids(): void
    {
        $ids = [];

        foreach (File::glob(resource_path('user-manual/pages/*.md')) as $file) {
            $id = pathinfo($file, PATHINFO_FILENAME);
            $frontMatter = $this->frontMatter($file);

            $this->assertSame($id, $frontMatter['id'] ?? null, $file);
            $this->assertNotSame('', trim((string) ($frontMatter['title'] ?? '')), $file);
            $this->assertNotSame('', trim((string) ($frontMatter['summary'] ?? '')), $file);
            $this->assertContains($frontMatter['status'] ?? null, ['published', 'draft'], $file);
            $this->assertNotSame('', trim((string) ($frontMatter['owner'] ?? '')), $file);
            $this->assertMatchesRegularExpression('/^\d{4}-\d{2}-\d{2}$/', (string) ($frontMatter['updated_at'] ?? ''), $file);
            $this->assertIsInt($frontMatter['order'] ?? null, $file);
            $this->assertArrayNotHasKey('applies_to', $frontMatter, $file);
            $this->assertArrayNotHasKey('toc', $frontMatter, $file);

            if (array_key_exists('listed', $frontMatter)) {
                $this->assertIsBool($frontMatter['listed'], $file);
            }

            $this->assertArrayNotHasKey($id, $ids, "Id duplicado: {$id}");
            $ids[$id] = true;
        }

        foreach (self::EXPECTED_PAGES as $id) {
            $this->assertArrayHasKey($id, $ids, "Falta la ficha {$id}");
        }

        $this->assertFalse($this->frontMatter(resource_path('user-manual/pages/general.md'))['listed'] ?? true);
    }

    public function test_index_rules_are_valid_and_point_to_existing_pages(): void
    {
        $index = new UserManualIndex;
        $data = $index->load();
        $repository = new UserManualRepository($index, new UserManualRenderer);
        $allowedTypes = ['route_exact', 'route_prefix', 'route_regex', 'path_prefix'];

        $this->assertSame('general', data_get($data, 'defaults.fallback_id'));
        $this->assertNotEmpty($data['rules'] ?? []);

        foreach ($data['rules'] ?? [] as $position => $rule) {
            $type = data_get($rule, 'match.type');
            $value = data_get($rule, 'match.value');
            $targetId = data_get($rule, 'target.id');

            $this->assertContains($type, $allowedTypes, "Regla {$position}: tipo inválido");
            $this->assertIsString($value);
            $this->assertNotSame('', $value, "Regla {$position}: valor vacío");
            $this->assertIsString($targetId);
            $this->assertNotSame('', $targetId, "Regla {$position}: destino vacío");
            $this->assertFileExists(resource_path("user-manual/pages/{$targetId}.md"), "Regla {$position} apunta a una página inexistente: {$targetId}");
        }

        $this->assertNotNull($repository->find('general'));
    }

    public function test_index_lists_pages_in_their_editorial_order(): void
    {
        $repository = new UserManualRepository(new UserManualIndex, new UserManualRenderer);
        $expectedOrder = array_values(array_filter(
            array_diff(self::EXPECTED_PAGES, ['general']),
            fn (string $id): bool => ($this->frontMatter(resource_path("user-manual/pages/{$id}.md"))['status'] ?? null) === 'published',
        ));
        $listedOrder = array_values(array_intersect(array_column($repository->list(), 'id'), self::EXPECTED_PAGES));

        $this->assertSame($expectedOrder, $listedOrder);
        $this->assertNotSame('', (string) $repository->list()[0]['summary']);
    }

    /**
     * @return array<string, mixed>
     */
    private function frontMatter(string $file): array
    {
        $contents = File::get($file);

        if (preg_match('/\A---\R(.*?)\R---\R/su', $contents, $matches) !== 1) {
            $this->fail("Sin front matter: {$file}");
        }

        $frontMatter = Yaml::parse($matches[1]);

        return is_array($frontMatter) ? $frontMatter : [];
    }
}
