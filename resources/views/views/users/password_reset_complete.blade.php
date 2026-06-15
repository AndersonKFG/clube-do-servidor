<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Recuperar Senha</title>
    <link rel="icon" type="image/x-icon" href="{{ asset('img/favicon.ico') }}">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Space+Grotesk:wght@500;700&display=swap" rel="stylesheet">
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
            <div style="font-size: 3rem; margin-bottom: 10px;">âœ…</div>
            <h2>Senha Atualizada!</h2>
            <p>Sua nova senha foi salva com sucesso. Você já pode acessar a plataforma.</p>
        </div>
        <a href="{{ route('login') }}" style="display: block; text-align: center; background-color: #018333; color: white; padding: 16px; border-radius: 8px; text-decoration: none; font-family: 'Space Grotesk', sans-serif; font-weight: 700; margin-top: 20px;">
            Acessar minha conta
        </a>
    </div>
</body>
</html>
