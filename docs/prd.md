Este vai ser um projeto para gestão de marcenaria, aqui irei descrever como deve ser cada funcionalidade.

Login simples com email e senha, possibilidade de ativar autenticação 2 fatores, necessidade de confirmar o email para acessar. Login rápido e seguro utilizando apenas email(plus). Recupera senha. 

Não terá tela de cadastro, o cadastro vai ser realizada a partir de uma landing page de venda, onde será coletado os principais dados para inscrever uma nova empresa, e realizado a cobrança inicial, sendo os principais dados a serem coletados: 
- Nome
- Telefone
- CPF/CNPJ
- Email
- Slug (Nome fictício da empresa)
Após realizar o pré-cadastro, será redirecionado para a tela de pagamento se aplicável (pode estar acontecendo evento de teste grátis), com o pagamento confirmado será enviado um email para realizar o login e cadastrar sua senha no primeiro acesso. Se for o primeiro acesso será realizado um onboarding para o usuario conhecer melhor o sistema. Mostrando os principais recursos do sistema e como funciona. O usuario pode skipar o onboarding e ir direto para o dashboard principal.

No dashboard principal traremos algumas informações ditas como importantes para o usuário, como:
- Quantidade de produtos cadastrados
- Quantidade de vendas realizadas
- Quantidade de clientes cadastrados
- Quantidade de pedidos pendentes
- Quantidade de pedidos em andamento
- Quantidade de pedidos finalizados
- Saldo Mensal
- Saldo Anual
- Dados financeiros
- Contas a receber
- Contas a pagar
sendo apresentado até 6 widgets, conforme a escolha do usuário.

Cadastro de fornecedores, crud completo para fornecedores, usar softDelete. A tabela deve ter no mínimo as seguintes colunas:
- Nome
- Telefone
- Email - opcional
- cpf/cnpj
- endereço (opcional, vai se relacionar em outra tabela)

Cadastro de clientes, crud completo para clientes, usar softDelete. A tabela deve ter no mínimo as seguintes colunas:
- Nome
- Telefone
- Email (Opcional)
- Endereço (vai se relacionar em outra tabela)
- CPF/CNPJ
Será necessária uma espécie de CRM para gerenciar os clientes, enviar clientes novos do WhatsApp para o sistema.

Cadastro de funcionários, crud completo, usar softDelete. A tabela deve ter no minimo as seguintes colunas:
- Nome
- Telefone
- Email
- cargo
- salario
- data de admissão
- data de demissão
- CPF/CNPJ
- 

Cadastro de produtos. crud completo para produtos, usar softDelete. A tabela deve ter no mínimo as seguintes colunas:
- slug (nome do produto)
- marca (fabricante)
- preço (de compra)
- preço sugerido (de venda)
- tipo (forma conforme armazenado no sistema, ex: unidade, quilo, caixa, etc, criar tabela de tipos)
- fornecedor (chave estrangeira para fornecedor)
um produto deve ser único olhando pelo slug, marca e fornecedor, os valores do produto deve ser atualizado quando houver entrada no estoque.

O estoque deve manter as movimentações, sendo que cada movimento deve ter um tipo (entrada, saída) id do produto, quantidade e valor de compra e venda (esses vão ser para atualizar a tabela de produtos, assim mantendo o preço de compra e venda atualizado). Trazer uma coluna de valor total para o estoque, evitando a necessidade de fazer uma consulta no banco para obter o valor total. O estoque pode ter ações manuais e ações automáticas(baixa por vendas, adição por notas fiscais - nota fiscal vai ser implementação futura). Notificações para produtos em baixa.

Projetos - Os projetos são esboços de vendas, neles vão conter a lista de produtos e quantidade para se entregar aquele esboço como venda, o projeto também traz informações como o ambiente de instalação (cozinha, sala, escritório, etc), imagem previa do projeto, valor total aproximado e data de entrega aproximada (em dias, após conclusão da venda), o projeto pode ter versões, assim evitando criar vários projetos com o mesmo nome para o mesmo cliente, onde há pequenas alterações. Os projetos vao ser listados em um quadro Kanban, facilitando o entendimento em cada etapa, sendo as etapas: Medição, Desenho, apresentação ao cliente, revisando, aprovado e cancelado

Ambientes - Ambientes são os locais onde pode ser executado o projeto, vamos ter os seguintes campos na tabela de ambientes:
- slug
- descrição

Vendas - as vendas andarão junto com os projetos, quando um projeto for classificado como vendido iremos criar na tabela de vendas, as vendas também podem ser avulsas onde não precisam de projeto, que terá os seguintes campos:
- id do projeto (opcional, vendas avulsa nao tem projeto)
- id do cliente
- valor total
- data da venda
- status (pendente, pago, cancelado)
como a venda pode ter parcelas, vamos ter uma tabela de parcelas que vai estar ligada diretamente a venda. A tabela de parcelas deve ter os seguintes campos:
- id da venda
- valor da parcela
- data de vencimento
- data de pagamento
- status (pendente, pago, cancelado)
- valor pago
- link para pagamento (opcional)

Cadastro de despesas e contas a pagar. 

Financeiro completo com fluxo de caixa, DRE e gerenciamento de contas a receber, a pagar, vendas e parcelas. Integração com sistema de notas fiscais. Validar a integração bancaria.

Agenda conectada a agenda do Google.

Observabilidade com logs, Grafana e Prometheus.

gestao de sobras, salvar dimensões(largura x comprimento x espessura), 

gerar nota para cliente limpa, sem dados de items utilizados, para a marcenaria listamos a venda completa com todos os items, para o cliente somente a descrição do que foi vendido

Manter cheques rastreáveis, informações de onde veio e para onde está indo.

Preencher estoque a partir de nota fiscal 


