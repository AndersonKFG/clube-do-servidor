<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>Confirmar Venda</title>
    <link rel="icon" type="image/x-icon" href="{{ asset('img/favicon.ico') }}">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Space+Grotesk:wght@600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    
    <style>
        body { margin: 0; font-family: 'Inter', sans-serif; background-color: #f8fafc; color: #1e293b; display: flex; flex-direction: column; min-height: 100vh; }
        .app-header { background: white; padding: 15px 20px; text-align: center; box-shadow: 0 2px 10px rgba(0,0,0,0.03); }
        .container { padding: 25px 20px; flex: 1; max-width: 500px; margin: 0 auto; width: 100%; box-sizing: border-box; display: flex; flex-direction: column; }
        
        .card-resumo { background: white; padding: 25px; border-radius: 20px; box-shadow: 0 10px 30px rgba(0,0,0,0.05); text-align: center; margin-bottom: 20px; border: 1px solid #e2e8f0; }
        
        .cliente-nome { font-family: 'Space Grotesk', sans-serif; font-size: 1.4rem; margin: 0 0 5px 0; color: #0f172a; text-transform: uppercase; }
        .cliente-cpf { color: #64748b; font-size: 0.95rem; margin-bottom: 20px; }
        
        .divider { height: 1px; background: #e2e8f0; margin: 20px 0; }

        .valor-original { color: #ef4444; text-decoration: line-through; font-size: 1.2rem; font-weight: 600; }
        .badge-desconto { background-color: #018333; color: white; padding: 4px 10px; border-radius: 20px; font-size: 0.85rem; font-weight: 700; margin-left: 8px; }
        
        .valor-final-label { font-size: 0.9rem; color: #64748b; font-weight: 600; text-transform: uppercase; margin-top: 15px; }
        .valor-final { font-size: 2.5rem; font-weight: 800; color: #018333; margin: 5px 0; }

        .btn-aprovar { width: 100%; padding: 20px; background: #018333; color: white; border: none; border-radius: 16px; font-weight: 700; font-size: 1.2rem; cursor: pointer; margin-bottom: 15px; transition: transform 0.2s; box-shadow: 0 10px 25px rgba(1, 131, 51, 0.2); }
        .btn-aprovar:active { transform: scale(0.98); }
        
        .btn-recusar { width: 100%; padding: 18px; background: white; color: #ef4444; border: 2px solid #ef4444; border-radius: 16px; font-weight: 700; font-size: 1.1rem; cursor: pointer; transition: transform 0.2s; }
        .btn-recusar:active { transform: scale(0.98); }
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

    <header class="app-header">
        <h2 style="margin:0; font-family: 'Space Grotesk'; font-size: 1.2rem;">Confirmação no Caixa</h2>
    </header>

    <main class="container">
        <div class="card-resumo">
            <h3 class="cliente-nome">{{ $venda->servidor->complete_name }}</h3>
            <div class="cliente-cpf">CPF: ***.{{ substr($venda->servidor->cpf, 3, 3) }}.***-**</div>
            
            <div class="divider"></div>

            @if($venda->valor_total > $venda->valor_pago)
            <div style="display: flex; align-items: center; justify-content: center; margin-bottom: 5px;">
                <span class="valor-original">R$ {{ $venda->valor_total }}</span>
                <span class="badge-desconto"> {{ $percentual_desconto }}% OFF</span>
            </div>
            @endif
            
            <div class="valor-final-label">VALOR A COBRAR</div>
            <div class="valor-final">R$ {{ $venda->valor_pago }}</div>
            
            @if($venda->descricao)
            <div style="margin-top: 15px; padding: 10px; background: #f1f5f9; border-radius: 8px; font-size: 0.9rem; color: #475569;">
                <strong>Ref:</strong> {{ $venda->descricao }}
            </div>
            @endif
        </div>

        <form method="post" id="form-recusar" style="margin-top: auto;">
            @csrf
            <button type="submit" name="acao" value="aprovar" class="btn-aprovar">APROVAR E FINALIZAR</button>
            <button type="button" class="btn-recusar" onclick="confirmarRecusa()">RECUSAR VENDA</button>
            <input type="hidden" name="acao" id="acao_hidden" value="aprovar">
        </form>
    </main>

    <script>
        function confirmarRecusa() {
            Swal.fire({
                title: 'Tem certeza?',
                text: 'Deseja recusar e cancelar esta venda?',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#ef4444',
                cancelButtonColor: '#9ca3af',
                confirmButtonText: 'Sim, Recusar',
                cancelButtonText: 'Cancelar'
            }).then((result) => {
                if (result.isConfirmed) {
                    document.getElementById('acao_hidden').value = 'recusar';
                    document.getElementById('form-recusar').submit();
                }
            });
        }
    </script>
</body>
</html>
