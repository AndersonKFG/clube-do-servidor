<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Clube do Servidor</title>
    <link rel="icon" type="image/x-icon" href="{{ asset('img/favicon.ico') }}">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Space+Grotesk:wght@500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/login.css') }}">
    <style>
        @font-face {
            font-family: 'Space Grotesk Local';
            src: url('{{ asset("fonts/SpaceGrotesk-VariableFont_wght.ttf") }}') format('truetype');
            font-weight: normal;
            font-style: normal;
        }
        * {
            font-family: 'Space Grotesk Local', sans-serif !important;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="form-header">
            <h2>Bem-vindo de volta!</h2>
            <p>Acesse o Clube do Servidor com seus dados.</p>
        </div>

        <!-- Renderização de erros de login (senha incorreta, etc) -->
        @if($errors->any())
            @foreach($errors->all() as $error)
                <div class="alert-error">{{ $error }}</div>
            @endforeach
        @endif

        <!-- Opcional: Se houver alguma mensagem avulsa de erro na sessão -->
        @if(session('error'))
            <div class="alert-error">{{ session('error') }}</div>
        @endif

        <!-- Opcional: Se houver mensagem de aviso/sucesso (ex: conta criada) -->
        @if(session('info'))
            <div class="alert-success" style="background-color: #d1fae5; color: #065f46; border: 1px solid #10b981;">
                {{ session('info') }}
            </div>
        @endif
        
        <form method="post" action="{{ route('login') }}">
            @csrf
            <input type="hidden" name="next" value="{{ request('next') }}">
            
            <div class="input-group">
                <label for="username">CPF</label>
                <!-- Alteramos o placeholder e o inputmode -->
                <input type="text" 
                    id="username" 
                    name="username" 
                    placeholder="000.000.000-00" 
                    inputmode="numeric" 
                    maxlength="14" 
                    required 
                    autofocus>
            </div>

            <div class="input-group">
                <label for="password">Senha</label>
                <input type="password" id="password" name="password" placeholder="Digite sua senha" required>
            </div>

            <!-- Rota de recuperação de senha -->
            <a href="{{ route('password.request') }}" class="esqueceu-senha">Esqueceu a senha?</a>

            <button type="submit">Entrar na Conta</button>
            
            <div class="links-rodape">
                <p>Ainda não tem sua carteirinha? <br> <a href="{{ route('register') }}">Cadastre-se agora</a></p>
                <a href="{{ route('home') }}" style="color: #9ca3af; font-size: 0.9rem; margin-top: 10px;"> Voltar para o início</a>
            </div>
        </form>
    </div>

    <script>
        document.getElementById('username').addEventListener('input', function (e) {
            let v = e.target.value.replace(/\D/g, ""); // Remove tudo que não é número
            
            // Limita a 11 dígitos
            if (v.length > 11) v = v.substring(0, 11);
            
            // Aplica a máscara 000.000.000-00
            v = v.replace(/(\d{3})(\d)/, "$1.$2");
            v = v.replace(/(\d{3})(\d)/, "$1.$2");
            v = v.replace(/(\d{3})(\d{1,2})$/, "$1-$2");
            
            e.target.value = v;
        });
    </script>
</body>
</html>
