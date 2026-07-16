<?php

declare(strict_types = 1);

namespace App\Support;

use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class DocsIndex
{
    /**
     * @var array<string, string>
     */
    private const CATEGORY_LABELS = [
        'product'      => 'Produto',
        'technical'    => 'Documentação Técnica',
        'professional' => 'Documentação Profissional',
        'e2e'          => 'Testes E2E',
        'versioning'   => 'Versionamento de Projetos',
        'tasks'        => 'Tarefas',
        'design'       => 'Design',
        'examples'     => 'Exemplos',
    ];

    /**
     * Build the category => files index from the docs/ directory.
     *
     * @return array<string, array{label: string, files: array<int, array{slug: string, title: string}>}>
     */
    public function categories(): array
    {
        $basePath = $this->basePath();

        if (! File::isDirectory($basePath)) {
            return [];
        }

        $categories  = [];
        $directories = glob($basePath . '/*', GLOB_ONLYDIR) ?: [];

        foreach ($directories as $directory) {
            $slug = basename($directory);

            $files = collect(File::allFiles($directory))
                ->filter(fn ($file): bool => $file->getExtension() === 'md')
                ->map(fn ($file): array => [
                    'slug'  => Str::of($file->getPathname())->after($basePath . '/')->beforeLast('.md')->toString(),
                    'title' => $this->extractTitle($file->getPathname()),
                ])
                ->sortBy('title')
                ->values()
                ->all();

            if ($files === []) {
                continue;
            }

            $categories[$slug] = [
                'label' => self::CATEGORY_LABELS[$slug] ?? Str::headline($slug),
                'files' => $files,
            ];
        }

        ksort($categories);

        return $categories;
    }

    /**
     * Get the raw markdown content for a given file slug, guarding against path traversal.
     */
    public function content(string $slug): ?string
    {
        $basePath = $this->basePath();
        $path     = $basePath . '/' . $slug . '.md';
        $realBase = realpath($basePath);
        $realPath = realpath($path);

        if ($realBase === false || $realPath === false || ! str_starts_with($realPath, $realBase . DIRECTORY_SEPARATOR)) {
            return null;
        }

        return File::get($realPath);
    }

    private function extractTitle(string $path): string
    {
        $handle = fopen($path, 'r');

        if ($handle === false) {
            return Str::headline(pathinfo($path, PATHINFO_FILENAME));
        }

        $line = fgets($handle);
        fclose($handle);

        if ($line !== false && str_starts_with(trim($line), '#')) {
            return trim(ltrim(trim($line), "# \t"));
        }

        return Str::headline(pathinfo($path, PATHINFO_FILENAME));
    }

    private function basePath(): string
    {
        return base_path('docs');
    }
}
