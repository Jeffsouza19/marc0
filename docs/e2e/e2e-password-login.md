# End-to-End Test: Login por Senha

## Pré-requisitos
- Um banco de dados configurado com uma conta de tenant ativa (ex: acme).
- O usuário deve possuir um e-mail e senha válidos cadastrados no tenant.

## Passo a Passo

1. **Acessar a página de login**
   - No navegador, navegue até a URL do tenant: `http://{tenant}.localhost:8000/login`
   - **Resultado Esperado:** O formulário de login padrão contendo os campos de "Endereço de E-mail" e "Senha" deve ser exibido na tela. Deve existir também um link para "Entrar com Link Mágico".

2. **Testar com credenciais inválidas**
   - Preencha o campo de e-mail com o e-mail de um usuário existente, mas insira uma senha incorreta.
   - Clique em "Entrar".
   - **Resultado Esperado:** O sistema deve exibir um erro no formulário dizendo "As credenciais fornecidas estão incorretas" e você não deve ser redirecionado para o painel de controle.

3. **Testar com credenciais válidas**
   - Preencha o campo de e-mail com o endereço correto do usuário.
   - Preencha o campo de senha com a senha correta (criada no registro ou em seeder).
   - Clique em "Entrar".
   - **Resultado Esperado:** O sistema processará o login e você será redirecionado para a rota `/dashboard` (`http://{tenant}.localhost:8000/dashboard`).

4. **Verificar a persistência da sessão**
   - Recarregue a página `/dashboard`.
   - **Resultado Esperado:** A página deve continuar renderizando corretamente, indicando que a sessão foi mantida (você não deve ser redirecionado de volta para `/login`).

5. **Testar a alternância para Link Mágico (Opcional)**
   - Volte para a rota `/login`.
   - Clique em "Entrar com Link Mágico".
   - **Resultado Esperado:** Você deve ser direcionado para a rota de formulário de link mágico (`/login/magic`), provando que a navegação e a resolução do tenant estão funcionando entre os diferentes modos de autenticação.
