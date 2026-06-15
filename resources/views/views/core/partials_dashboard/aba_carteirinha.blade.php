<div id="aba-carteirinha" class="secao-conteudo">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
        <h3 style="margin: 0;">Sua Carteirinha Digital</h3>
    </div>

    @if(Auth::user()->carteirinha_preview)
        <div class="card-info" style="text-align: center; padding: 40px; background: #f9fafb; position: relative; overflow: hidden; border-radius: 12px;">

            @if(Auth::user()->carteirinha_bloqueada)
                <div style="position: absolute; top: 40px; left: -50px; background: #ef4444; color: white; padding: 10px 60px; font-weight: 800; font-size: 1.2rem; transform: rotate(-45deg); z-index: 10; box-shadow: 0 4px 15px rgba(0,0,0,0.3); letter-spacing: 2px;">
                    BLOQUEADA
                </div>
                
                <div style="filter: grayscale(100%) opacity(0.5); pointer-events: none;">
                    @include('components.carteirinha-visual')
                </div>

                <div style="margin-top: 25px; padding: 15px; background: #fef2f2; border: 1px solid #fca5a5; border-radius: 8px; color: #991b1b; text-align: center;">
                    <strong>Documento Suspenso</strong><br>
                    Sua carteirinha foi invalidada pela administração. Entre em contato com o Clube do Servidor de Caruaru.
                </div>
            @else
                @include('components.carteirinha-visual')

                <div style="margin-top: 25px; padding: 15px; background: #e0f2fe; border: 1px solid #bae6fd; border-radius: 8px; color: #0369a1; font-size: 0.85rem; text-align: left;">
                    <strong>Documento Oficial Ativo</strong><br>
                    <p style="color: darkgreen; margin: 5px 0 0 0;">Sua carteirinha está validada e pronta para uso nos parceiros.</p>
                </div>
            @endif
        </div>
    @else
        <div class="card-info" style="text-align: center; padding: 60px 20px;">
            <div style="font-size: 3rem; margin-bottom: 15px;"></div>
            <h3 style="margin-bottom: 10px;">Gere seu documento oficial</h3>
            <p style="color: #6b7280; max-width: 400px; margin: 0 auto 25px auto;">
                Sua carteirinha ainda não foi ativada. Certifique-se de que sua Foto 3x4 e seus dados no perfil estão corretos.
            </p>

            <form action="{{ route('carteirinha.gerar') }}" method="post" onsubmit="
                const btn = this.querySelector('button[type=submit]');
                btn.disabled = true;
                btn.innerHTML = 'Produzindo a carteirinha... ⏳';
                btn.style.opacity = '0.8';
                btn.style.cursor = 'wait';
                btn.style.pointerEvents = 'none';
            ">
                @csrf
                <input type="hidden" name="acao" value="gerar_carteirinha">

                @if(Auth::user()->selfie)
                    @if(Auth::user()->pode_emitir_carteirinha)
                        <button type="submit" class="btn-primario" style="font-size: 1.1rem; padding: 12px 24px; transition: all 0.3s ease;">Gerar Carteirinha Digital</button>
                    @else
                        <button type="button" class="btn-primario" style="background: #ef4444; cursor: not-allowed;" onclick="Swal.fire('Bloqueado', 'A emissão de novas vias para a sua conta foi suspensa temporariamente.', 'warning')">
                            Emissão Bloqueada pela Administração
                        </button>
                    @endif
                @else
                    <button type="button" class="btn-primario" style="background: #9ca3af; cursor: not-allowed;" onclick="Swal.fire('Foto Pendente', 'Por favor, adicione uma Foto 3x4 no seu perfil primeiro!', 'warning')">
                        Bloqueado: Requer Foto 3x4
                    </button>
                @endif
            </form>
        </div>
    @endif
</div>