# Teste End-to-End: Arrastar e Soltar (Drag and Drop) no Kanban

Siga este passo-a-passo para garantir que a funcionalidade "Drag and Drop" de movimentação de Projetos está funcionando perfeitamente:

1. **Acessar a página**: Logue no sistema e acesse a tela "Kanban de Projetos".
2. **Reordenamento na mesma Coluna**:
   - Localize uma coluna que tenha pelo menos dois "cards" de projeto.
   - Clique e segure o mouse sobre o cartão de baixo.
   - Arraste-o e solte-o *acima* do primeiro cartão.
   - *Comportamento esperado*: A interface deve atualizar a lista, deixando o item arrastado no topo. Se você recarregar a página web (F5), a nova ordem visual deve permanecer inalterada.
3. **Movendo para Outra Coluna**:
   - Clique em um "card" qualquer.
   - Arraste-o horizontalmente para a área de uma coluna vizinha vazia ou entre os cartões já existentes desta.
   - *Comportamento esperado*: O cartão deve fixar-se na nova coluna. O número de contagem de itens nos cabeçalhos das colunas (tanto a origem quanto o destino) deve aumentar/diminuir automaticamente. O novo estágio deve ficar salvo recarregando a página.
4. **Verificação da Funcionalidade de Aprovação de Projetos (Regra de Negócio)**:
   - Tente arrastar um cartão de projeto (que já possua um orçamento pendente) de uma coluna regular para a coluna de "Aprovado".
   - *Comportamento esperado*: Ao soltar, a janela pop-up "Confirmar Aprovação" deve surgir perguntando se deseja aprovar este projeto e gerar a venda. Após o processamento da aprovação, o card será fixado como aprovado na última coluna.

**Dica de Debug**: Se as cartas não permanecerem após o reload da tela, o servidor PHP pode não ter salvo os dados de ordenamento e a inspeção das rotas e respostas do Livewire pelo DevTools (Network tab) é recomendada.
