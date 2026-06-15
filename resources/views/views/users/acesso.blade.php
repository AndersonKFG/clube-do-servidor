<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Acesso - Clube do Servidor</title>
    <link rel="icon" type="image/x-icon" href="{{ asset('img/favicon.ico') }}">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Space+Grotesk:wght@500;700&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.5.13/cropper.min.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/acesso.css') }}">
</head>
<body>

<div class="container">
    <div class="global-loader" id="globalLoader"><div class="spinner"></div></div>

    <div class="progress-container" id="progressContainer">
        <div class="progress-bar" id="progressBar"></div>
    </div>

    <div class="global-error" id="globalError"></div>

    <form id="acessoForm" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="slide-wrapper">
            
            <!-- SLIDE 0: CPF -->
            <div class="slide active" id="slide-0">
                <h2>Acesso</h2>
                <p style="color: #64748b; margin-bottom: 25px;">Informe seu CPF para entrar ou criar sua conta de forma rápida e fácil.</p>
                
                <div class="input-group">
                    <label for="cpf_busca">CPF</label>
                    <input type="text" id="cpf_busca" placeholder="000.000.000-00" inputmode="numeric" maxlength="14" required autofocus>
                    <div class="error-msg" id="cpf_error">CPF inválido.</div>
                </div>
                
                <button type="button" id="btnVerificarCpf">Acessar</button>
                <div style="text-align: center; margin-top: 15px;">
                    <a href="{{ route('home') }}" style="color: #9ca3af; font-size: 0.9rem; text-decoration: none;">← Voltar para o início</a>
                </div>
            </div>

            <!-- SLIDE LOGIN: Apenas para quem já tem cadastro concluído -->
            <div class="slide" id="slide-login">
                <h2>Bem-vindo de volta!</h2>
                <p style="color: #64748b; margin-bottom: 25px;">Insira sua senha para acessar a carteirinha.</p>
                
                <input type="hidden" name="cpf_login" id="cpf_login">
                
                <div class="input-group">
                    <label for="password_login">Senha</label>
                    <input type="password" id="password_login" name="password_login">
                </div>

                <a href="{{ route('password.request') }}" style="display: block; text-align: right; font-size: 0.85rem; color: var(--cor-principal); text-decoration: none; margin-bottom: 15px;">Esqueceu a senha?</a>

                <button type="button" id="btnFazerLogin">Entrar</button>
                <button type="button" class="btn-secondary btn-voltar">Voltar</button>
            </div>

            <!-- SLIDE 1: Dados Pessoais -->
            <div class="slide" id="slide-1">
                <h2>Dados Pessoais</h2>
                <div class="welcome-msg" id="welcomeMsg"></div>
                
                <input type="hidden" name="cpf_registro" id="cpf_registro">
                
                <div class="input-group">
                    <label>CPF</label>
                    <input type="text" id="cpf_display" disabled>
                </div>

                <div class="input-group">
                    <label for="nome">Nome Completo *</label>
                    <input type="text" id="nome" name="nome">
                    <p style="font-size: 0.8rem; color: #64748b; margin-top: 5px;" id="dicaNome">Você pode editar se quiser.</p>
                    <div class="error-msg" id="nome_error">Preencha seu nome completo.</div>
                </div>

                <button type="button" id="btnNext1">Próximo</button>
            </div>

            <!-- SLIDE 2: Contato e Segurança -->
            <div class="slide" id="slide-2">
                <h2>Contato e Segurança</h2>
                <p style="color: #64748b; margin-bottom: 25px;">Como podemos falar com você?</p>

                <div class="input-group">
                    <label for="telefone">Telefone (WhatsApp)</label>
                    <input type="text" id="telefone" name="telefone" maxlength="15" placeholder="(00) 00000-0000">
                </div>

                <div class="input-group">
                    <label for="email">E-mail *</label>
                    <input type="email" id="email" name="email" placeholder="seu@email.com">
                    <div class="error-msg" id="email_error">E-mail inválido.</div>
                </div>

                <div class="input-group">
                    <label for="senha_nova">Crie uma Senha *</label>
                    <input type="password" id="senha_nova" name="senha_nova" placeholder="Mínimo 6 caracteres">
                    <div class="error-msg" id="senha_error">A senha deve ter no mínimo 6 caracteres.</div>
                </div>

                <div class="input-group" style="display: flex; gap: 10px; align-items: flex-start;">
                    <input type="checkbox" id="termos" name="termos" style="width: 20px; height: 20px; margin-top: 2px;">
                    <label for="termos" style="font-weight: normal; line-height: 1.4;">Eu li e concordo com o <a href="javascript:void(0)" id="linkTermos" style="color: var(--cor-principal); font-weight: bold;">Termo de Aceite de Informações</a>.</label>
                </div>
                <div class="error-msg" id="termos_error" style="margin-top: -10px; margin-bottom: 10px;">Você precisa aceitar os termos.</div>

                <button type="button" id="btnNext2">Próximo</button>
                <button type="button" class="btn-secondary btn-voltar">Voltar</button>
            </div>

            <!-- SLIDE 3: Foto -->
            <div class="slide" id="slide-3">
                <h2>Foto da Carteirinha</h2>
                <p style="color: #64748b; margin-bottom: 15px;">Agora, vamos para sua foto, de qual forma você prefere?</p>

                <div class="photo-options" id="photoOptions">
                    <div class="photo-box" id="btnAnexarFoto">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"></path></svg>
                        <div style="font-weight: 500;">Anexar do dispositivo</div>
                    </div>
                    <div class="photo-box" id="btnTirarFoto">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                        <div style="font-weight: 500;">Tirar foto agora</div>
                    </div>
                </div>
                <p style="font-size: 0.8rem; color: #64748b; text-align: center; margin-top: 0;">Vamos pedir acesso a sua câmera apenas para tirar sua foto.</p>

                <!-- Inputs nativos escondidos -->
                <input type="file" id="fileAnexo" accept="image/*" style="display: none;">
                <input type="file" id="fileCamera" accept="image/*" capture="user" style="display: none;">

                <div id="cropContainer">
                    <img id="imagePreview" style="max-width: 100%;" src="">
                    <button type="button" id="btnConfirmarCorte" style="background: var(--cor-sucesso);">Confirmar Corte (3x4)</button>
                </div>

                <div class="badge-sucesso" id="badgeSucesso">
                     Foto pronta! Tudo certo para finalizar.
                </div>
                <div class="error-msg" id="foto_error">É necessário enviar uma foto.</div>

                <button type="button" id="btnFinalizarCadastro">Finalizar Cadastro</button>
                <button type="button" class="btn-secondary btn-voltar">Voltar</button>
            </div>
        </div>
    </form>
