# Documentação Profissional: Acesso Seguro com Senha

## Resumo
Apresentação da nova forma de entrar no painel de controle do seu sistema. Os usuários agora têm a opção de inserir sua senha cadastrada em conjunto com seu e-mail para acesso rápido, além do tradicional Link Mágico.

## Introdução
Até o momento, nossos usuários e clientes precisavam recorrer ao método do "Link Mágico" e aguardar o recebimento de um token via e-mail toda vez que desejassem acessar o seu espaço de trabalho. Embora seja um formato seguro, entendemos que muitos preferem a simplicidade de memorizar uma senha, trazendo mais rapidez e conveniência para as rotinas diárias no sistema.

## Descrição da Tarefa
O sistema de acesso (Login) passou por uma reestruturação para suportar autenticação híbrida. Quando o usuário acessa o seu respectivo ambiente (por exemplo: `http://minhaempresa.localhost:8000/login`), ele encontrará a tela inicial equipada para o uso da senha:
- **E-mail:** Para identificar o usuário de maneira exclusiva no banco de dados da empresa.
- **Senha:** Validada criptograficamente garantindo total confidencialidade de acesso.
- **Alternância Mágica:** Caso a senha tenha sido esquecida ou não seja a preferência no momento, um botão de fácil acesso permite retornar para o "Link Mágico".
Todas as validações de segurança da camada empresarial, bem como a camada de "Autenticação em Duas Etapas (2FA)", continuam vigentes para este novo formato.

## Exemplos de Uso
1. Para acessar seu painel, visite a URL de login exclusiva de sua corporação.
2. Digite seu endereço de e-mail corporativo.
3. Insira a sua senha cadastrada.
4. Se você configurou um dispositivo com Autenticador (2FA), o sistema lhe pedirá o código de verificação temporário.
5. Em caso de sucesso, você entrará na plataforma de imediato.

## Referências
- Para acessar com "Link Mágico", na tela inicial, clique na opção inferior: "Entrar com Link Mágico".
- Se você tiver dificuldades com o processo de login ou suas informações, contate a assistência ou suporte do administrador corporativo local.
