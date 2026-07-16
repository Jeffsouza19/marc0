# Documentação Técnica: Autenticação por Senha (Password Login)

## Resumo
Implementação de um novo componente de autenticação via senha padrão para os usuários da aplicação multi-tenant, permitindo login alternativo ao método de Link Mágico existente.

## Introdução
A aplicação utilizava exclusivamente o "Link Mágico" para acessar o painel de controle (dashboard). A requisição atual pedia pela criação do método clássico de login utilizando endereço de e-mail e senha. As particularidades deste desenvolvimento incluem lidar com o escopo de autenticação restrito pelo Tenant ativo, e manter a verificação para autenticação em duas etapas (2FA).

## Descrição da Tarefa
- **Componente Livewire**: Foi criado o componente `App\Livewire\Auth\Login.php`. Este componente é responsável por validar e processar a autenticação com base na senha em hash presente no banco de dados.
- **Visual**: A view do componente (`resources/views/livewire/auth/login.blade.php`) foi estilizada de acordo com o padrão Flux UI presente no projeto.
- **Roteamento**: A rota `/login` (nomeada `login`) foi configurada como a rota padrão de acesso por senha, e a rota de login mágico foi redirecionada para `/login/magic` (com a nomeação `tenant.magic.login.request`).
- **Lógica 2FA**: Durante a tentativa de login manual, a integração de segurança foi respeitada. Se o usuário tiver um `two_factor_secret` ativo e confirmado, ele não é completamente autenticado, e sim levado à tela de desafio 2FA.
- **Testes**: Foi incluído o arquivo de testes E2E (`tests/Feature/LoginTest.php`) que garante o correto funcionamento e segurança da rota.

## Exemplos de Uso (Fluxo do Código)
```php
// app/Livewire/Auth/Login.php - Autenticação
$user = User::where('email', $this->email)->first();

if ($user && \Illuminate\Support\Facades\Hash::check($this->password, $user->password)) {
    // Busca do Tenant Ativo no middleware
    $tenantManager = app(\App\Support\TenantManager::class);
    $tenant = $tenantManager->getTenant();
    $tenantSlug = $tenant ? $tenant->slug : (string) request()->route('tenant');

    // Desafio 2FA (Caso ativado)
    if ($user->two_factor_secret && $user->two_factor_confirmed_at) {
        session(['auth.2fa.user_id' => $user->id]);
        $this->redirect(route('tenant.login.2fa', ['tenant' => $tenantSlug]));
        return;
    }

    // Login seguro e direto
    Auth::login($user, $this->remember);
    session()->regenerate();
    $this->redirectIntended(route('tenant.dashboard', ['tenant' => $tenantSlug]));
}
```

## Referências
- Documentação do Laravel para Autenticação Manual (Session).
- Padrão arquitetural multi-tenant (`TenantManager`) do projeto.
- Componentes do `flux-ui` para inputs, labels e botões.
