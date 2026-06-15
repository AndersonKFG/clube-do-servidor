<div id="aba-admin-usuarios" class="secao-conteudo">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
        <h3 style="margin: 0;">Base de Usuários Cadastrados</h3>
    </div>

    <!-- Barra de Pesquisa de Usuários (Busca no Servidor) -->
    <form class="search-container" method="GET" action="{{ route('dashboard') }}#admin-usuarios" style="margin-bottom: 20px; display: flex; align-items: center;">
        <svg class="search-icon" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor"
            stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <circle cx="11" cy="11" r="8"></circle>
            <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
        </svg>
        <input type="text" name="busca_usuario" class="search-bar" placeholder="Pesquisar usuário pelo nome, CPF, matrícula..." value="{{ request('busca_usuario') }}">
        <button type="submit" style="margin-left: 10px; padding: 10px 24px; border-radius: 8px; background: #3b82f6; color: white; border: none; font-weight: 600; cursor: pointer; transition: all 0.2s; display: flex; align-items: center; gap: 8px; box-shadow: 0 4px 6px -1px rgba(59, 130, 246, 0.3);" onmouseover="this.style.background='#2563eb'; this.style.transform='translateY(-1px)'" onmouseout="this.style.background='#3b82f6'; this.style.transform='none'">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"></circle><line x1="21" y1="21" x2="16.65" y2="16.65"></line></svg>
            Pesquisar
        </button>
        @if(request('busca_usuario'))
            <a href="{{ route('dashboard') }}#admin-usuarios" style="margin-left: 10px; padding: 10px 24px; border-radius: 8px; background: #f1f5f9; color: #64748b; border: 1px solid #cbd5e1; text-decoration: none; font-weight: 600; cursor: pointer; transition: all 0.2s; display: flex; align-items: center; gap: 8px;" onmouseover="this.style.background='#e2e8f0'; this.style.color='#0f172a'" onmouseout="this.style.background='#f1f5f9'; this.style.color='#64748b'">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>
                Limpar
            </a>
        @endif
    </form>

    <!-- Grid de Usuários -->
    <div class="grid-cards" id="gridUsuarios">
        @forelse($servidores_seguros as $s)
        <div class="card-user">
            @if($s->foto_url)
            <img src="{{ $s->foto_url }}" alt="Foto" class="avatar-3x4">
            @else
            <div class="avatar-3x4"
                style="display:flex; align-items:center; justify-content:center; flex-direction:column; color:#9ca3af; font-size: 0.8rem; font-weight: 600;">
                <span>Sem</span><span>Foto</span>
            </div>
            @endif

            <div class="user-info">
                <h4 class="nome-usuario" style="text-transform: uppercase;">{{ $s->nome }}</h4>
                <p>CPF: {{ $s->cpf_mascarado }}</p>
                <span class="badge-vinculo">{{ $s->vinculo_nome }}</span>

                <div style="margin-top: 12px; padding-top: 10px; border-top: 1px solid #f3f4f6;">
                    <button type="button" class="btn-ver-mais" style="font-size: 0.8rem; padding: 8px 14px;"
                        onclick="abrirModalUsuario(this)" data-id="{{ $s->id }}" data-nome="{{ $s->nome }}"
                        data-cpf="{{ $s->cpf_real }}" data-vinculo="{{ $s->vinculo_valor }}" data-vinculo-nome="{{ $s->vinculo_nome }}"
                        data-telefone="{{ $s->telefone }}" data-email="{{ $s->email }}" data-matricula="{{ $s->matricula }}"
                        data-secretaria="{{ $s->secretaria }}" data-tem-carteirinha="{{ $s->tem_carteirinha }}"
                        data-pode-emitir="{{ $s->pode_emitir }}" data-bloqueada="{{ $s->carteirinha_bloqueada }}"
                        data-carteirinha-url="{{ $s->carteirinha_preview ? route('foto.segura', ['arquivo' => basename($s->carteirinha_preview)]) : '' }}">
                        Ver e Editar Informações
                    </button>
                </div>
            </div>
        </div>
        @empty
        <p>Nenhum servidor cadastrado na plataforma.</p>
        @endforelse
    </div>
    <div style="margin-top: 20px;">
        {{ $servidores_seguros->fragment('admin-usuarios')->links() }}
    </div>
</div>