<div id="aba-relatorios" class="secao-conteudo">

    <div
        style="display: flex; flex-wrap: wrap; gap: 15px; margin-bottom: 25px; border-bottom: 2px solid var(--cor-borda); padding-bottom: 15px;">
        <button class="btn-tab-relatorio ativo" onclick="mudarAbaRelatorio('empresa', this)"> Informações de
            Empresa</button>
        @if($is_admin)
        <button class="btn-tab-relatorio" onclick="mudarAbaRelatorio('usuario', this)"> Informações de
            Usuários</button>
        @endif
    </div>

    <div id="sub-relatorio-empresa" class="sub-secao-relatorio" style="display: block;">

        <div class="card-info"
            style="padding: 20px; display: flex; flex-wrap: wrap; gap: 15px; align-items: flex-end; margin-bottom: 20px; background: #fafafa;">
            <div style="flex: 1; min-width: 200px;">
                <label
                    style="font-size: 0.85rem; font-weight: 600; color: #4b5563; display:block; margin-bottom:5px;">Empresa:</label>
                <select id="filtroEmpresaRelatorio"
                    style="width: 100%; padding: 10px; border-radius: 8px; border: 1px solid var(--cor-borda);"
                    onchange="carregarDadosRelatorioEmpresa()">
                    @if($is_admin)
                    <option value="todas">Visão Global (Todas as Empresas)</option>
                    @foreach($todas_empresas as $emp)
                    <option value="{{ $emp->id }}">{{ $emp->nome_empresa }}</option>
                    @endforeach
                    @else
                    @if($empresas_dono->count() > 1)
                    <option value="todas">Todas as minhas lojas</option>
                    @endif
                    @foreach($empresas_dono as $emp)
                    <option value="{{ $emp->id }}">{{ $emp->nome_empresa }}</option>
                    @endforeach
                    @endif
                </select>
            </div>

            <div style="width: 150px;">
                <label
                    style="font-size: 0.85rem; font-weight: 600; color: #4b5563; display:block; margin-bottom:5px;">Data
                    Início:</label>
                <input type="date" id="filtroEmpresaDataInicio"
                    style="width: 100%; padding: 9px; border-radius: 8px; border: 1px solid var(--cor-borda);"
                    onchange="carregarDadosRelatorioEmpresa()">
            </div>

            <div style="width: 150px;">
                <label
                    style="font-size: 0.85rem; font-weight: 600; color: #4b5563; display:block; margin-bottom:5px;">Data
                    Fim:</label>
                <input type="date" id="filtroEmpresaDataFim"
                    style="width: 100%; padding: 9px; border-radius: 8px; border: 1px solid var(--cor-borda);"
                    onchange="carregarDadosRelatorioEmpresa()">
            </div>

            <div style="flex: 1; min-width: 180px;">
                <label
                    style="font-size: 0.85rem; font-weight: 600; color: #4b5563; display:block; margin-bottom:5px;">Operador
                    do Caixa:</label>
                <select id="filtroEmpresaCaixa"
                    style="width: 100%; padding: 10px; border-radius: 8px; border: 1px solid var(--cor-borda);"
                    onchange="carregarDadosRelatorioEmpresa()">
                    <option value="todos">Todos os Operadores</option>
                </select>
            </div>
        </div>

        <div class="grid-cards"
            style="grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); margin-bottom: 20px; gap: 15px;">
            <div class="card-info" style="text-align: center; padding: 20px;">
                <h4 style="color: #64748b; margin: 0 0 10px 0; font-size: 0.8rem; text-transform: uppercase;">Valor
                    Original</h4>
                <h3 id="kpi_vol_original" style="margin: 0; font-size: 2rem; color: #475569;">R$ 0,00</h3>
            </div>

            <div class="card-info" style="text-align: center; padding: 20px;">
                <h4 style="color: #64748b; margin: 0 0 10px 0; font-size: 0.8rem; text-transform: uppercase;">Descontos
                    Aplicados</h4>
                <h3 id="kpi_desc_concedidos" style="margin: 0; font-size: 2rem; color: #ef4444;">R$ 0,00</h3>
            </div>

            <div class="card-info" style="text-align: center; padding: 20px; border: 2px solid var(--cor-principal);">
                <h4 style="color: #64748b; margin: 0 0 10px 0; font-size: 0.8rem; text-transform: uppercase;">
                    Faturamento Real</h4>
                <h3 id="kpi_vol_vendido" style="margin: 0; font-size: 2rem; color: var(--cor-principal);">R$ 0,00</h3>
            </div>

            <div class="card-info" style="text-align: center; padding: 20px;">
                <h4 style="color: #64748b; margin: 0 0 10px 0; font-size: 0.8rem; text-transform: uppercase;">Ticket
                    Médio</h4>
                <h3 id="kpi_ticket_medio" style="margin: 0; font-size: 2rem; color: #f59e0b;">R$ 0,00</h3>
            </div>

            <div class="card-info" style="text-align: center; padding: 20px;">
                <h4 style="color: #64748b; margin: 0 0 10px 0; font-size: 0.8rem; text-transform: uppercase;">Aprovadas
                </h4>
                <h3 id="kpi_vendas_aprovadas" style="margin: 0; font-size: 2rem; color: #1e293b;">0</h3>
            </div>
        </div>

        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(400px, 1fr)); gap: 20px;">
            <div class="card-info">
                <h4>Faturamento e Descontos (Últimos 30 dias)</h4>
                <div style="position: relative; height: 300px; width: 100%;">
                    <canvas id="graficoFaturamento"></canvas>
                </div>
            </div>
            <div class="card-info">
                <h4>Ranking de Validação (Top Caixas)</h4>
                <div style="position: relative; height: 300px; width: 100%;">
                    <canvas id="graficoCaixas"></canvas>
                </div>
            </div>
            <div class="card-info">
                <h4>Top Empresas (Volume de Vendas)</h4>
                <div style="position: relative; height: 300px; width: 100%;">
                    <canvas id="graficoTopEmpresas"></canvas>
                </div>
            </div>
        </div>
    </div>

    @if($is_admin)
    <div id="sub-relatorio-usuario" class="sub-secao-relatorio" style="display: none;">

        <div class="card-info"
            style="padding: 20px; display: flex; flex-wrap: wrap; gap: 15px; align-items: flex-end; margin-bottom: 20px; background: #fafafa;">
            <div style="flex: 1; min-width: 180px;">
                <label
                    style="font-size: 0.85rem; font-weight: 600; color: #4b5563; display:block; margin-bottom:5px;">Secretaria:</label>
                <select id="filtroUserSecretaria"
                    style="width: 100%; padding: 10px; border-radius: 8px; border: 1px solid var(--cor-borda);"
                    onchange="carregarDadosRelatorioUsuario()">
                    <option value="todos">Todas as Secretarias</option>
                    @foreach($secretarias as $sigla)
                    <option value="{{ $sigla }}">{{ $sigla }}</option>
                    @endforeach
                </select>
            </div>

            <div style="flex: 1; min-width: 150px;">
                <label
                    style="font-size: 0.85rem; font-weight: 600; color: #4b5563; display:block; margin-bottom:5px;">Tipo
                    de Vínculo:</label>
                <select id="filtroUserVinculo"
                    style="width: 100%; padding: 10px; border-radius: 8px; border: 1px solid var(--cor-borda);"
                    onchange="carregarDadosRelatorioUsuario()">
                    <option value="todos">Todos os Vínculos</option>
                    <option value="efetivo">Efetivo</option>
                    <option value="comissionado">Comissionado</option>
                    <option value="terceirizado">Terceirizado</option>
                    <option value="contrato_temporario">Contratado Temporariamente</option>
                    <option value="estagiario">Estagiário</option>
                    <option value="pensionista">Pensionista</option>
                    <option value="aposentado">Aposentado</option>
                </select>
            </div>

            <div style="width: 130px;">
                <label
                    style="font-size: 0.85rem; font-weight: 600; color: #4b5563; display:block; margin-bottom:5px;">Início:</label>
                <input type="date" id="filtroUserDataInicio"
                    style="width: 100%; padding: 9px; border-radius: 8px; border: 1px solid var(--cor-borda);"
                    onchange="carregarDadosRelatorioUsuario()">
            </div>

            <div style="width: 130px;">
                <label
                    style="font-size: 0.85rem; font-weight: 600; color: #4b5563; display:block; margin-bottom:5px;">Fim:</label>
                <input type="date" id="filtroUserDataFim"
                    style="width: 100%; padding: 9px; border-radius: 8px; border: 1px solid var(--cor-borda);"
                    onchange="carregarDadosRelatorioUsuario()">
            </div>

            <div style="flex: 1.2; min-width: 200px;">
                <label
                    style="font-size: 0.85rem; font-weight: 600; color: #4b5563; display:block; margin-bottom:5px;">Pesquisar
                    Servidor:</label>
                <input type="text" id="filtroUserBusca" placeholder="Nome ou CPF do servidor..."
                    style="width: 100%; padding: 11px 15px; border-radius: 8px; border: 1px solid var(--cor-borda);"
                    oninput="carregarDadosRelatorioUsuario()">
            </div>
        </div>

        <div class="grid-cards" style="grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); margin-bottom: 20px; gap: 15px;">
            <div class="card-info" style="text-align: center; padding: 20px;">
                <h4 style="color: #64748b; margin: 0 0 10px 0; font-size: 0.8rem; text-transform: uppercase;">Servidores na Base</h4>
                <h3 id="kpi_total_servidores" style="margin: 0; font-size: 2rem; color: #1e293b;">0</h3>
            </div>

            <div class="card-info" style="text-align: center; padding: 20px;">
                <h4 style="color: #64748b; margin: 0 0 10px 0; font-size: 0.8rem; text-transform: uppercase;">Cartões Emitidos</h4>
                <h3 id="kpi_cartoes_emitidos" style="margin: 0; font-size: 2rem; color: var(--cor-principal);">0</h3>
            </div>

            <div class="card-info" style="text-align: center; padding: 20px; border: 2px solid #10b981;">
                <h4 style="color: #64748b; margin: 0 0 10px 0; font-size: 0.8rem; text-transform: uppercase;">Economia Gerada</h4>
                <h3 id="kpi_economia_gerada" style="margin: 0; font-size: 2rem; color: #10b981;">R$ 0,00</h3>
            </div>
        </div>

        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(400px, 1fr)); gap: 20px;">
            <div class="card-info">
                <h4>Top Secretarias</h4>
                <div style="position: relative; height: 300px; width: 100%;">
                    <canvas id="graficoSecretarias"></canvas>
                </div>
            </div>
            <div class="card-info">
                <h4>Perfil de Vínculo</h4>
                <div style="position: relative; height: 300px; width: 100%;">
                    <canvas id="graficoVinculos"></canvas>
                </div>
            </div>
        </div>

    </div>
    @endif

</div>