<div id="aba-master-logs" class="secao-conteudo">
    <div class="card-info">
        <h3>Rastreador de Ações (Logs de Auditoria)</h3>
        <p>Histórico imutável das últimas atividades e transações de negócio executadas no sistema.</p>
        
        <div style="margin-top: 20px;">
            <input type="text" id="filtroLogs" class="input-busca-tabela" placeholder="Pesquisar por CPF, nome, ação, data ou descrição..." onkeyup="filtrarLogs()">
        </div>

        <div style="overflow-x: auto;">
            <table id="tabelaLogs" class="tabela-custom" style="width: 100%; text-align: left; border-collapse: collapse; font-size: 0.9rem;">
                <thead>
                    <tr style="border-bottom: 2px solid #e2e8f0;">
                        <th style="padding: 10px;">Data / Hora</th>
                        <th style="padding: 10px;">Ação</th>
                        <th style="padding: 10px;">Usuário Autor</th>
                        <th style="padding: 10px;">Descrição Detalhada</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($logs_acoes ?? [] as $log)
                    <tr class="linha-log" style="border-bottom: 1px solid #f1f5f9; transition: background 0.2s;" onmouseover="this.style.background='#f8fafc'" onmouseout="this.style.background='transparent'">
                        <td style="padding: 10px; white-space: nowrap; color: #64748b;">{{ \Carbon\Carbon::parse($log->created_at)->format('d/m/Y H:i:s') }}</td>
                        <td style="padding: 10px;">
                            <span style="background: #e2e8f0; padding: 2px 6px; border-radius: 4px; font-weight: bold; color: #334155; font-size: 0.8rem;">{{ $log->acao }}</span>
                        </td>
                        <td style="padding: 10px;">
                            @if($log->user)
                                <div>{{ $log->user->complete_name }}</div>
                                <div style="font-size: 0.8rem; color: #94a3b8;">CPF: {{ $log->user->cpf }}</div>
                            @else
                                <span style="color: #94a3b8; font-style: italic;">Sistema / Anônimo</span>
                            @endif
                        </td>
                        <td style="padding: 10px; max-width: 300px;">
                            {{ $log->descricao }}
                        </td>
                    </tr>
                    @endforeach
                    @if(isset($logs_acoes) && $logs_acoes->isEmpty())
                        <tr>
                            <td colspan="4" style="text-align: center; padding: 20px; color: #64748b;">Nenhum log registrado ainda.</td>
                        </tr>
                    @endif
                </tbody>
            </table>
        </div>
        <div style="margin-top: 20px;">
            {{ $logs_acoes->fragment('master-logs')->links() }}
        </div>
    </div>
</div>

<script>
function filtrarLogs() {
    let input = document.getElementById('filtroLogs').value.toLowerCase();
    let rows = document.querySelectorAll('#tabelaLogs tbody tr.linha-log');

    rows.forEach(row => {
        let text = row.innerText.toLowerCase();
        if (text.includes(input)) {
            row.style.display = '';
        } else {
            row.style.display = 'none';
        }
    });
}
</script>
