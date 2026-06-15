<!-- Gestão de Empresas -->
<div id="aba-admin-empresas" class="secao-conteudo">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
        <h3 style="margin: 0;">Todas as Empresas</h3>
        <!-- Alteramos o botão para chamar o Modal -->
        <button class="btn-primario" onclick="abrirModal('modalNovaEmpresa')">+ Pré-Cadastrar Empresa</button>
    </div>

    <!-- Barra de Pesquisa de Empresas (Busca no Servidor) -->
    <form class="search-container" method="GET" action="{{ route('dashboard') }}#admin-empresas" style="margin-bottom: 20px; display: flex; align-items: center;">
        <svg class="search-icon" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor"
            stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <circle cx="11" cy="11" r="8"></circle>
            <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
        </svg>
        <input type="text" name="busca_empresa" class="search-bar" placeholder="Pesquisar empresa por nome, razão social ou CNPJ..." value="{{ request('busca_empresa') }}">
        <button type="submit" style="margin-left: 10px; padding: 10px 24px; border-radius: 8px; background: #3b82f6; color: white; border: none; font-weight: 600; cursor: pointer; transition: all 0.2s; display: flex; align-items: center; gap: 8px; box-shadow: 0 4px 6px -1px rgba(59, 130, 246, 0.3);" onmouseover="this.style.background='#2563eb'; this.style.transform='translateY(-1px)'" onmouseout="this.style.background='#3b82f6'; this.style.transform='none'">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"></circle><line x1="21" y1="21" x2="16.65" y2="16.65"></line></svg>
            Pesquisar
        </button>
        @if(request('busca_empresa'))
            <a href="{{ route('dashboard') }}#admin-empresas" style="margin-left: 10px; padding: 10px 24px; border-radius: 8px; background: #f1f5f9; color: #64748b; border: 1px solid #cbd5e1; text-decoration: none; font-weight: 600; cursor: pointer; transition: all 0.2s; display: flex; align-items: center; gap: 8px;" onmouseover="this.style.background='#e2e8f0'; this.style.color='#0f172a'" onmouseout="this.style.background='#f1f5f9'; this.style.color='#64748b'">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>
                Limpar
            </a>
        @endif
    </form>

    <div class="grid-cards">
        @forelse($empresas_paginadas as $empresa)
        <div class="card-empresa-admin">
            <div>
                <h4>{{ $empresa->nome_empresa }}</h4>
                <p style="margin: 0 0 5px 0; font-size: 0.85rem; color: #6b7280;">CNPJ: {{ substr($empresa->cnpj, 0, 2) }}.{{ substr($empresa->cnpj, 2, 3) }}.{{ substr($empresa->cnpj, 5, 3) }}/{{ substr($empresa->cnpj, 8, 4) }}-{{ substr($empresa->cnpj, 12, 2) }}</p>
                <p style="margin: 0 0 15px 0; font-size: 0.85rem; color: #6b7280;">Proprietário:
                    {{ $empresa->proprietario->complete_name }}</p>
                <span class="status @if($empresa->ativa) ativa @else inativa @endif">
                    @if($empresa->ativa) Visível na Rede @else Oculta @endif
                </span>
            </div>
            <!-- Passa as informações pro Javascript via atributos data-* -->
            <button class="btn-ver-mais" onclick="abrirModalGerenciarEmpresa(this)" data-id="{{ $empresa->id }}"
                data-nome="{{ $empresa->nome_empresa }}" data-cnpj="{{ $empresa->cnpj }}"
                data-dono="{{ $empresa->proprietario->complete_name }}" data-cat="{{ $empresa->categoria }}"
                data-ativa="{{ $empresa->ativa }}" data-razao="{{ $empresa->razao_social }}"
                data-desc="{{ $empresa->descricao_empresa ?? '' }}"
                data-prods="{{ $empresa->produtos_com_desconto ?? '' }}"
                data-desc-max="{{ $empresa->percentual_desconto_maximo ?? '' }}"

                data-logo="@if($empresa->logo){{ route('media.public', ['path' => $empresa->logo]) }}@endif"
                data-banner="@if($empresa->banner){{ route('media.public', ['path' => $empresa->banner]) }}@endif"
                data-whatsapp="{{ $empresa->whatsapp ?? '' }}"
                data-instagram="{{ $empresa->instagram ?? '' }}"
                data-site="{{ $empresa->site ?? '' }}"
                data-localizacao="{{ $empresa->localizacao ?? '' }}">
                Gerenciar Detalhes
            </button>
        </div>
        @empty
        <p>Nenhuma empresa cadastrada no sistema.</p>
        @endforelse
    </div>
    <div style="margin-top: 20px;">
        {{ $empresas_paginadas->fragment('admin-empresas')->links() }}
    </div>
</div>