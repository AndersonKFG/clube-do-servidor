<div id="aba-minhas-empresas" class="secao-conteudo">

    @if($empresas_dono->count() == 1)
    @php $loja = $empresas_dono->first(); @endphp
    <!-- MODO 1 EMPRESA: Exibe tudo expandido num Card Destaque -->
    <div class="card-info" style="border-left: 4px solid var(--cor-destaque);">
        <h3 style="margin-bottom: 20px;">{{ $loja->nome_empresa }}</h3>

        <!-- Grid de Dados -->
        <div class="loja-detalhes-grid">
            <div class="loja-logo-box">
                @if($loja->logo)
                <img src="{{ route('media.public', ['path' => $loja->logo]) }}" alt="Logo">
                @else
                <div class="loja-sem-logo">Sem Logo<br>Cadastrada</div>
                @endif
            </div>

            <div class="loja-info-box">
                <div class="info-row">
                    <div class="info-col">
                        <span class="info-label">CNPJ Oficial</span>
                        <span class="info-value">{{ $loja->cnpj }}</span>
                    </div>
                    <div class="info-col">
                        <span class="info-label">Status no Clube</span>
                        <span class="info-value">
                            <span class="status @if($loja->ativa) ativa @else inativa @endif">
                                @if($loja->ativa) Visível para Servidores @else Aguardando revisão @endif
                            </span>
                        </span>
                    </div>
                </div>
                <div class="info-row">
                    <div class="info-col">
                        <span class="info-label">Razão Social</span>
                        <span class="info-value">{{ $loja->razao_social }}</span>
                    </div>
                </div>
                <div class="info-row">
                    <div class="info-col full-width">
                        <span class="info-label">Descrição / Vitrine</span>
                        <span class="info-value">{!! $loja->descricao_empresa ?? "<span style='color:#9ca3af;'>Não informada</span>" !!}</span>
                    </div>
                </div>
                <div class="info-row">
                    <div class="info-col">
                        <span class="info-label">Regras do Desconto</span>
                        <span class="info-value">{!! $loja->produtos_com_desconto ?? "<span style='color:#9ca3af;'>Não informadas</span>" !!}</span>
                    </div>
                    <div class="info-col">
                        <span class="info-label">Desconto Máximo</span>
                        <span class="info-value">@if($loja->percentual_desconto_maximo){{ $loja->percentual_desconto_maximo }}%@else<span style='color:#9ca3af;'>Não informado</span>@endif</span>
                    </div>
                </div>
                <div class="info-row">
                    <div class="info-col">
                        <span class="info-label">WhatsApp</span>
                        <span class="info-value">{!! $loja->whatsapp ?? "<span style='color:#9ca3af;'>Não informado</span>" !!}</span>
                    </div>
                    <div class="info-col">
                        <span class="info-label">Instagram</span>
                        <span class="info-value">{!! $loja->instagram ?? "<span style='color:#9ca3af;'>Não informado</span>" !!}</span>
                    </div>
                </div>
                <div class="info-row">
                    <div class="info-col full-width">
                        <span class="info-label">Site Oficial</span>
                        <span class="info-value">
                            @if($loja->site)
                            <a href="{{ str_starts_with($loja->site, 'http') ? $loja->site : 'https://' . $loja->site }}" target="_blank">{{ $loja->site }}</a>
                            @else
                            <span style='color:#9ca3af;'>Não informado</span>
                            @endif
                        </span>
                    </div>
                </div>

                <div class="loja-actions">
                    <button class="btn-primario" onclick="abrirModalGerenciarEmpresa(this)" data-id="{{ $loja->id }}"
                        data-razao="{{ $loja->razao_social }}" data-desc="{{ $loja->descricao_empresa ?? '' }}"
                        data-prods="{{ $loja->produtos_com_desconto ?? '' }}"
                        data-desc-max="{{ $loja->percentual_desconto_maximo ?? '' }}"

                        data-logo="@if($loja->logo){{ route('media.public', ['path' => $loja->logo]) }}@endif"
                        data-banner="@if($loja->banner){{ route('media.public', ['path' => $loja->banner]) }}@endif"
                        data-whatsapp="{{ $loja->whatsapp ?? '' }}"
                        data-instagram="{{ $loja->instagram ?? '' }}"
                        data-site="{{ $loja->site ?? '' }}">
                        Editar Informações
                    </button>

                    <button class="btn-primario" style="background: #1e293b; margin-left: 10px;"
                        onclick="abrirModalCaixas(this)" data-id="{{ $loja->id }}" data-nome="{{ $loja->nome_empresa }}">
                        Gerenciar Caixas
                    </button>
                </div>
            </div>
        </div>
    </div>
    
    @elseif($empresas_dono->count() > 1)
    <!-- MODO MÚLTIPLAS EMPRESAS: Acordeão -->
    <div class="accordion-container">
        @foreach($empresas_dono as $loja)
        <div class="accordion-item">
            <!-- O Header clicável -->
            <div class="accordion-header" onclick="toggleAccordion(this)">
                <div class="accordion-title">
                    <h4>{{ $loja->nome_empresa }}</h4>
                    <div class="accordion-meta">
                        <span><strong>CNPJ:</strong> {{ $loja->cnpj }}</span>
                        <span class="status @if($loja->ativa) ativa @else inativa @endif">
                            @if($loja->ativa) Ativa @else Pendente @endif
                        </span>
                    </div>
                </div>
                <div class="accordion-icon">▼</div>
            </div>

            <!-- O Corpo (escondido por padrão) -->
            <div class="accordion-content">
                <div class="accordion-body">

                    <!-- Mesma Grid de Dados replicada aqui -->
                    <div class="loja-detalhes-grid">
                        <div class="loja-logo-box">
                            @if($loja->logo)
                            <img src="{{ route('media.public', ['path' => $loja->logo]) }}" alt="Logo">
                            @else
                            <div class="loja-sem-logo">Sem Logo<br>Cadastrada</div>
                            @endif
                        </div>

                        <div class="loja-info-box">
                            <div class="info-row">
                                <div class="info-col">
                                    <span class="info-label">Razão Social</span>
                                    <span class="info-value">{{ $loja->razao_social }}</span>
                                </div>
                            </div>
                            <div class="info-row">
                                <div class="info-col full-width">
                                    <span class="info-label">Descrição / Vitrine</span>
                                    <span class="info-value">{!! $loja->descricao_empresa ?? "<span
                                            style='color:#9ca3af;'>Não informada</span>" !!}</span>
                                </div>
                            </div>
                            <div class="info-row">
                                <div class="info-col">
                                    <span class="info-label">Regras do Desconto</span>
                                    <span class="info-value">{!! $loja->produtos_com_desconto ?? "<span
                                            style='color:#9ca3af;'>Não informadas</span>" !!}</span>
                                </div>
                                <div class="info-col">
                                    <span class="info-label">Desconto Máximo</span>
                                    <span class="info-value">@if($loja->percentual_desconto_maximo){{ $loja->percentual_desconto_maximo }}%@else<span style='color:#9ca3af;'>Não
                                            informado</span>@endif</span>
                                </div>
                            </div>
                            <div class="info-row">
                                <div class="info-col">
                                    <span class="info-label">WhatsApp</span>
                                    <span class="info-value">{!! $loja->whatsapp ?? "<span style='color:#9ca3af;'>Não informado</span>" !!}</span>
                                </div>
                                <div class="info-col">
                                    <span class="info-label">Instagram</span>
                                    <span class="info-value">{!! $loja->instagram ?? "<span style='color:#9ca3af;'>Não informado</span>" !!}</span>
                                </div>
                            </div>
                            <div class="info-row">
                                <div class="info-col full-width">
                                    <span class="info-label">Site Oficial</span>
                                    <span class="info-value">
                                        @if($loja->site)
                                        <a href="{{ str_starts_with($loja->site, 'http') ? $loja->site : 'https://' . $loja->site }}" target="_blank">{{ $loja->site }}</a>
                                        @else
                                        <span style='color:#9ca3af;'>Não informado</span>
                                        @endif
                                    </span>
                                </div>
                            </div>

                            <div class="loja-actions">
                                <button class="btn-primario" onclick="abrirModalGerenciarEmpresa(this)"
                                    data-id="{{ $loja->id }}" data-razao="{{ $loja->razao_social }}"
                                    data-desc="{{ $loja->descricao_empresa ?? '' }}"
                                    data-prods="{{ $loja->produtos_com_desconto ?? '' }}"
                                    data-desc-max="{{ $loja->percentual_desconto_maximo ?? '' }}"

                                    data-logo="@if($loja->logo){{ route('media.public', ['path' => $loja->logo]) }}@endif"
                                    data-banner="@if($loja->banner){{ route('media.public', ['path' => $loja->banner]) }}@endif"
                                    data-whatsapp="{{ $loja->whatsapp ?? '' }}"
                                    data-instagram="{{ $loja->instagram ?? '' }}"
                                    data-site="{{ $loja->site ?? '' }}">
                                    Editar Informações
                                </button>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>
        @endforeach
    </div>

    @else
    <!-- Fallback -->
    <div class="card-info">
        <h3>Minhas Empresas</h3>
        <p style="color: #6b7280;">Você não possui nenhuma empresa vinculada ao seu CPF no momento.</p>
    </div>
    @endif
</div>