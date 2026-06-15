<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>Registrar Compra</title>
    <link rel="icon" type="image/x-icon" href="{{ asset('img/favicon.ico') }}">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Space+Grotesk:wght@600;700&display=swap" rel="stylesheet">
    
    <style>
        :root {
            --cor-principal: #018333;
            --cor-fundo: #f8fafc;
            --cor-texto: #1e293b;
            --cor-borda: #cbd5e1;
        }

        body { margin: 0; font-family: 'Inter', sans-serif; background-color: var(--cor-fundo); color: var(--cor-texto); display: flex; flex-direction: column; min-height: 100vh; }

        /* HEADER TIPO APP */
        .app-header { background: white; padding: 15px 20px; display: flex; align-items: center; gap: 15px; box-shadow: 0 2px 10px rgba(0,0,0,0.03); position: sticky; top: 0; z-index: 100; }
        .btn-voltar { color: var(--cor-texto); text-decoration: none; font-size: 1.5rem; line-height: 1; padding: 5px; }
        .app-header h2 { margin: 0; font-family: 'Space Grotesk', sans-serif; font-size: 1.2rem; }

        .container { padding: 25px 20px; flex: 1; max-width: 500px; margin: 0 auto; width: 100%; box-sizing: border-box; }

        /* FORMULÁRIO */
        .input-group { margin-bottom: 25px; position: relative; }
        .input-group label { display: block; margin-bottom: 8px; font-weight: 600; font-size: 0.9rem; color: #475569; }
        .input-group input, .input-group textarea { width: 100%; padding: 16px; border: 1px solid var(--cor-borda); border-radius: 12px; font-size: 1rem; background: white; box-sizing: border-box; transition: border-color 0.2s; font-family: 'Inter', sans-serif; }
        .input-group input:focus, .input-group textarea:focus { outline: none; border-color: var(--cor-principal); }

        /* Destaque para os campos de valor */
        .input-valor { font-size: 1.5rem !important; font-weight: 700; color: var(--cor-principal); }

        /* BUSCA INTELIGENTE (AUTOCOMPLETE) */
        .autocomplete-results { position: absolute; top: 100%; left: 0; right: 0; background: white; border: 1px solid var(--cor-borda); border-radius: 12px; margin-top: 5px; box-shadow: 0 10px 25px rgba(0,0,0,0.1); z-index: 50; max-height: 200px; overflow-y: auto; display: none; }
        .autocomplete-item { padding: 15px; border-bottom: 1px solid #f1f5f9; cursor: pointer; font-weight: 500; }
        .autocomplete-item:last-child { border-bottom: none; }
        .autocomplete-item:active, .autocomplete-item:hover { background-color: #f8fafc; color: var(--cor-principal); }
        .search-icon { position: absolute; right: 15px; top: 40px; color: #94a3b8; pointer-events: none; }

        .btn-submit { width: 100%; padding: 18px; background: var(--cor-principal); color: white; border: none; border-radius: 12px; font-weight: 700; font-size: 1.1rem; cursor: pointer; margin-top: 10px; font-family: 'Space Grotesk', sans-serif; }
        
        /* ================= CORES DE VALIDAÇÃO REATIVA ================= */
        .input-erro-vermelho { color: #ef4444 !important; border-color: #ef4444 !important; }
        .input-erro-amarelo { color: #d97706 !important; border-color: #f59e0b !important; }

        .msg-validacao {
            font-size: 0.85rem;
            margin-top: 8px;
            padding: 10px 12px;
            border-radius: 8px;
            font-weight: 500;
            display: none; /* Invisível por padrão */
            line-height: 1.4;
        }

        .msg-vermelha { background-color: #fef2f2; color: #b91c1c; border: 1px solid #fca5a5; }
        .msg-amarela { background-color: #fffbeb; color: #b45309; border: 1px solid #fcd34d; }
    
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
        <a href="{{ route('hub') }}" class="btn-voltar">← </a>
        <h2>Nova Compra</h2>
    </header>

    <main class="container">

        @if($errors->any())
            <div style="margin-bottom: 20px;">
                @foreach($errors->all() as $error)
                    <div style="background-color: #fef2f2; color: #b91c1c; padding: 12px; border-radius: 8px; font-size: 0.9rem; text-align: center; border: 1px solid #f87171; margin-bottom: 10px;">
                        {{ $error }}
                    </div>
                @endforeach
            </div>
        @endif
        @if(session('error'))
            <div style="background-color: #fef2f2; color: #b91c1c; padding: 12px; border-radius: 8px; font-size: 0.9rem; text-align: center; border: 1px solid #f87171; margin-bottom: 20px;">
                {{ session('error') }}
            </div>
        @endif
        @if(session('success'))
            <div style="background-color: #d1fae5; color: #065f46; padding: 12px; border-radius: 8px; font-size: 0.9rem; text-align: center; border: 1px solid #10b981; margin-bottom: 20px;">
                {{ session('success') }}
            </div>
        @endif

        <div id="erro-front" style="display: none; background-color: #fef2f2; color: #b91c1c; padding: 12px; border-radius: 8px; font-size: 0.9rem; text-align: center; border: 1px solid #f87171; margin-bottom: 20px;"></div>

        <form method="post" id="formVenda">
            @csrf
            
            <div class="input-group">
                <label>Onde você comprou?</label>
                <input type="text" id="inputBuscaEmpresa" placeholder="Digite o nome da loja..." autocomplete="off" required>
                
                <input type="hidden" name="empresa_id" id="empresaIdReal" required>
                
                <div class="autocomplete-results" id="resultadosBusca"></div>
            </div>

            <div class="input-group">
                <label>Valor Original (Sem desconto)</label>
                <input type="text" name="valor_original" inputmode="numeric" class="mascara-dinheiro" placeholder="R$ 0,00" required>
            </div>

            <div class="input-group">
                <label>Valor Pago (Com desconto)</label>
                <input type="text" inputmode="numeric" name="valor_pago" id="inputValorPago" class="mascara-dinheiro input-valor" placeholder="R$ 0,00" required>
                <div id="msg-validacao-pago" class="msg-validacao"></div>
            </div>

            <div class="input-group">
                <label>O que foi comprado? (Opcional)</label>
                <textarea name="descricao" rows="2" placeholder="Ex: Remédios, Almoço, Mensalidade..."></textarea>
            </div>

            <button type="submit" class="btn-submit">Gerar QR Code de Validação</button>
        </form>
    </main>

    <script>
        // ================= LÓGICA DO AUTOCOMPLETE (AJAX) =================
        const inputBusca = document.getElementById('inputBuscaEmpresa');
        const resultadosBusca = document.getElementById('resultadosBusca');
        const inputIdReal = document.getElementById('empresaIdReal');
        let timeoutBusca = null;

        inputBusca.addEventListener('input', function() {
            const termo = this.value.trim();
            
            // Se apagar, reseta o ID invisível e some com a lista
            if (termo.length < 2) {
                resultadosBusca.style.display = 'none';
                inputIdReal.value = '';
                return;
            }

            // Evita ficar chamando o servidor a cada letra (Debounce de 300ms)
            clearTimeout(timeoutBusca);
            timeoutBusca = setTimeout(() => {
                fetch(`/api/buscar-empresas?q=${encodeURIComponent(termo)}`)
                    .then(response => response.json())
                    .then(data => {
                        resultadosBusca.innerHTML = '';
                        if (data.empresas.length > 0) {
                            data.empresas.forEach(empresa => {
                                const div = document.createElement('div');
                                div.className = 'autocomplete-item';
                                div.textContent = empresa.nome;
                                
                                // Ao clicar em uma empresa da lista
                                div.addEventListener('click', () => {
                                    inputBusca.value = empresa.nome; // Preenche o visual
                                    inputIdReal.value = empresa.id;  // Salva o ID real
                                    resultadosBusca.style.display = 'none'; // Esconde a lista
                                });
                                
                                resultadosBusca.appendChild(div);
                            });
                            resultadosBusca.style.display = 'block';
                        } else {
                            resultadosBusca.innerHTML = '<div class="autocomplete-item" style="color: #ef4444;">Nenhuma loja encontrada</div>';
                            resultadosBusca.style.display = 'block';
                        }
                    });
            }, 300);
        });

        // Esconde a lista se clicar fora dela
        document.addEventListener('click', function(e) {
            if (e.target !== inputBusca && e.target !== resultadosBusca) {
                resultadosBusca.style.display = 'none';
            }
        });

        // ================= LÓGICA DA MÁSCARA DE DINHEIRO =================
        const camposMoeda = document.querySelectorAll('.mascara-dinheiro');
        
        camposMoeda.forEach(campo => {
            campo.addEventListener('input', function(e) {
                let valor = e.target.value.replace(/\D/g, ''); // Remove tudo que não é número
                if (valor === '') {
                    e.target.value = '';
                    return;
                }
                
                valor = (parseInt(valor) / 100).toFixed(2) + ''; // Divide por 100 para ter os centavos
                valor = valor.replace('.', ','); // Troca ponto por vírgula
                valor = valor.replace(/(\d)(?=(\d{3})+(?!\d))/g, '$1.'); // Coloca pontos nos milhares
                
                e.target.value = 'R$ ' + valor;
            });
        });

        // ================= VALIDAÇÃO REATIVA (REAL-TIME) =================
        const inputOrig = document.querySelector('input[name="valor_original"]');
        const inputPag = document.getElementById('inputValorPago');
        const msgErro = document.getElementById('msg-validacao-pago');
        const btnSubmit = document.querySelector('.btn-submit');

        function parseDinheiro(valorFormatado) {
            if (!valorFormatado) return 0;
            const apenasNumeros = valorFormatado.replace(/\D/g, '');
            return parseFloat(apenasNumeros) / 100;
        }

        function checarValoresReais() {
            const valOriginal = parseDinheiro(inputOrig.value);
            const valPago = parseDinheiro(inputPag.value);

            // Reseta tudo para o estado "Verde/Normal"
            inputPag.classList.remove('input-erro-vermelho', 'input-erro-amarelo');
            msgErro.style.display = 'none';
            btnSubmit.disabled = false;
            btnSubmit.style.opacity = '1';

            // Só valida se os dois campos já tiverem algum valor digitado
            if (valOriginal > 0 && valPago > 0) {
                
                // CENA 1: Valor pago MAIOR que o original (Vermelho)
                if (valPago > valOriginal) {
                    inputPag.classList.add('input-erro-vermelho');
                    msgErro.textContent = "O valor pago não pode ser maior que o valor original da compra.";
                    msgErro.className = "msg-validacao msg-vermelha";
                    msgErro.style.display = 'block';
                    
                    // Trava o botão
                    btnSubmit.disabled = true;
                    btnSubmit.style.opacity = '0.5';
                } 
                // CENA 2: Valor pago MENOR ou IGUAL, mas desconto não atinge os 5% (Amarelo)
                else {
                    const percentualDesconto = ((valOriginal - valPago) / valOriginal) * 100;
                    
                    if (percentualDesconto < 5) {
                        inputPag.classList.add('input-erro-amarelo');
                        msgErro.textContent = "O Clube requisita que as lojas forneçam no mínimo 5% de desconto. Por favor, informe à loja o erro para que seja recalculado.";
                        msgErro.className = "msg-validacao msg-amarela";
                        msgErro.style.display = 'block';
                        
                        // Trava o botão
                        btnSubmit.disabled = true;
                        btnSubmit.style.opacity = '0.5';
                    }
                }
            }
        }

        // Fica "escutando" a digitação nos dois campos e recalcula na hora
        inputOrig.addEventListener('input', checarValoresReais);
        inputPag.addEventListener('input', checarValoresReais);

    </script>
</body>
</html>
