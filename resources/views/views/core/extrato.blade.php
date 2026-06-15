<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>Meu Extrato - Clube do Servidor</title>
    <link rel="icon" type="image/x-icon" href="{{ asset('img/favicon.ico') }}">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Space+Grotesk:wght@600;700&display=swap" rel="stylesheet">
    
    <style>
        :root {
            --cor-principal: #018333;
            --cor-fundo: #f8fafc;
            --cor-texto: #1e293b;
        }

        body { margin: 0; font-family: 'Inter', sans-serif; background-color: var(--cor-fundo); color: var(--cor-texto); display: flex; flex-direction: column; min-height: 100vh; }

        /* HEADER */
        .app-header { background: white; padding: 15px 20px; display: flex; align-items: center; gap: 15px; box-shadow: 0 2px 10px rgba(0,0,0,0.03); position: sticky; top: 0; z-index: 100; }
        .btn-voltar { color: var(--cor-texto); text-decoration: none; font-size: 1.5rem; line-height: 1; padding: 5px; }
        .app-header h2 { margin: 0; font-family: 'Space Grotesk', sans-serif; font-size: 1.2rem; }

        .container { padding: 20px; flex: 1; max-width: 500px; margin: 0 auto; width: 100%; box-sizing: border-box; }

        /* CARD DE RESUMO (O gatilho de gamificação) */
        .card-resumo {
            background: linear-gradient(135deg, #018333 0%, #016226 100%);
            border-radius: 20px;
            padding: 25px 20px;
            color: white;
            box-shadow: 0 10px 25px rgba(1, 131, 51, 0.25);
            margin-bottom: 30px;
            text-align: center;
        }

        .resumo-label { font-size: 0.9rem; opacity: 0.9; font-weight: 500; text-transform: uppercase; letter-spacing: 0.5px; }
        .resumo-valor { font-family: 'Space Grotesk', sans-serif; font-size: 2.5rem; font-weight: 700; margin: 5px 0 15px 0; }
        
        .resumo-gasto { background: rgba(255,255,255,0.15); display: inline-block; padding: 6px 12px; border-radius: 20px; font-size: 0.85rem; font-weight: 500; }

        /* LISTA DO HISTÓRICO */
        .titulo-secao { font-family: 'Space Grotesk', sans-serif; font-size: 1.1rem; color: #475569; margin-bottom: 15px; }

        .lista-vendas { display: flex; flex-direction: column; gap: 12px; }

        .item-venda {
            background: white; border-radius: 16px; padding: 16px;
            display: flex; align-items: center; justify-content: space-between;
            box-shadow: 0 2px 8px rgba(0,0,0,0.02); border: 1px solid #f1f5f9;
        }

        .item-info { display: flex; flex-direction: column; gap: 4px; flex: 1; }
        .loja-nome { font-weight: 600; font-size: 1rem; color: #0f172a; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; max-width: 200px; }
        .data-venda { font-size: 0.8rem; color: #64748b; }
        
        .item-valores { display: flex; flex-direction: column; align-items: flex-end; gap: 4px; }
        .valor-pago { font-weight: 700; font-size: 1.05rem; color: var(--cor-texto); }
        .economia-tag { font-size: 0.75rem; font-weight: 600; color: #018333; background: #dcfce7; padding: 2px 6px; border-radius: 6px; }

        /* CORES DE STATUS */
        .status-dot { width: 10px; height: 10px; border-radius: 50%; margin-right: 12px; flex-shrink: 0; }
        .status-aprovada { background-color: #10b981; box-shadow: 0 0 0 3px #d1fae5; }
        .status-pendente { background-color: #f59e0b; box-shadow: 0 0 0 3px #fef3c7; }
        .status-recusada, .status-expirada { background-color: #ef4444; box-shadow: 0 0 0 3px #fee2e2; }

        /* Estilo para vendas que não deram certo (Opacidade menor) */
        .item-inativo { opacity: 0.6; }
        .item-inativo .valor-pago { text-decoration: line-through; color: #94a3b8; }
        .item-inativo .economia-tag { display: none; }
        .status-label { font-size: 0.75rem; color: #ef4444; font-weight: 600; }
        
        .empty-state { text-align: center; padding: 40px 20px; color: #64748b; }
        .empty-icon { font-size: 3rem; margin-bottom: 10px; opacity: 0.5; }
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
        <a href="{{ route('hub') }}" class="btn-voltar">←</a>
        <h2>Meu Extrato</h2>
    </header>

    <main class="container">
        
        <div class="card-resumo">
            <div class="resumo-label">Você já economizou</div>
            <div class="resumo-valor">R$ {{ number_format($economia_total ?? 0, 2, ',', '.') }}</div>
            <div class="resumo-gasto">Você teria gasto: R$ {{ number_format($teria_gasto ?? 0, 2, ',', '.') }}</div>
        </div>

        <h3 class="titulo-secao">Histórico de Compras</h3>

        <div class="lista-vendas">
            @forelse($vendas as $venda)
                <div class="item-venda @if($venda->status != 'aprovada' && $venda->status != 'pendente')item-inativo @endif">
                    
                    <div class="status-dot status-{{ $venda->status }}"></div>
                    
                    <div class="item-info">
                        <div class="loja-nome">{{ $venda->empresa->nome_empresa }}</div>
                        <div class="data-venda">{{ \Carbon\Carbon::parse($venda->data_registro)->format("d M Y • H:i") }}</div>
                        
                        @if($venda->status == 'pendente')
                            <div class="status-label" style="color: #f59e0b;">Aguardando Loja</div>
                        @elseif($venda->status == 'recusada')
                            <div class="status-label">Recusada</div>
                        @elseif($venda->status == 'expirada')
                            <div class="status-label">Expirada</div>
                        @endif
                    </div>
                    
                    <div class="item-valores">
                        <div class="valor-pago">R$ {{ $venda->valor_pago }}</div>
                        @if($venda->valor_total > $venda->valor_pago && $venda->status == 'aprovada')
                            <div class="economia-tag">Poupou R$ {{ number_format($venda->valor_economizado ?? 0, 2, ',', '.') }}</div>
                        @endif
                    </div>
                </div>
            @empty
                <div class="empty-state">
                    <div class="empty-icon"></div>
                    <h3>Nenhuma compra ainda</h3>
                    <p>Comece a usar o Clube do Servidor para ver sua economia crescer!</p>
                </div>
            @endforelse
        </div>

    </main>

</body>
</html>