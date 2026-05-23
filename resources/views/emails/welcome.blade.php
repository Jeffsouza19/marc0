<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <style>
        body {
            font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif;
            background-color: #f4f4f7;
            color: #51545e;
            margin: 0;
            padding: 0;
            width: 100%;
        }
        .email-wrapper {
            width: 100%;
            background-color: #f4f4f7;
            padding: 30px 0;
        }
        .email-content {
            max-width: 570px;
            margin: 0 auto;
            background-color: #ffffff;
            border-radius: 8px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.05);
            overflow: hidden;
        }
        .email-header {
            background-color: #4f46e5;
            padding: 40px;
            text-align: center;
        }
        .email-header h1 {
            color: #ffffff;
            margin: 0;
            font-size: 28px;
            font-weight: 700;
            letter-spacing: -0.5px;
        }
        .email-body {
            padding: 40px;
        }
        .email-body h2 {
            font-size: 20px;
            font-weight: 600;
            color: #333333;
            margin-top: 0;
        }
        .email-body p {
            font-size: 16px;
            line-height: 1.6;
            margin: 0 0 20px 0;
        }
        .button-container {
            text-align: center;
            margin: 30px 0;
        }
        .button {
            display: inline-block;
            background-color: #db2777;
            color: #ffffff !important;
            padding: 14px 30px;
            border-radius: 6px;
            text-decoration: none;
            font-weight: 600;
            font-size: 16px;
            box-shadow: 0 4px 6px rgba(219, 39, 119, 0.2);
            transition: all 0.2s ease;
        }
        .email-footer {
            background-color: #f4f4f7;
            padding: 20px 40px;
            text-align: center;
            border-top: 1px solid #e8e8f0;
        }
        .email-footer p {
            font-size: 12px;
            color: #b0adc5;
            margin: 0;
        }
    </style>
</head>
<body>
    <div class="email-wrapper">
        <div class="email-content">
            <div class="email-header">
                <h1>Marc0 ERP</h1>
            </div>
            <div class="email-body">
                <h2>Olá, {{ $user->name }}!</h2>
                <p>Parabéns! Sua organização <strong>{{ $tenant->name }}</strong> foi criada com sucesso no Marc0 ERP.</p>
                <p>Para realizar o seu primeiro acesso de forma rápida e segura sem precisar digitar uma senha, utilize o link de acesso exclusivo abaixo. Este link é válido por 15 minutos:</p>
                
                <div class="button-container">
                    <a href="{{ route('tenant.magic.login', ['tenant' => $tenant->slug, 'token' => $token]) }}" class="button" target="_blank">Acessar Meu Painel</a>
                </div>

                <p>Se o botão não funcionar, copie e cole o link a seguir no seu navegador:</p>
                <p style="word-break: break-all; font-size: 13px; color: #4f46e5;">
                    {{ route('tenant.magic.login', ['tenant' => $tenant->slug, 'token' => $token]) }}
                </p>

                <p>Após acessar, recomendamos ir até as configurações de perfil para habilitar a Autenticação em Duas Etapas (2FA) e garantir a segurança dos seus dados.</p>
                <p>Atenciosamente,<br>Equipe Marc0</p>
            </div>
            <div class="email-footer">
                <p>&copy; {{ date('Y') }} Marc0 ERP. Todos os direitos reservados.</p>
            </div>
        </div>
    </div>
</body>
</html>
