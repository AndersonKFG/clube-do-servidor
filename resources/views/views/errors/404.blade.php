<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Página não encontrada - Clube do Servidor</title>
    <link rel="icon" type="image/x-icon" href="{{ asset('img/favicon.ico') }}">

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;800&display=swap" rel="stylesheet">

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            min-height: 100vh;
            font-family: 'Inter', sans-serif;
            background: #f8fafc;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
            color: #0f172a;
        }

        .container {
            width: 100%;
            max-width: 700px;
            text-align: center;
        }

        .bonequinho {
            width: 100%;
            max-width: 420px;
            margin: 0 auto 10px;
            display: block;
        }

        .error-code {
            font-size: clamp(5rem, 12vw, 8rem);
            font-weight: 800;
            line-height: 1;
            margin: 0;
            color: #16a34a;
            letter-spacing: -4px;
        }

        .btn-voltar {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 10px;

            background: #16a34a;
            color: #fff;

            padding: 14px 32px;
            border-radius: 14px;

            text-decoration: none;
            font-weight: 700;
            font-size: 1rem;

            transition: 0.2s ease;
            box-shadow: 0 10px 25px rgba(22, 163, 74, 0.25);
        }

        .btn-voltar:hover {
            background: #15803d;
            transform: translateY(-2px);
        }

        @media (max-width: 640px) {

            .bonequinho {
                max-width: 320px;
            }
        }
    </style>
</head>
<body>

    <div class="container">

        {{-- Bonequinho principal --}}
        <img
            src="{{ asset('img/clubinho_errors/clubinho_erro_404.png') }}"
            alt="Erro 404"
            class="bonequinho"
        >

        <a href="{{ url('/') }}" class="btn-voltar">
            Voltar para o início
        </a>

    </div>

</body>
</html>