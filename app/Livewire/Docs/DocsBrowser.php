<?php

declare(strict_types = 1);

namespace App\Livewire\Docs;

use App\Support\DocsIndex;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use League\CommonMark\GithubFlavoredMarkdownConverter;
use Livewire\Component;

class DocsBrowser extends Component
{
    /**
     * @var array<int, array{file: string, label: string}>
     */
    private const SCREENSHOTS = [
        ['file' => 'dashboard.png', 'label' => 'Dashboard Executivo'],
        ['file' => 'kanban-projetos.png', 'label' => 'Kanban de Projetos'],
        ['file' => 'crm.png', 'label' => 'Funil de Vendas (CRM)'],
        ['file' => 'produtos.png', 'label' => 'Produtos'],
        ['file' => 'ordens-servico.png', 'label' => 'Ordens de Serviço'],
    ];

    public string $activeSlug = '';

    public function mount(DocsIndex $docsIndex): void
    {
        $firstCategory = collect($docsIndex->categories())->first();

        $this->activeSlug = $firstCategory['files'][0]['slug'] ?? '';
    }

    /**
     * Select a document to display in the content pane.
     */
    public function select(string $slug): void
    {
        $this->activeSlug = $slug;
    }

    public function render(DocsIndex $docsIndex): Factory | View
    {
        $markdown                        = $docsIndex->content($this->activeSlug);
        $githubFlavoredMarkdownConverter = new GithubFlavoredMarkdownConverter(['html_input' => 'escape']);

        return view('livewire.docs.docs-browser', [
            'categories'  => $docsIndex->categories(),
            'html'        => $markdown !== null ? $githubFlavoredMarkdownConverter->convert($markdown)->getContent() : null,
            'screenshots' => $this->availableScreenshots(),
        ]);
    }

    /**
     * @return array<int, array{url: string, label: string}>
     */
    private function availableScreenshots(): array
    {
        $screenshots = [];

        foreach (self::SCREENSHOTS as $screenshot) {
            if (! file_exists(public_path('images/docs/' . $screenshot['file']))) {
                continue;
            }

            $screenshots[] = [
                'url'   => asset('images/docs/' . $screenshot['file']),
                'label' => $screenshot['label'],
            ];
        }

        return $screenshots;
    }
}
