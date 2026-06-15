<!-- { # Aba referente ao meu perfil do dashboard } -->

<div class="header-top">
    <h1 id="titulo-pagina">Meu Perfil</h1>
</div>

<!-- ABA: MEU PERFIL -->
<div id="aba-perfil" class="secao-conteudo ativo">

    <div class="card-info layout-perfil">

        <!-- Coluna da Esquerda (Foto) -->
        <div class="coluna-foto">
            <div class="perfil-foto-wrapper">
                @if(Auth::user()->selfie)
                <img src="{{ route('foto.segura', ['arquivo' => basename(Auth::user()->selfie)]) }}" class="foto-atual" id="previewPerfilFinal">
                @else
                <div class="foto-atual no-photo" id="previewPerfilFinal">Sem Foto</div>
                @endif

                <!-- Botão que aciona o input file -->
                <button type="button" class="btn-alterar-foto"
                    onclick="document.getElementById('inputFotoPerfil').click();">
                    Alterar Foto
                </button>
            </div>

            <!-- Div onde o Cropper vai aparecer para cortar a nova foto -->
            <div id="cropperPerfilContainer">
                <img id="cropperPerfilImage" src="">
                <button type="button" class="btn-primario" id="btnConfirmarCortePerfil"
                    style="width: 100%; margin-top: 10px; background-color: #10b981;">Confirmar Corte
                    3x4</button>
            </div>
        </div>

        <!-- Coluna da Direita (Formulário) -->
        <div class="coluna-form">
            <form action="{{ route('perfil.atualizar') }}" method="post" enctype="multipart/form-data">
                @csrf
                <input type="hidden" name="acao" value="atualizar_perfil">

                <!-- Input File Real (Escondido) -->
                <input type="file" name="selfie" id="inputFotoPerfil" style="display: none;" accept="image/*">

                <div class="form-grid-perfil">
                    <!-- Campos Bloqueados -->
                    <div class="input-group">
                        <label>CPF (Acesso)</label>
                        <input type="text"
                            value="{{ substr(Auth::user()->cpf, 0, 3) }}.{{ substr(Auth::user()->cpf, 3, 3) }}.{{ substr(Auth::user()->cpf, 6, 3) }}-{{ substr(Auth::user()->cpf, 9, 2) }}"
                            disabled>
                    </div>
                    <div class="input-group">
                        <label>Vínculo Registrado</label>
                        @if(Auth::user()->contract_type == 'nao_servidor')
                            <div style="padding: 12px; background-color: #f3f4f6; border-radius: 8px; border: 1px solid #d1d5db; color: #4b5563; font-weight: 500;">
                                 Não Servidor
                            </div>
                        @else
                            <input type="text"
                                value="{{ ucfirst(Auth::user()->contract_type ?? 'Não Identificado') }}" disabled>
                            <span style="font-size: 0.8rem; color: #ef4444; margin-top: 4px; display: block;">* Para alterar
                                seu vínculo, entre em contato com a administração.</span>
                        @endif
                    </div>

                    <!-- Campos Editáveis -->
                    <div class="input-group col-full">
                        <label>Nome Completo</label>
                        <input type="text" name="complete_name" value="{{ Auth::user()->complete_name }}" required>
                    </div>

                    <div class="input-group">
                        <label>E-mail</label>
                        <input type="email" name="email" value="{{ Auth::user()->email ?? '' }}">
                    </div>

                    <div class="input-group">
                        <label>Telefone (WhatsApp)</label>
                        <input type="text" name="phone" id="telefone_perfil" value="{{ Auth::user()->phone ?? '' }}">
                    </div>

                    <div class="input-group">
                        <label>Matrícula</label>
                        <input type="number" name="enrollment" value="{{ Auth::user()->enrollment ?? '' }}" disabled>
                    </div>

                    <div class="input-group">
                        <label>Secretaria de Lotação</label>
                        <input type="text" value="{{ Auth::user()->agency ? ($secretarias[Auth::user()->agency] ?? Auth::user()->agency) : '-- Não vinculada --' }}" disabled>
                    </div>
                </div>

                <div style="margin-top: 30px; text-align: right;">
                    <button type="submit" class="btn-primario">Salvar Alterações</button>
                </div>
            </form>
        </div>

    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        var telefoneInput = document.getElementById('telefone_perfil');
        if (telefoneInput) {
            IMask(telefoneInput, {
                mask: '(00) 00000-0000'
            });
        }
    });
</script>