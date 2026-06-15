
<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Painel - Clube do Servidor</title>
    <link rel="icon" type="image/x-icon" href="{{ asset('img/favicon.ico') }}">
    <link
        href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Space+Grotesk:wght@500;700&display=swap"
        rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.5.13/cropper.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://unpkg.com/imask"></script>

    <!-- Linkando o CSS externo -->
    <link rel="stylesheet" href="{{ asset('css/dashboard.css') }}">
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

    <!-- ================= NOTIFICAÇÕES (TOASTS) ================= -->
    @if($errors->any() || session('error') || session('success'))
    <div class="toast-container">
        @foreach($errors->all() as $error)
        <div class="toast toast-error">
            <span>{{ $error }}</span>
            <button onclick="this.parentElement.style.display='none'">×</button>
        </div>
        @endforeach
        @if(session('error'))
        <div class="toast toast-error">
            <span>{{ session('error') }}</span>
            <button onclick="this.parentElement.style.display='none'">×</button>
        </div>
        @endif
        @if(session('success'))
        <div class="toast toast-success">
            <span>{{ session('success') }}</span>
            <button onclick="this.parentElement.style.display='none'">×</button>
        </div>
        @endif
    </div>
    @endif

    <!-- ================= SIDEBAR MOBILE ================= -->
    
    <div class="mobile-header">
        <button class="btn-menu-mobile" onclick="toggleSidebar()"> Menu</button>
        <h2>Painel Clube</h2>
    </div>
    
    <div class="sidebar-overlay" onclick="toggleSidebar()"></div>
    
    <!-- ================= SIDEBAR DINÂMICA ================= -->

    <div class="sidebar">
        <div style="text-align: center; margin-bottom: 10px;">
            <a href="{{ route('home') }}">
                <img src="{{ asset('img/logo-clube-cch.png') }}" alt="Logo Clube" style="max-width: 240px; height: auto;">
            </a>
        </div>
        <h2>Clube do<br>Servidor</h2>

        <div class="menu-titulo">Pessoal</div>
        <div class="menu-item ativo" onclick="mudarAba('perfil', this)">Meu Perfil</div>

        @if($is_admin || $is_owner || $is_server || $is_caixa)
        <div class="menu-item" onclick="window.location.href=`{{ route('hub') }}`">Acessar HUB de vendas</div>
        @endif


        @if($is_server)
        <div class="menu-item" onclick="mudarAba('carteirinha', this)">Minha Carteirinha</div>
        @endif

        @if($is_owner)
        <div class="menu-titulo">Lojista</div>
        <div class="menu-item" onclick="mudarAba('minhas-empresas', this)">Minhas Empresas</div>
        @endif

        @if($is_admin)
        <div class="menu-titulo">Administração</div>
        <div class="menu-item" onclick="mudarAba('admin-empresas', this)">Gestão de Empresas</div>
        <div class="menu-item" onclick="mudarAba('admin-usuarios', this)">Gestão de Usuários</div>
        @endif

        @if($is_admin || $is_owner)
        <div class="menu-titulo">Inteligência</div>
        <div class="menu-item" onclick="mudarAba('relatorios', this)">Relatórios</div>
        @endif

        @if(auth()->check() && auth()->user()->is_superuser)
        <div class="menu-titulo">Master</div>
        <div class="menu-item" onclick="window.location.href=`{{ route('inteligencia.index') }}`">Base de Servidores</div>
        <div class="menu-item" onclick="mudarAba('master-managers', this)">Gestão de Managers</div>
        <div class="menu-item" onclick="mudarAba('master-logs', this)">Rastreador de Ações</div>
        @endif

        <a href="{{ route('logout') }}" 
            onclick="event.preventDefault(); document.getElementById('logout-form').submit();"
            class="btn-sair">
            Sair
        </a>
        <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
            @csrf
        </form>

        <div class="sidebar-footer" style="margin-top: auto; text-align: center; padding-top: 20px; border-top: 1px solid var(--cor-borda);">
            <div style="font-size: 0.8rem; color: #6b7280; margin-bottom: 10px; font-weight: 600; text-transform: uppercase;">Siga o Clube</div>
            <div style="display: flex; justify-content: center; gap: 15px;">
                <a href="https://instagram.com/clubedoservidor" target="_blank" style="color: #64748b; text-decoration: none; font-size: 1.5rem; transition: 0.2s;" onmouseover="this.style.color='#E1306C'" onmouseout="this.style.color='#64748b'">
                    <img src="https://cdn-icons-png.flaticon.com/512/174/174855.png" alt="Instagram" style="width: 24px; height: 24px; filter: grayscale(100%); opacity: 0.7; transition: 0.2s;" onmouseover="this.style.filter='grayscale(0%)'; this.style.opacity='1'" onmouseout="this.style.filter='grayscale(100%)'; this.style.opacity='0.7'">
                </a>
                <a href="https://wa.me/556599999999" target="_blank" style="color: #64748b; text-decoration: none; font-size: 1.5rem; transition: 0.2s;" onmouseover="this.style.color='#25D366'" onmouseout="this.style.color='#64748b'">
                    <img src="https://cdn-icons-png.flaticon.com/512/733/733585.png" alt="WhatsApp" style="width: 24px; height: 24px; filter: grayscale(100%); opacity: 0.7; transition: 0.2s;" onmouseover="this.style.filter='grayscale(0%)'; this.style.opacity='1'" onmouseout="this.style.filter='grayscale(100%)'; this.style.opacity='0.7'">
                </a>
            </div>
        </div>
    </div>

    <!-- ================= CONTEÚDO PRINCIPAL ================= -->
    <div class="main-content">
        
        <!-- Renderizar aba do Meu Perfil -->
        @include('core.partials_dashboard.aba_perfil')

        <!-- Renderiza a aba de Minha Carteirinha -->
        @if($is_server)
            @include('core.partials_dashboard.aba_carteirinha')
        @endif

        <!-- Renderiza a aba de Minhas Empresas -->
        @if($is_owner)
            @include('core.partials_dashboard.aba_minhas_empresas')
        @endif

        <!-- Renderiza as abas de Administradores para Empresas e Usuários -->
        @if($is_admin)
            @include('core.partials_dashboard.aba_admin_empresas')
            @include('core.partials_dashboard.aba_admin_usuarios')
        @endif

        <!-- Renderiza a aba de Relatórios -->
        @if($is_admin || $is_owner)
            @include('core.partials_dashboard.aba_relatorios')
        @endif

        <!-- Renderiza as abas de Master -->
        @if(auth()->check() && auth()->user()->is_superuser)
            @include('core.partials_dashboard.aba_master_managers')
            @include('core.partials_dashboard.aba_master_logs')
        @endif

    </div>

    <!-- Linkando o JS externo -->
    <script src="{{ asset('js/dashboard.js') }}"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.5.13/cropper.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <script>
        // Variáveis globais para guardar as instâncias dos gráficos e não bugar ao atualizar
        let chartFat = null;
        let chartCaixas = null;
        let chartSec = null;
        let chartVinc = null;
        let chartTopEmpresas = null;

        // Formata número para Dinheiro (R$)
        function formatarMoeda(valor) {
            return new Intl.NumberFormat('pt-BR', { style: 'currency', currency: 'BRL' }).format(valor);
        }

        function mudarAbaRelatorio(tipo, btnClicado) {
            document.querySelectorAll('.sub-secao-relatorio').forEach(el => el.style.display = 'none');
            document.querySelectorAll('.btn-tab-relatorio').forEach(el => el.classList.remove('ativo'));
            
            document.getElementById('sub-relatorio-' + tipo).style.display = 'block';
            btnClicado.classList.add('ativo');

            if (tipo === 'empresa') carregarDadosRelatorioEmpresa();
            else if (tipo === 'usuario') carregarDadosRelatorioUsuario();
        }

        // ================= MOTOR ATUALIZADO: RELATÓRIO DA EMPRESA =================
        function carregarDadosRelatorioEmpresa() {
            const empid = document.getElementById('filtroEmpresaRelatorio').value;
            const dtIni = document.getElementById('filtroEmpresaDataInicio').value;
            const dtFim = document.getElementById('filtroEmpresaDataFim').value;
            const caixa = document.getElementById('filtroEmpresaCaixa').value;
            
            fetch(`/api/relatorios/empresa/?empresa_id=${empid}&data_inicio=${dtIni}&data_fim=${dtFim}&caixa_id=${caixa}`)
                .then(res => res.json())
                .then(data => {
                    if(data.erro) return;

                    // Atualiza os KPIs na hora com os novos cálculos filtrados
                    document.getElementById('kpi_vol_original').textContent = formatarMoeda(data.kpis.vol_original);
                    document.getElementById('kpi_desc_concedidos').textContent = formatarMoeda(data.kpis.desc_concedidos);
                    document.getElementById('kpi_vol_vendido').textContent = formatarMoeda(data.kpis.vol_vendido);
                    document.getElementById('kpi_ticket_medio').textContent = formatarMoeda(data.kpis.ticket_medio);
                    document.getElementById('kpi_vendas_aprovadas').textContent = data.kpis.qtd_vendas;

                    // Atualiza as opções do dropdown de caixas de forma dinâmica
                    const selectCaixa = document.getElementById('filtroEmpresaCaixa');
                    const valorSelecionadoAtual = selectCaixa.value;
                    
                    // Mantém apenas a opção padrão estável para não quebrar o foco
                    selectCaixa.innerHTML = '<option value="todos">Todos os Operadores</option>';
                    data.caixas_opcoes.forEach(c => {
                        const opt = document.createElement('option');
                        opt.value = c.id;
                        opt.textContent = c.nome;
                        if(c.id == valorSelecionadoAtual) opt.selected = true;
                        selectCaixa.appendChild(opt);
                    });

                    // Renderiza Gráfico 1: Linhas de Tendência
                    const ctxFat = document.getElementById('graficoFaturamento').getContext('2d');
                    if (chartFat) chartFat.destroy();
                    chartFat = new Chart(ctxFat, {
                        type: 'line',
                        data: {
                            labels: data.grafico_faturamento.labels,
                            datasets: [
                                { label: 'Faturamento Líquido (R$)', data: data.grafico_faturamento.faturamento, borderColor: '#018333', backgroundColor: 'rgba(1, 131, 51, 0.05)', fill: true, tension: 0.2 },
                                { label: 'Descontos Concedidos (R$)', data: data.grafico_faturamento.descontos, borderColor: '#ef4444', backgroundColor: 'rgba(239, 68, 68, 0.05)', fill: true, tension: 0.2 }
                            ]
                        },
                        options: { responsive: true, maintainAspectRatio: false }
                    });

                    // Renderiza Gráfico 2: Ranking Caixas
                    const ctxCaixas = document.getElementById('graficoCaixas').getContext('2d');
                    if (chartCaixas) chartCaixas.destroy();
                    chartCaixas = new Chart(ctxCaixas, {
                        type: 'bar',
                        data: {
                            labels: data.grafico_caixas.labels,
                            datasets: [{ label: 'Validações Confirmadas', data: data.grafico_caixas.dados, backgroundColor: '#f59e0b', borderRadius: 6 }]
                        },
                        options: { indexAxis: 'y', responsive: true, maintainAspectRatio: false }
                    });

                    // Renderiza Gráfico 3: Top Empresas
                    const ctxTopEmpresas = document.getElementById('graficoTopEmpresas').getContext('2d');
                    if (chartTopEmpresas) chartTopEmpresas.destroy();
                    chartTopEmpresas = new Chart(ctxTopEmpresas, {
                        type: 'bar',
                        data: {
                            labels: data.grafico_top_empresas.labels,
                            datasets: [{ label: 'Faturamento Bruto (R$)', data: data.grafico_top_empresas.dados, backgroundColor: '#8b5cf6', borderRadius: 6 }]
                        },
                        options: { indexAxis: 'y', responsive: true, maintainAspectRatio: false }
                    });
                });
        }

        // ================= MOTOR ATUALIZADO: RELATÓRIO DO ADMIN =================
        function carregarDadosRelatorioUsuario() {
            const sec = document.getElementById('filtroUserSecretaria').value;
            const vinc = document.getElementById('filtroUserVinculo').value;
            const dtIni = document.getElementById('filtroUserDataInicio').value;
            const dtFim = document.getElementById('filtroUserDataFim').value;
            const busca = document.getElementById('filtroUserBusca').value;
            
            fetch(`/api/relatorios/usuarios/?secretaria=${sec}&vinculo=${vinc}&data_inicio=${dtIni}&data_fim=${dtFim}&busca_servidor=${encodeURIComponent(busca)}`)
                .then(res => res.json())
                .then(data => {
                    if(data.erro) return;

                    // Atualiza os KPIs Analíticos
                    document.getElementById('kpi_total_servidores').textContent = data.kpis.total_servidores;
                    document.getElementById('kpi_cartoes_emitidos').textContent = data.kpis.cartoes_emitidos;
                    document.getElementById('kpi_economia_gerada').textContent = formatarMoeda(data.kpis.economia_gerada);

                    // Re-renderiza Gráfico 1: Secretarias
                    const ctxSec = document.getElementById('graficoSecretarias').getContext('2d');
                    if (chartSec) chartSec.destroy();
                    chartSec = new Chart(ctxSec, {
                        type: 'bar',
                        data: {
                            labels: data.grafico_secretarias.labels,
                            datasets: [{ label: 'Inscrições por Órgão', data: data.grafico_secretarias.dados, backgroundColor: '#3b82f6', borderRadius: 4 }]
                        },
                        options: { responsive: true, maintainAspectRatio: false }
                    });

                    // Re-renderiza Gráfico 2: Pizza de Vínculos
                    const ctxVinc = document.getElementById('graficoVinculos').getContext('2d');
                    if (chartVinc) chartVinc.destroy();
                    chartVinc = new Chart(ctxVinc, {
                        type: 'doughnut',
                        data: {
                            labels: data.grafico_vinculos.labels,
                            datasets: [{ data: data.grafico_vinculos.dados, backgroundColor: ['#018333', '#f59e0b', '#3b82f6', '#8b5cf6', '#ef4444', '#10b981'] }]
                        },
                        options: { responsive: true, maintainAspectRatio: false, cutout: '65%' }
                    });
                });
        }
        
        // Exportações (Em breve)
        function exportarRelatorioEmpresa() { Swal.fire('Em breve', 'Ação para exportar Excel detectada!', 'info'); }
        function exportarBaseUsuarios() { Swal.fire('Em breve', 'Ação para baixar mailing detectada!', 'info'); }

        // MÁGICA FINAL: Assim que a página carrega, já dispara a busca de dados da empresa para os gráficos não começarem vazios!
        document.addEventListener('DOMContentLoaded', () => {
            // Pequeno delay pra garantir que os botões existem na tela
            setTimeout(() => {
                const btnAtivo = document.querySelector('.btn-tab-relatorio.ativo');
                if (btnAtivo) {
                    btnAtivo.click();
                } else {
                    carregarDadosRelatorioEmpresa();
                }
            }, 100);
        });

        function confirmarExclusao(e, form) {
            e.preventDefault();
            Swal.fire({
                title: 'Tem certeza?',
                text: 'Tem certeza absoluta que deseja apagar os arquivos físicos (PDF e PNG) da carteirinha? O servidor terá que gerar um documento do zero se a emissão estiver liberada.',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#ef4444',
                cancelButtonColor: '#9ca3af',
                confirmButtonText: 'Sim, excluir!',
                cancelButtonText: 'Cancelar'
            }).then((result) => {
                if (result.isConfirmed) {
                    form.submit();
                }
            });
        }
    </script>

    <!-- ================= MODAIS EXCLUSIVOS DO ADMIN ================= -->
    @if($is_admin)
        <!-- MODAL 1: CADASTRAR NOVA EMPRESA (Somente Admin) -->
        <div class="modal-overlay" id="modalNovaEmpresa">
            <div class="modal-content">
                <button class="btn-fechar-modal" onclick="fecharModal('modalNovaEmpresa')">×</button>
                <div class="modal-header">
                    <h3>Nova Empresa Parceira</h3>
                    <p>Crie o acesso para o lojista preencher o resto.</p>
                </div>

                <form method="post" action="{{ route('empresa.cadastrar') }}">
                    @csrf
                    <input type="hidden" name="acao" value="cadastrar_empresa">

                    <div class="input-group">
                        <label>CNPJ da Empresa</label>
                        <input type="text" name="cnpj" id="inputCnpjNovo" placeholder="00.000.000/0000-00" maxlength="18"
                            required>
                    </div>

                    <div class="input-group">
                        <label>CPF do Proprietário (Já deve ter cadastro)</label>
                        <input type="text" name="cpf_dono" id="inputCpfDono" placeholder="000.000.000-00" maxlength="14"
                            required autocomplete="off">
                        <div id="feedbackNomeDono" style="font-size: 0.85rem; margin-top: 6px; min-height: 18px;"></div>
                    </div>

                    <div class="input-group">
                        <label>Nome Fantasia Inicial</label>
                        <input type="text" name="nome_fantasia" placeholder="Nome que aparecerá na lista" required>
                    </div>

                    <div class="input-group">
                        <label>Segmento Principal</label>
                        <select name="segmento" required>
                            <option value="gastronomia">Gastronomia</option>
                            <option value="saude">Saúde</option>
                            <option value="educacao">Educação</option>
                            <option value="esporte">Esporte e Lazer</option>
                            <option value="automotivo">Automotivo</option>
                            <option value="servicos">Serviços Gerais</option>
                        </select>
                    </div>

                    <button type="submit" class="btn-primario" style="width: 100%; margin-top: 10px;">Criar Empresa
                        Oculta</button>
                </form>
            </div>
        </div>

        <!-- MODAL 3: GERENCIAR USUÁRIOS (Somente Admin) -->
        <div class="modal-overlay" id="modalGerenciarUsuario">
            <div class="modal-content" style="max-width: 550px; max-height: 90vh; overflow-y: auto; overscroll-behavior: contain; -webkit-overflow-scrolling: touch;">
                <button class="btn-fechar-modal" onclick="fecharModal('modalGerenciarUsuario')">×</button>
                <div class="modal-header">
                    <h3>Gerenciar Ficha do Servidor</h3>
                    <p>Controle de dados visíveis, auditoria de CPF e aplicação de restrições.</p>
                </div>

                <!-- MENU DE ABAS DO USUÁRIO -->
                <div style="display: flex; gap: 10px; border-bottom: 2px solid #e2e8f0; margin-bottom: 20px; overflow-x: auto; padding-bottom: 5px;">
                    <button type="button" class="btn-tab-modal-user ativo" onclick="mudarAbaModalUsuario('tabUsuarioDados', this)" style="background:none; border:none; padding: 8px 12px; font-weight: 600; cursor: pointer; color: var(--cor-principal); border-bottom: 3px solid var(--cor-principal); white-space: nowrap;"> Dados Pessoais</button>
                    <button type="button" class="btn-tab-modal-user" onclick="mudarAbaModalUsuario('tabUsuarioRestricoes', this)" style="background:none; border:none; padding: 8px 12px; font-weight: 600; cursor: pointer; color: #64748b; border-bottom: 3px solid transparent; white-space: nowrap;">️ Restrições e Acesso</button>
                    @if(auth()->user()->is_superuser)
                    <button type="button" class="btn-tab-modal-user" onclick="mudarAbaModalUsuario('tabUsuarioPerigo', this)" style="background:none; border:none; padding: 8px 12px; font-weight: 600; cursor: pointer; color: #ef4444; border-bottom: 3px solid transparent; white-space: nowrap;">️ Perigo</button>
                    @endif
                </div>

                <!-- ABA: DADOS PESSOAIS -->
                <div id="tabUsuarioDados" class="conteudo-tab-modal-user" style="display: block;">
                    @if(auth()->user()->is_superuser)
                        <form method="post" action="{{ route('master.user.update') }}">
                            @csrf
                            <input type="hidden" name="user_id" id="edit_full_user_id">
                            <div class="form-grid-perfil" style="background: #f8fafc; padding: 15px; border: 1px solid var(--cor-borda); border-radius: 8px;">
                                <div class="input-group">
                                    <label>Nome Completo</label>
                                    <input type="text" name="complete_name" id="input_user_nome" required>
                                </div>
                                <div class="input-group">
                                    <label>CPF (Apenas números)</label>
                                    <input type="text" name="cpf" id="input_user_cpf" required>
                                </div>
                                <div class="input-group">
                                    <label>Email</label>
                                    <input type="email" name="email" id="input_user_email" required>
                                </div>
                                <div class="input-group">
                                    <label>Telefone</label>
                                    <input type="text" name="phone" id="input_user_telefone">
                                </div>
                                <div class="input-group">
                                    <label>Matrícula</label>
                                    <input type="text" name="enrollment" id="input_user_matricula">
                                </div>
                                <div class="input-group">
                                    <label>Vínculo</label>
                                    <select name="contract_type" id="input_user_vinculo">
                                        <option value="efetivo">Efetivo</option>
                                        <option value="comissionado">Comissionado</option>
                                        <option value="contratado">Contratado</option>
                                        <option value="estagiario">Estagiário</option>
                                        <option value="aposentado">Aposentado/Pensionista</option>
                                        <option value="nao_servidor">Não Servidor</option>
                                    </select>
                                </div>
                                <button type="submit" class="btn-primario col-full" style="margin-top: 10px;">Salvar Dados Pessoais (SuperUser)</button>
                            </div>
                        </form>
                    @else
                        <div class="card-info" style="background: #f8fafc; padding: 18px; border: 1px solid var(--cor-borda); border-radius: 8px;">
                            <p style="margin: 0 0 8px 0; font-size: 0.95rem;"><strong>Servidor:</strong> <span id="adm_user_nome" style="text-transform: uppercase; font-weight: 600;"></span></p>
                            <p style="margin: 0 0 8px 0; font-size: 0.95rem;"><strong>CPF Corporativo:</strong> <span id="adm_user_cpf" style="font-family: monospace; font-weight: bold; color: var(--cor-principal); font-size: 1.05rem;"></span></p>
                            <p style="margin: 0 0 8px 0; font-size: 0.95rem;"><strong>Telefone:</strong> <span id="adm_user_telefone"></span></p>
                            <p style="margin: 0 0 8px 0; font-size: 0.95rem;"><strong>Email:</strong> <span id="adm_user_email"></span></p>
                            <p style="margin: 0 0 8px 0; font-size: 0.95rem;"><strong>Matrícula:</strong> <span id="adm_user_matricula"></span></p>
                            <p style="margin: 0 0 8px 0; font-size: 0.95rem;"><strong>Secretaria de Lotação:</strong> <span id="adm_user_secretaria"></span></p>
                            <p style="margin: 0; font-size: 0.95rem;"><strong>Vínculo Atual:</strong> <span id="adm_user_vinculo" class="badge-vinculo" style="margin-top:0;"></span></p>
                        </div>
                    @endif
                </div>

                <!-- ABA: RESTRIÇÕES E ACESSO -->
                <div id="tabUsuarioRestricoes" class="conteudo-tab-modal-user" style="display: none;">
                    <form method="post" action="{{ route('carteirinha.restricoes') }}" style="margin-bottom: 20px; padding-bottom: 20px; border-bottom: 1px solid var(--cor-borda);">
                        @csrf
                        <input type="hidden" name="acao" value="alterar_restricoes_usuario">
                        <input type="hidden" name="user_id" id="restricoes_user_id">

                        <div class="toggle-container" style="margin-bottom: 15px; display: flex; align-items: center; justify-content: space-between;">
                            <div style="flex: 1; padding-right: 15px;">
                                <span style="font-weight: 600; display: block; font-size: 0.95rem;">Autorizar Emissão de Vias</span>
                                <span style="font-size: 0.8rem; color: #64748b;">Se desmarcado, o servidor não conseguirá emitir novas vias no painel dele.</span>
                            </div>
                            <label class="switch">
                                <input type="checkbox" name="pode_emitir" id="edit_pode_emitir">
                                <span class="slider"></span>
                            </label>
                        </div>

                        <div class="toggle-container" id="container_bloquear_carteirinha" style="margin-bottom: 25px; display: flex; align-items: center; justify-content: space-between; border-left: 4px solid #ef4444; padding-left: 10px;">
                            <div style="flex: 1; padding-right: 15px;">
                                <span style="font-weight: 600; display: block; font-size: 0.95rem; color: #b91c1c;">Suspender Carteirinha Atual</span>
                                <span style="font-size: 0.8rem; color: #64748b;">Aplica tarja de "BLOQUEADA" no perfil do usuário e invalida a leitura do QR Code no caixa.</span>
                                <span id="aviso_sem_carteirinha_bloqueio" style="display:none; font-size: 0.8rem; color: #ef4444; font-weight: bold; margin-top: 5px;">O servidor ainda não possui carteirinha.</span>
                            </div>
                            <label class="switch">
                                <input type="checkbox" name="carteirinha_bloqueada" id="edit_carteirinha_bloqueada">
                                <span class="slider"></span>
                            </label>
                        </div>

                        <button type="submit" class="btn-primario" style="width: 100%;">Salvar Configurações da Ficha</button>
                    </form>

                    <div style="margin-bottom: 20px; padding-bottom: 20px; border-bottom: 1px solid var(--cor-borda); text-align: center;">
                        <h4 style="margin: 0 0 10px 0; color: #334155;">Visualização da Carteirinha</h4>
                        <img id="preview_carteirinha_admin" src="" style="width: 100%; max-width: 300px; border-radius: 8px; margin: 10px auto; display: none; box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);">
                    </div>

                    <form action="{{ route('carteirinha.apagar') }}" method="post" id="form_apagar_carteirinha" onsubmit="confirmarExclusao(event, this)">
                        @csrf
                        <input type="hidden" name="acao" value="apagar_carteirinha">
                        <input type="hidden" name="user_id" id="apagar_arquivos_user_id">
                        
                        <button type="submit" id="btn_apagar_carteirinha" style="width: 100%; background: none; border: 2px dashed #ef4444; color: #ef4444; padding: 12px; border-radius: 8px; font-weight: 600; cursor: pointer; font-size: 0.85rem; transition: 0.2s;" onmouseover="this.style.background='#fef2f2'" onmouseout="this.style.background='none'">
                            Excluir Arquivos Físicos da Carteirinha (Limpar PDF/PNG)
                        </button>
                        <p id="aviso_sem_carteirinha_apagar" style="display:none; text-align:center; font-size: 0.85rem; color: #ef4444; margin-top: 10px; font-weight: bold;">O servidor ainda não possui carteirinha.</p>
                    </form>
                </div>

                <!-- ABA: PERIGO -->
                @if(auth()->user()->is_superuser)
                <div id="tabUsuarioPerigo" class="conteudo-tab-modal-user" style="display: none;">
                    <form action="{{ route('master.user.delete') }}" method="post" id="form_apagar_usuario_super" onsubmit="return confirm('ATENÇÃO SUPERUSER: Você está prestes a ocultar (SoftDelete) este usuário do sistema. Ele perderá todo o acesso e sumirá das listagens. Deseja prosseguir?');">
                        @csrf
                        <input type="hidden" name="user_id" id="delete_super_user_id">
                        <p style="font-size: 0.9rem; color: #64748b; margin-bottom: 15px;">Ao clicar no botão abaixo, o usuário será desativado e não poderá mais acessar o sistema. Esta ação não apaga os registros do banco permanentemente, mas o esconde da aplicação.</p>
                        <button type="submit" style="width: 100%; background: #ef4444; border: none; color: #fff; padding: 12px; border-radius: 8px; font-weight: bold; cursor: pointer; font-size: 0.9rem; transition: 0.2s;" onmouseover="this.style.background='#dc2626'" onmouseout="this.style.background='#ef4444'">
                            ️ Apagar / Ocultar Usuário Definitivamente
                        </button>
                    </form>
                </div>
                @endif
            </div>
        </div>
    @endif

    <!-- ================= MODAIS DO LOJISTA E ADMIN ================= -->
    @if($is_owner || $is_admin)
        <div class="modal-overlay" id="modalGerenciarEmpresa">
            <div class="modal-content" style="max-width: 700px; max-height: 90vh; overflow-y: auto; overscroll-behavior: contain; -webkit-overflow-scrolling: touch;">
                <button class="btn-fechar-modal" onclick="fecharModal('modalGerenciarEmpresa')">×</button>
                
                <div class="modal-header" style="margin-bottom: 25px;">
                    <h3 style="margin: 0 0 5px 0; font-size: 1.5rem; color: var(--cor-principal);">
                        Gerenciar Empresa
                    </h3>
                    <p style="margin: 0; font-size: 0.9rem; color: #6b7280;">
                        Atualize a identidade visual e os dados vitais do negócio na plataforma.
                    </p>
                </div>

                <!-- MENU DE ABAS -->
                <div style="display: flex; gap: 10px; border-bottom: 2px solid #e2e8f0; margin-bottom: 20px; overflow-x: auto; padding-bottom: 5px;">
                    <button type="button" class="btn-tab-modal ativo" onclick="mudarAbaModalEmpresa('tabVitrine', this)" style="background:none; border:none; padding: 8px 12px; font-weight: 600; cursor: pointer; color: var(--cor-principal); border-bottom: 3px solid var(--cor-principal); white-space: nowrap;"> Vitrine</button>
                    <button type="button" class="btn-tab-modal" onclick="mudarAbaModalEmpresa('tabMidia', this)" style="background:none; border:none; padding: 8px 12px; font-weight: 600; cursor: pointer; color: #64748b; border-bottom: 3px solid transparent; white-space: nowrap;">️ Imagens</button>
                    <button type="button" class="btn-tab-modal" onclick="mudarAbaModalEmpresa('tabCaixas', this)" style="background:none; border:none; padding: 8px 12px; font-weight: 600; cursor: pointer; color: #64748b; border-bottom: 3px solid transparent; white-space: nowrap;"> Caixas</button>
                    @if($is_admin)
                    <button type="button" class="btn-tab-modal" onclick="mudarAbaModalEmpresa('tabAdmin', this)" style="background:none; border:none; padding: 8px 12px; font-weight: 600; cursor: pointer; color: #64748b; border-bottom: 3px solid transparent; white-space: nowrap;">️ Admin</button>
                    @endif
                    @if(auth()->user()->is_superuser)
                    <button type="button" class="btn-tab-modal" onclick="mudarAbaModalEmpresa('tabPerigo', this)" style="background:none; border:none; padding: 8px 12px; font-weight: 600; cursor: pointer; color: #ef4444; border-bottom: 3px solid transparent; white-space: nowrap;">️ Perigo</button>
                    @endif
                </div>

                <!-- FORMULÁRIO PRINCIPAL DE ATUALIZAÇÃO -->
                <form method="post" enctype="multipart/form-data" action="{{ route('empresa.atualizar') }}" id="formGerenciarEmpresaCentral">
                    @csrf
                    <input type="hidden" name="acao" value="atualizar_empresa">
                    <input type="hidden" name="empresa_id" id="gerenciar_empresa_id">
                    <input type="file" name="logo" id="gerenciar_logo_input" accept="image/*" style="display: none;">
                    <input type="file" name="banner" id="gerenciar_banner_input" accept="image/*" style="display: none;">

                    <!-- ABA: VITRINE -->
                    <div id="tabVitrine" class="conteudo-tab-modal" style="display: block;">
                        <div class="form-grid-perfil">
                            <div class="input-group col-full">
                                <label>Nome Fantasia (Aparece na Vitrine)</label>
                                <input type="text" name="nome_fantasia" id="gerenciar_nome_fantasia" required>
                            </div>

                            <div class="input-group col-full">
                                <label>Descrição do Negócio</label>
                                <textarea name="descricao_empresa" id="gerenciar_descricao" rows="2" maxlength="400"
                                    style="width: 100%; padding: 12px; border: 1px solid var(--cor-borda); border-radius: 8px; font-family: 'Inter', sans-serif; resize: vertical;" placeholder="Breve descrição sobre o negócio    "></textarea>
                            </div>

                            <div class="input-group col-full">
                                <label>Regras do Desconto</label>
                                <textarea name="produtos_com_desconto" id="gerenciar_produtos" rows="2" maxlength="400"
                                    style="width: 100%; padding: 12px; border: 1px solid var(--cor-borda); border-radius: 8px; font-family: 'Inter', sans-serif; resize: vertical;" placeholder="5% para compras de até R$ 100,00&#10;10% para compras acima de R$100,00"></textarea>
                            </div>

                            <div class="input-group">
                                <label>Desconto Máximo (%)</label>
                                <input type="number" name="percentual_desconto_maximo" id="gerenciar_desconto" min="0" max="100" placeholder="O maior valor de desconto ofertado">
                            </div>

                            <div class="input-group col-full">
                                <label>WhatsApp de Atendimento</label>
                                <input type="text" name="whatsapp" id="gerenciar_whatsapp" placeholder="(00) 0-0000.0000">
                            </div>

                            <div class="input-group">
                                <label>Instagram</label>
                                <input type="text" name="instagram" id="gerenciar_instagram" placeholder="@sualoja">
                            </div>

                            <div class="input-group">
                                <label>Site</label>
                                <input type="url" name="site" id="gerenciar_site" placeholder="https://www.sualoja.com.br">
                            </div>

                            <div class="input-group col-full">
                                <label>Localização / Endereço</label>
                                <input type="text" name="localizacao" id="gerenciar_localizacao" placeholder="Ex: Rua Fictícia, 123 - Bairro Centro">
                            </div>
                        </div>
                    </div>

                    <!-- ABA: MÍDIA -->
                    <div id="tabMidia" class="conteudo-tab-modal" style="display: none;">
                        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; padding-bottom: 20px;">
                            <div>
                                <label style="font-size: 0.85rem; font-weight: 600; color: #4b5563; display:block; margin-bottom:5px;">Logo da Empresa (1:1 Quadrado)</label>
                                <div style="width: 100px; height: 100px; border-radius: 12px; border: 1px solid var(--cor-borda); overflow: hidden; background: #f9fafb; margin-bottom: 10px;">
                                    <img id="previewLogoGerenciar" src="" style="width: 100%; height: 100%; object-fit: cover; display: none;">
                                    <div id="semLogoGerenciar" style="display: flex; width: 100%; height: 100%; align-items: center; justify-content: center; font-size: 0.75rem; color: #9ca3af; font-weight: 600;">Sem Logo</div>
                                </div>
                                <button type="button" class="btn-outline" style="border: 1px solid #cbd5e1; color: #333; padding: 6px 12px; font-size: 0.8rem;" onclick="document.getElementById('gerenciar_logo_input').click();">️ Escolher Logo</button>
                                
                                <div class="crop-container" id="cropContainerLogoGerenciar" style="display: none; margin-top: 15px; width: 250px;">
                                    <img id="cropImgLogoGerenciar" style="max-width: 100%; display: block;">
                                    <button type="button" class="btn-confirmar-corte" id="btnCropLogoGerenciar">️ Salvar Recorte</button>
                                </div>
                            </div>

                            <div>
                                <label style="font-size: 0.85rem; font-weight: 600; color: #4b5563; display:block; margin-bottom:5px;">Capa / Banner (3:1 Paisagem)</label>
                                <div style="width: 100%; height: 100px; border-radius: 12px; border: 1px solid var(--cor-borda); overflow: hidden; background: #f9fafb; margin-bottom: 10px;">
                                    <img id="previewBannerGerenciar" src="" style="width: 100%; height: 100%; object-fit: cover; display: none;">
                                    <div id="semBannerGerenciar" style="display: flex; width: 100%; height: 100%; align-items: center; justify-content: center; font-size: 0.75rem; color: #9ca3af; font-weight: 600;">Sem Capa</div>
                                </div>
                                <button type="button" class="btn-outline" style="border: 1px solid #cbd5e1; color: #333; padding: 6px 12px; font-size: 0.8rem;" onclick="document.getElementById('gerenciar_banner_input').click();">️ Escolher Capa</button>
                                
                                <div class="crop-container" id="cropContainerBannerGerenciar" style="display: none; margin-top: 15px; width: 250px;">
                                    <img id="cropImgBannerGerenciar" style="max-width: 100%; display: block;">
                                    <button type="button" class="btn-confirmar-corte" id="btnCropBannerGerenciar">️ Salvar Recorte</button>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- ABA: ADMIN -->
                    @if($is_admin)
                    <div id="tabAdmin" class="conteudo-tab-modal" style="display: none;">
                        <div class="toggle-container" style="margin-bottom: 15px;">
                            <label class="switch">
                                <input type="checkbox" name="ativa" id="gerenciar_ativa" onchange="atualizarTextoStatus(this)">
                                <span class="slider"></span>
                            </label>
                            <div id="texto_status_empresa" style="font-size: 0.9rem;">Status da Empresa</div>
                        </div>

                        <div class="form-grid-perfil">
                            <div class="input-group col-full">
                                <label>Razão Social Oficial (Apenas edição Admin)</label>
                                <input type="text" name="razao_social" id="gerenciar_razao_social" required>
                            </div>

                            <div class="input-group">
                                @if(auth()->user()->is_superuser)
                                    <label>CNPJ</label>
                                    <input type="text" name="cnpj" id="gerenciar_cnpj">
                                @else
                                    <label>CNPJ (Bloqueado)</label>
                                    <input type="text" id="gerenciar_cnpj" disabled>
                                @endif
                            </div>

                            <div class="input-group">
                                @if(auth()->user()->is_superuser)
                                    <label>CPF Novo Proprietário (Opcional)</label>
                                    <input type="text" name="novo_dono_cpf" id="gerenciar_dono_cpf" placeholder="Deixe em branco para manter">
                                    <small style="color: #64748b; font-size: 0.75rem;">Dono Atual: <span id="gerenciar_dono_nome"></span></small>
                                @else
                                    <label>Proprietário (Bloqueado)</label>
                                    <input type="text" id="gerenciar_dono" disabled>
                                @endif
                            </div>

                            <div class="input-group col-full">
                                <label>Segmento Principal</label>
                                <select name="segmento" id="gerenciar_segmento" required>
                                    <option value="gastronomia">Gastronomia</option>
                                    <option value="saude">Saúde</option>
                                    <option value="educacao">Educação</option>
                                    <option value="esporte">Esporte e Lazer</option>
                                    <option value="automotivo">Automotivo</option>
                                    <option value="servicos">Serviços Gerais</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    @endif
                    
                    <button type="submit" id="btnSalvarEmpresaPrincipal" class="btn-primario" style="width: 100%; margin-top: 25px;">Salvar Configurações da Empresa</button>
                </form>

                <!-- ABA: CAIXAS (Formulário Paralelo Embutido) -->
                <div id="tabCaixas" class="conteudo-tab-modal" style="display: none; padding-top: 10px;">
                    <div style="background: #f8fafc; padding: 15px; border-radius: 8px; border: 1px solid var(--cor-borda); margin-bottom: 20px;">
                        <h4 style="margin: 0 0 10px 0; color: #334155;">Adicionar Operador de Caixa</h4>
                        <form method="post" action="{{ route('empresa.vincular_caixa') }}">
                            @csrf
                            <input type="hidden" name="acao" value="vincular_caixa">
                            <input type="hidden" name="empresa_id" id="aba_caixa_empresa_id">
                            
                            <div class="input-group" style="margin-bottom: 0;">
                                <label style="font-size: 0.8rem;">CPF do Funcionário</label>
                                <div style="display: flex; gap: 10px;">
                                    <input type="text" name="cpf_funcionario" placeholder="000.000.000-00" required maxlength="14" oninput="mascaraCPF(this)">
                                    <button type="submit" class="btn-primario" style="width: auto; padding: 10px 20px; margin-top: 0; border-radius: 6px;">+ Adicionar</button>
                                </div>
                            </div>
                        </form>
                    </div>

                    <h4 style="font-size: 0.9rem; color: #64748b; text-transform: uppercase; margin-bottom: 10px;">Equipe Atual</h4>
                    <div id="listaDeCaixasAba" style="max-height: 250px; overflow-y: auto;">
                        <p style="font-size: 0.9rem; color: #475569;">Carregando funcionários...</p>
                    </div>
                </div>

                <!-- ABA: PERIGO -->
                @if(auth()->user()->is_superuser)
                <div id="tabPerigo" class="conteudo-tab-modal" style="display: none; padding-top: 10px;">
                    <div style="background: #fef2f2; padding: 15px; border-radius: 8px; border: 1px solid #fca5a5;">
                        <h4 style="margin: 0 0 10px 0; color: #b91c1c;">Zona de Risco</h4>
                        <p style="font-size: 0.85rem; color: #991b1b; margin-bottom: 15px;">A ação abaixo inativará permanentemente o estabelecimento. Ele sumirá de todas as buscas.</p>
                        <form action="{{ route('master.empresa.delete') }}" method="post" id="form_apagar_empresa_super" onsubmit="return confirm('ATENÇÃO SUPERUSER: Você está prestes a ocultar (SoftDelete) esta empresa. Deseja prosseguir?');">
                            @csrf
                            <input type="hidden" name="empresa_id" id="delete_super_empresa_id">
                            <button type="submit" style="width: 100%; background: #ef4444; border: none; color: #fff; padding: 12px; border-radius: 8px; font-weight: bold; cursor: pointer; font-size: 0.9rem; transition: 0.2s;" onmouseover="this.style.background='#dc2626'" onmouseout="this.style.background='#ef4444'">
                                ️ Apagar / Ocultar Empresa Definitivamente
                            </button>
                        </form>
                    </div>
                </div>
                @endif
                
            </div>
        </div>
    @endif

    <script>
            // Função para gerenciar a navegação de abas no Modal de Usuário
            function mudarAbaModalUsuario(idAba, btn) {
                document.querySelectorAll('.conteudo-tab-modal-user').forEach(el => el.style.display = 'none');
                document.querySelectorAll('.btn-tab-modal-user').forEach(el => {
                    el.classList.remove('ativo');
                    el.style.color = '#64748b';
                    el.style.borderBottom = '3px solid transparent';
                });
                document.getElementById(idAba).style.display = 'block';
                btn.classList.add('ativo');
                btn.style.color = 'var(--cor-principal)';
                if (idAba === 'tabUsuarioPerigo') {
                    btn.style.color = '#ef4444';
                    btn.style.borderBottom = '3px solid #ef4444';
                } else {
                    btn.style.borderBottom = '3px solid var(--cor-principal)';
                }
            }

            // Função para gerenciar a navegação de abas no Modal de Empresa
            function mudarAbaModalEmpresa(idAba, btn) {
                // Esconder todos os conteudos
                document.querySelectorAll('.conteudo-tab-modal').forEach(el => el.style.display = 'none');
                // Remover classes ativo
                document.querySelectorAll('.btn-tab-modal').forEach(el => {
                    el.classList.remove('ativo');
                    el.style.color = '#64748b';
                    el.style.borderBottom = '3px solid transparent';
                });
                
                // Mostrar a tab correta
                document.getElementById(idAba).style.display = 'block';
                // Ativar botao clicado
                btn.classList.add('ativo');
                btn.style.color = 'var(--cor-principal)';
                if (idAba === 'tabPerigo') {
                    btn.style.color = '#ef4444';
                    btn.style.borderBottom = '3px solid #ef4444';
                } else {
                    btn.style.borderBottom = '3px solid var(--cor-principal)';
                }

                // O botão de "Salvar" principal só deve aparecer se não for as abas isoladas (Caixas, Perigo)
                const formCentral = document.getElementById('btnSalvarEmpresaPrincipal');
                if(formCentral) {
                    if (idAba === 'tabCaixas' || idAba === 'tabPerigo') {
                        formCentral.style.display = 'none';
                    } else {
                        formCentral.style.display = 'block';
                    }
                }
            }

            // Garante que, se o formulário for inválido e o erro estiver numa aba oculta, ele abra a aba
            document.addEventListener('DOMContentLoaded', function() {
                const btnSalvar = document.getElementById('btnSalvarEmpresaPrincipal');
                if (btnSalvar) {
                    btnSalvar.addEventListener('click', function(e) {
                        const form = document.getElementById('formGerenciarEmpresaCentral');
                        if (!form.checkValidity()) {
                            const firstInvalid = form.querySelector(':invalid');
                            if (firstInvalid) {
                                const tab = firstInvalid.closest('.conteudo-tab-modal');
                                if (tab && tab.style.display === 'none') {
                                    const btn = document.querySelector(`button[onclick="mudarAbaModalEmpresa('${tab.id}', this)"]`);
                                    if (btn) btn.click();
                                }
                            }
                        }
                    });
                }
            });
        </script>

</body>

</html>