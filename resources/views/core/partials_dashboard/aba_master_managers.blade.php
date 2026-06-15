<div id="aba-master-managers" class="secao-conteudo">
    <div class="card-info">
        <h3>Gestão de Managers</h3>
        <p>Promova ou rebaixe usuários para o cargo de Manager. Managers possuem acesso total às abas de "Gestão de Empresas", "Gestão de Usuários" e "Relatórios".</p>
        
        <form method="POST" action="{{ route('master.manager.add') }}" class="form-container" style="margin-top: 20px; display: flex; gap: 10px; align-items: flex-end;">
            @csrf
            <div style="flex: 1;">
                <label>Adicionar Manager (CPF):</label>
                <input type="text" name="cpf" placeholder="Ex: 000.000.000-00" required oninput="mascaraCPF(this)">
            </div>
            <button type="submit" class="btn-salvar" style="margin: 0; white-space: nowrap;">Conceder Privilégios</button>
        </form>
    </div>

    <div class="card-info">
        <h3>Managers Atuais</h3>
        <div style="overflow-x: auto;">
            <table class="tabela-custom" style="width: 100%; text-align: left; border-collapse: collapse;">
                <thead>
                    <tr style="border-bottom: 2px solid #e2e8f0;">
                        <th style="padding: 10px;">ID</th>
                        <th style="padding: 10px;">Nome</th>
                        <th style="padding: 10px;">CPF</th>
                        <th style="padding: 10px; text-align: center;">Ações</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($managers ?? [] as $manager)
                    <tr style="border-bottom: 1px solid #f1f5f9;">
                        <td style="padding: 10px;">{{ $manager->id }}</td>
                        <td style="padding: 10px;">{{ $manager->complete_name }}</td>
                        <td style="padding: 10px;">{{ $manager->cpf }}</td>
                        <td style="padding: 10px; text-align: center;">
                            @if(!$manager->is_superuser)
                                <form method="POST" action="{{ route('master.manager.remove') }}" onsubmit="return confirm('Tem certeza que deseja revogar os privilégios deste usuário?');">
                                    @csrf
                                    <input type="hidden" name="user_id" value="{{ $manager->id }}">
                                    <button type="submit" class="btn-danger" style="background: none; border: none; color: #ef4444; font-weight: bold; cursor: pointer; text-decoration: underline;">Revogar</button>
                                </form>
                            @else
                                <span style="color: #64748b; font-size: 0.9rem;">SuperUser Nativo</span>
                            @endif
                        </td>
                    </tr>
                    @endforeach
                    @if(isset($managers) && $managers->isEmpty())
                        <tr>
                            <td colspan="4" style="text-align: center; padding: 20px; color: #64748b;">Nenhum manager cadastrado.</td>
                        </tr>
                    @endif
                </tbody>
            </table>
        </div>
        <div style="margin-top: 20px;">
            {{ $managers->fragment('master-managers')->links() }}
        </div>
    </div>
</div>
