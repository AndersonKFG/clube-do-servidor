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
            <h2>Criar Nova Senha</h2>
            <p>Digite sua nova senha de acesso abaixo.</p>
        </div>
            <form method="post" action="{{ route('password.update') }}">
                @csrf
                <input type="hidden" name="token" value="{{ $token }}">

                <div class="input-group">
                    <label>E-mail</label>
                    <input type="email" name="email" value="{{ $email ?? old('email') }}" readonly style="background-color: #e5e7eb;">
                    @error('email')
                        <div style="color: #ef4444; font-size: 0.8rem; margin-top: 4px;">{{ $message }}</div>
                    @enderror
                </div>

                <div class="input-group">
                    <label>Nova Senha</label>
                    <input type="password" name="password" required autofocus>
                    @error('password')
                        <div style="color: #ef4444; font-size: 0.8rem; margin-top: 4px;">{{ $message }}</div>
                    @enderror
                </div>

                <div class="input-group">
                    <label>Confirmar Nova Senha</label>
                    <input type="password" name="password_confirmation" required>
                </div>

                <button type="submit">Salvar Nova Senha</button>
            </form>
    </div>
</body>
</html>