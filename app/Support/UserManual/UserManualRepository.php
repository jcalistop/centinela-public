<?php

namespace App\Support\UserManual;

use App\Support\UserManual\Dto\UserManualPage;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class UserManualRepository
{
    private const CACHE_VERSION = 'ux-1';

    public function __construct(
        private readonly UserManualIndex $index,
        private readonly UserManualRenderer $renderer,
        private readonly ?string $pagesPathOverride = null,
    ) {}

    public function pagesPath(): string
    {
        return $this->pagesPathOverride ?? resource_path('user-manual/pages');
    }

    public function resolveIdForContext(?string $routeName, ?string $path): string
    {
        return $this->index->resolveIdForContext($routeName, $path);
    }

    public function find(string $id): ?UserManualPage
    {
        $id = Str::slug($id);
        $file = $this->pagesPath().DIRECTORY_SEPARATOR.$id.'.md';

        if (! File::exists($file)) {
            return null;
        }

        $mtime = File::lastModified($file);
        $cacheKey = 'user-manual:'.self::CACHE_VERSION.":page:{$id}:{$mtime}:".md5($file);

        $page = Cache::rememberForever($cacheKey, function () use ($id, $file) {
            $markdown = File::get($file);
            $rendered = $this->renderer->render($markdown);

            $front = $rendered['frontMatter'] ?? [];
            $title = is_string($front['title'] ?? null) ? (string) $front['title'] : $id;

            return new UserManualPage(
                id: $id,
                title: $title,
                frontMatter: is_array($front) ? $front : [],
                markdown: $markdown,
                html: (string) ($rendered['html'] ?? ''),
                toc: is_array($rendered['toc'] ?? null) ? $rendered['toc'] : [],
            );
        });

        return $this->isPublished($page) ? $page : null;
    }

    public function findForContext(string $id): ?UserManualPage
    {
        $page = $this->find($id);
        if ($page !== null) {
            return $page;
        }

        $fallbackId = $this->index->fallbackId($this->index->load());

        return $fallbackId === $id ? null : $this->find($fallbackId);
    }

    /**
     * @return array<int, array{id: string, title: string, summary: string, order: int, status: string|null, updated_at: string|null}>
     */
    public function list(): array
    {
        $dir = $this->pagesPath();
        if (! File::isDirectory($dir)) {
            return [];
        }

        $out = [];
        foreach (File::files($dir) as $file) {
            if ($file->getExtension() !== 'md') {
                continue;
            }

            $id = Str::slug($file->getFilenameWithoutExtension());
            $page = $this->find($id);
            if (! $page) {
                continue;
            }

            if (($page->frontMatter['listed'] ?? true) === false) {
                continue;
            }

            $out[] = [
                'id' => $page->id,
                'title' => $page->title,
                'summary' => is_string($page->frontMatter['summary'] ?? null) ? (string) $page->frontMatter['summary'] : '',
                'order' => is_numeric($page->frontMatter['order'] ?? null) ? (int) $page->frontMatter['order'] : 9999,
                'status' => is_string($page->frontMatter['status'] ?? null) ? (string) $page->frontMatter['status'] : null,
                'updated_at' => is_string($page->frontMatter['updated_at'] ?? null) ? (string) $page->frontMatter['updated_at'] : null,
            ];
        }

        usort($out, static fn (array $a, array $b): int => ($a['order'] <=> $b['order']) ?: strcmp($a['title'], $b['title']));

        return $out;
    }

    private function isPublished(UserManualPage $page): bool
    {
        return ($page->frontMatter['status'] ?? null) === 'published';
    }
}
