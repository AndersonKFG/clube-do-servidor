<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Recuperar Senha</title>
    <link rel="icon" type="image/x-icon" href="{{ asset('img/favicon.ico') }}">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&family=Space+Grotesk:wght@700&display=swap" rel="stylesheet">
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
    <style>
        body { font-family: 'Inter', sans-serif; background-color: #f3f4f6; color: #1f2937; margin: 0; padding: 20px; display: flex; justify-content: center; align-items: center; min-height: 100vh; }
        .container { width: 100%; max-width: 450px; background: #ffffff; padding: 40px; border-radius: 16px; box-shadow: 0 10px 25px rgba(0,0,0,0.05); border-top: 6px solid #018333; }
        .form-header { text-align: center; margin-bottom: 30px; }
        .form-header h2 { font-family: 'Space Grotesk', sans-serif; color: #018333; font-size: 2rem; margin: 0 0 10px 0; }
        .form-header p { color: #6b7280; margin: 0; font-size: 0.95rem; line-height: 1.5; }
        .input-group { margin-bottom: 20px; }
        .input-group label { display: block; margin-bottom: 8px; font-weight: 600; color: #374151; font-size: 0.9rem; }
        .input-group input { width: 100%; padding: 12px 15px; border: 1px solid #d1d5db; border-radius: 8px; box-sizing: border-box; font-family: 'Inter', sans-serif; font-size: 1rem; background-color: #f9fafb; color: #111827; }
        .input-group input:focus { outline: none; background-color: #ffffff; border-color: #018333; box-shadow: 0 0 0 4px rgba(1, 131, 51, 0.15); }
        button[type="submit"] { background-color: #018333; color: white; border: none; padding: 16px; border-radius: 8px; font-size: 1.1rem; font-family: 'Space Grotesk', sans-serif; font-weight: 700; cursor: pointer; width: 100%; transition: all 0.3s ease; }
        button[type="submit"]:hover { background-color: #016226; transform: translateY(-2px); }
        .links-rodape { text-align: center; margin-top: 25px; }
        .links-rodape a { color: #6b7280; text-decoration: none; font-size: 0.9rem; font-weight: 500; }
    </style>
</head>
<body>
    <div class="container">
        <div class="form-header">
            <h2>Recuperar Senha</h2>
            <p>Digite o CPF cadastrado na sua conta. Enviaremos um link seguro para o e-mail associado a ele.</p>
        </div>
        <form method="post" action="{{ route('password.email') }}">
            @csrf
            <div class="input-group">
                <label>Seu CPF</label>
                <input type="text" name="cpf" placeholder="000.000.000-00" required oninput="mascaraCPF(this)" maxlength="14">
            </div>
            @error('cpf')
                <div style="color: #ef4444; font-size: 0.8rem; margin-top: -15px; margin-bottom: 15px; text-align: left;">{{ $message }}</div>
            @enderror
            <button type="submit">Enviar link de recuperação</button>
            <div class="links-rodape">
                <a href="{{ route('login') }}">← Voltar para o Login</a>
            </div>
        </form>
    </div>

    <script>
        window.validarCPF = function(cpf) {
            cpf = cpf.replace(/\D/g, '');
            if(cpf.length !== 11 || /^(\d)\1{10}$/.test(cpf)) return false;
            let soma = 0, resto;
            for(let i=1; i<=9; i++) soma += parseInt(cpf.substring(i-1, i)) * (11 - i);
            resto = (soma * 10) % 11;
            if((resto == 10) || (resto == 11)) resto = 0;
            if(resto != parseInt(cpf.substring(9, 10))) return false;
            soma = 0;
            for(let i=1; i<=10; i++) soma += parseInt(cpf.substring(i-1, i)) * (12 - i);
            resto = (soma * 10) % 11;
            if((resto == 10) || (resto == 11)) resto = 0;
            if(resto != parseInt(cpf.substring(10, 11))) return false;
            return true;
        };

        document.querySelector('form').addEventListener('submit', function(e) {
            const input = document.querySelector('input[name="cpf"]');
            if (input && input.value) {
                if (!window.validarCPF(input.value)) {
                    e.preventDefault();
                    alert('CPF inválido. Verifique os números digitados.');
                    input.style.borderColor = 'red';
                }
            }
        });

        function mascaraCPF(input) {
            let v = input.value.replace(/\D/g, "");
            v = v.replace(/(\d{3})(\d)/, "$1.$2");
            v = v.replace(/(\d{3})(\d)/, "$1.$2");
            v = v.replace(/(\d{3})(\d{1,2})$/, "$1-$2");
            input.value = v;
        }
    </script>
</body>
</html>