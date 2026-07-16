# Documentação Técnica: Central de Documentação (`/docs`)

## Resumo
Reorganização da pasta `docs/` em subpastas por categoria e criação de uma rota autenticada `/docs` que exibe todo o conteúdo em Markdown organizado, com uma galeria de capturas de tela das principais telas do sistema.

## Introdução
A pasta `docs/` acumulava mais de 60 arquivos soltos na raiz, sem categorização, dificultando a localização de material de referência (PRD, documentação técnica/profissional, testes E2E, versionamento, etc.). Esta tarefa organiza os arquivos em subpastas semânticas e expõe esse conteúdo dentro da própria aplicação, seguindo o layout visual (glass theme, paleta indigo/purple/cyan) já utilizado nas demais telas.

## Descrição da Tarefa
- **Reorganização de arquivos**: Os arquivos `.md` da raiz de `docs/` foram movidos (via `git mv`) para subpastas por categoria: `docs/product/`, `docs/technical/`, `docs/professional/`, `docs/e2e/`, `docs/versioning/`. As pastas já organizadas (`docs/tasks/`, `docs/design/`, `docs/examples/`) foram mantidas como estavam.
- **Serviço de indexação**: `App\Support\DocsIndex` varre recursivamente as subpastas de `docs/`, retornando a lista de categorias e arquivos `.md` com título (extraído do primeiro `# Heading` do arquivo, com fallback para o nome do arquivo). O método `content()` lê o conteúdo bruto de um arquivo a partir do seu slug, validando com `realpath()` que o caminho resolvido permanece dentro de `docs/` (proteção contra path traversal).
- **Componente Livewire**: `App\Livewire\Docs\DocsBrowser` monta com o primeiro documento disponível selecionado, expõe o método `select(string $slug)` para trocar o documento ativo, e renderiza o Markdown para HTML via `League\CommonMark\GithubFlavoredMarkdownConverter` (com `html_input => escape`, evitando XSS a partir do conteúdo Markdown).
- **Rota**: `GET /docs` (nome `tenant.docs`) foi adicionada ao grupo de rotas autenticadas do domínio do tenant, em `routes/web.php`.
- **Menu**: Um item "Documentação" foi adicionado à barra lateral (`resources/views/components/layouts/sidebar.blade.php`), com sua própria seção de navegação.
- **Estilo do conteúdo renderizado**: Foi adicionada a classe utilitária `.docs-content` em `resources/css/app.css`, estilizando os elementos gerados pelo Markdown (títulos, parágrafos, código, tabelas, citações) de forma consistente com o tema dark/glass existente.
- **Galeria de capturas**: O componente verifica a existência de arquivos estáticos em `public/images/docs/` (dashboard, kanban, CRM, produtos, ordens de serviço) e os exibe em um grid no topo da página, antes do índice de documentos.

## Exemplos de Uso (Fluxo do Código)
```php
// app/Livewire/Docs/DocsBrowser.php
public function render(DocsIndex $docsIndex): Factory | View
{
    $markdown  = $docsIndex->content($this->activeSlug);
    $converter = new GithubFlavoredMarkdownConverter(['html_input' => 'escape']);

    return view('livewire.docs.docs-browser', [
        'categories'  => $docsIndex->categories(),
        'html'        => $markdown !== null ? $converter->convert($markdown)->getContent() : null,
        'screenshots' => $this->availableScreenshots(),
    ]);
}
```

```php
// app/Support/DocsIndex.php — proteção contra path traversal
$realBase = realpath($basePath);
$realPath = realpath($path);

if ($realBase === false || $realPath === false || ! str_starts_with($realPath, $realBase.DIRECTORY_SEPARATOR)) {
    return null;
}
```

## Referências
- Pacote `league/commonmark` (já presente como dependência transitiva) para conversão Markdown → HTML.
- Convenções de componentes Livewire e views existentes (`app/Livewire/Environments/EnvironmentsManager.php`, `resources/views/components/crud-list.blade.php`).
- Teste de cobertura: `tests/Feature/DocsBrowserTest.php`.
