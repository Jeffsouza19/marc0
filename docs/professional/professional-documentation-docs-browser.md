# Documentação Profissional: Central de Documentação

## Resumo
O sistema agora conta com uma área interna de Documentação, acessível pelo menu lateral, onde toda a documentação do projeto (visão de produto, guias técnicos, guias profissionais, testes e telas do sistema) fica organizada e disponível para consulta sem sair da plataforma.

## Introdução
Anteriormente, a documentação do projeto vivia apenas como arquivos soltos dentro do repositório de código, exigindo acesso ao ambiente de desenvolvimento para ser consultada. Com esta melhoria, qualquer usuário autenticado do sistema pode navegar por essa documentação diretamente pela interface, com a mesma identidade visual do restante da aplicação.

## Descrição da Tarefa
Um novo item **"Documentação"** foi adicionado ao menu lateral. Ao acessá-lo, o usuário encontra:
- **Capturas do Sistema**: uma galeria com as principais telas do ERP (Dashboard, Kanban de Projetos, Funil de Vendas, Produtos e Ordens de Serviço), servindo como um tour visual rápido.
- **Índice de Documentos**: uma lista lateral organizada por categoria (Produto, Documentação Técnica, Documentação Profissional, Testes E2E, Versionamento, Tarefas, Design, Exemplos), permitindo localizar rapidamente qualquer material.
- **Área de Leitura**: ao clicar em um documento no índice, seu conteúdo é exibido formatado (títulos, listas, tabelas e blocos de código) na área principal, sem sair da página.

## Exemplos de Uso
1. Faça login normalmente na sua empresa (tenant).
2. No menu lateral, clique em **"Documentação"**.
3. Navegue pelas categorias no índice à esquerda e clique no documento desejado.
4. O conteúdo é carregado instantaneamente na área de leitura, à direita.
5. Role para cima para visualizar a galeria de capturas de tela do sistema.

## Referências
- Acesso restrito a usuários autenticados do tenant, seguindo o mesmo controle de acesso das demais páginas internas.
- Para adicionar novos documentos, basta incluir um arquivo `.md` dentro da subpasta correspondente em `docs/` no repositório do projeto.
