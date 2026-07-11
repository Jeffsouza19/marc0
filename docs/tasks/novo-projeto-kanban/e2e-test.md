# Teste End-to-End: Criar Novo Projeto no Kanban

Siga este passo-a-passo para garantir que a funcionalidade "Novo Projeto" está funcionando corretamente:

1. **Acessar a página**: Logue no sistema e navegue até a tela do "Kanban de Projetos".
2. **Abrir o formulário**: Clique no botão azul escuro com o texto "Novo Projeto" localizado no canto superior direito da tela.
   - *Comportamento esperado*: Um modal (janela sobreposta) intitulado "Novo Projeto" deve abrir no centro da tela.
3. **Validar campos obrigatórios**: Deixe todos os campos vazios e clique em "Criar Projeto".
   - *Comportamento esperado*: Mensagens de erro de validação devem aparecer abaixo dos campos "Nome do Projeto" e "Nome do Cliente", indicando que são obrigatórios. O modal não deve fechar.
4. **Preencher os dados**: 
   - Nome do Projeto: `Teste End-to-End E2E`
   - Nome do Cliente: `Cliente de Teste`
   - E-mail: `teste@email.com` (opcional)
   - Telefone: `11999999999` (opcional)
5. **Submeter o formulário**: Clique no botão "Criar Projeto".
   - *Comportamento esperado*: 
     - O modal deve fechar.
     - O novo projeto "Teste End-to-End E2E" deve aparecer imediatamente na primeira coluna (ex: "Em Orçamento" ou similar) da interface Kanban.
     - Os campos do formulário devem ser apagados na próxima vez que você abrir o modal.
6. **Verificar banco de dados (opcional)**: Certifique-se de que a tabela `projects` agora possui o novo registro com o `tenant_id` correto e o `kanban_stage_id` da primeira coluna.
