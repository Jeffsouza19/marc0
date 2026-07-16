# End-to-End Test: Central de Documentação (`/docs`)

## Pré-requisitos
- Um banco de dados configurado com uma conta de tenant ativa e um usuário com e-mail e senha válidos.
- Ambiente com os arquivos de `docs/` presentes no repositório (pasta versionada junto ao código).

## Passo a Passo

1. **Acessar a página de login e autenticar**
   - No navegador, navegue até `http://{tenant}.localhost:8000/login`.
   - Informe e-mail e senha válidos e clique em "Entrar".
   - **Resultado Esperado:** Você é redirecionado para `/dashboard`.

2. **Acessar a Documentação pelo menu**
   - Na barra lateral, clique no item "Documentação" (seção "Documentação").
   - **Resultado Esperado:** Você é levado para `/docs`, com o cabeçalho "Documentação" visível e o menu lateral destacando o item ativo.

3. **Conferir a galeria de capturas**
   - No topo da página, observe a seção "Capturas do Sistema".
   - **Resultado Esperado:** São exibidas miniaturas das principais telas do sistema (Dashboard, Kanban de Projetos, Funil de Vendas, Produtos, Ordens de Serviço), cada uma com seu rótulo.

4. **Navegar pelo índice de documentos**
   - No painel "Índice", à esquerda, observe as categorias listadas (Produto, Documentação Técnica, Documentação Profissional, Testes E2E, Versionamento, Tarefas, Design, Exemplos).
   - Clique em um documento de qualquer categoria.
   - **Resultado Esperado:** O conteúdo do documento selecionado é renderizado na área de leitura à direita, com títulos, listas e blocos de código formatados. O botão do documento selecionado fica destacado com o gradiente indigo/purple.

5. **Trocar de documento sem recarregar a página**
   - Clique em outro documento de uma categoria diferente.
   - **Resultado Esperado:** O conteúdo é atualizado via Livewire (sem reload completo da página) e o novo documento é exibido corretamente.

6. **Testar o bloqueio de acesso não autenticado**
   - Faça logout (botão "Sair" na barra lateral).
   - Tente acessar diretamente `http://{tenant}.localhost:8000/docs`.
   - **Resultado Esperado:** Você é redirecionado para `/login`, confirmando que a rota `/docs` exige autenticação.

## Cobertura Automatizada
O arquivo `tests/Feature/DocsBrowserTest.php` cobre automaticamente:
- Acesso autenticado retorna `200` e renderiza o componente `DocsBrowser`.
- Visitante não autenticado é redirecionado para `/login`.
- O componente carrega um documento por padrão e permite trocar de documento via `select()`.