</div>

<!-- Modal de Ajuda -->
<div class="help-modal" id="helpModal">
    <div class="help-content">
        <h3 style="color: var(--cor-texto);">Precisa de ajuda?</h3>
        <p style="color: #64748b; margin-bottom: 20px;" id="helpText">Percebemos que você já está a um tempo nessa tela, está precisando de ajuda?</p>
        
        <a href="https://wa.me/5581999999999?text=Preciso%20de%20ajuda%20no%20cadastro" target="_blank" style="text-decoration: none;">
            <button class="btn-whatsapp">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="white" xmlns="http://www.w3.org/2000/svg"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.052 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413Z"/></svg>
            Falar com Suporte
        </button>
        </a>
        <button type="button" class="btn-secondary" id="btnFecharModal">Continuar Tentando</button>
    </div>
</div>

<!-- Modal de Termos -->
<div class="help-modal" id="termosModal">
    <div class="help-content" style="max-width: 600px; max-height: 80vh; overflow-y: auto; text-align: left;">
        <h3 style="color: var(--cor-texto); text-align: center; margin-bottom: 20px;">Termo de Aceite de Informações</h3>
        <div id="termosContent" style="color: #334155; font-size: 0.9rem; line-height: 1.6; margin-bottom: 20px;">
            Carregando...
        </div>
        <button type="button" style="background: var(--cor-principal);" id="btnAceitarTermos">OK, entendi</button>
    </div>
</div>

<!-- Container da Câmera (Fica escondido até clicar em Tirar Foto) -->
<div class="help-modal" id="cameraModal">
    <div class="help-content" style="max-width: 500px;">
        <h3 style="color: var(--cor-texto); margin-bottom: 10px;">Tirar Foto</h3>
        <p style="color: #64748b; font-size: 0.85rem; margin-bottom: 20px;">Posicione seu rosto no centro e clique em Capturar.</p>
        
        <div style="position: relative; width: 100%; max-width: 400px; margin: 0 auto; border-radius: 12px; overflow: hidden; background: #000;">
            <video id="cameraVideo" autoplay playsinline style="width: 100%; height: auto; display: block;"></video>
        </div>
        
        <canvas id="cameraCanvas" style="display: none;"></canvas>
        
        <div style="display: flex; gap: 10px; margin-top: 20px;">
            <button type="button" class="btn-secondary" id="btnFecharCamera" style="margin-top: 0;">Cancelar</button>
            <button type="button" id="btnCapturarFoto" style="margin-top: 0; background: var(--cor-principal);">Capturar</button>
        </div>
    </div>
</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.5.13/cropper.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/marked/marked.min.js"></script>

<!-- Export routes and CSRF to external JS -->
<script>
    window.routes = {
        verificarCpf: "{{ url('/usuarios/api/verificar-cpf') }}",
        login: "{{ url('/usuarios/acessar/login') }}",
        registrar: "{{ url('/usuarios/acessar/registrar') }}",
        verificarEmail: "{{ url('/usuarios/api/verificar-email') }}"
    };
    window.csrfToken = "{{ csrf_token() }}";
</script>
<script src="{{ asset('js/acesso.js') }}"></script>

</body>
</html>
