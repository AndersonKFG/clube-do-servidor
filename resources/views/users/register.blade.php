<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registro - Clube do Servidor</title>
    <link rel="icon" type="image/x-icon" href="{{ asset('img/favicon.ico') }}">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Space+Grotesk:wght@500;700&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.5.13/cropper.min.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/register.css') }}">
</head>
<body>
    <div class="container">
        <div class="form-header">
            <h2>Cadastro de Usuário</h2>
            <p>Preencha os dados abaixo para criar sua conta.</p>
        </div>
        
        <form method="post" action="{{ route('register') }}" enctype="multipart/form-data" id="registroForm">
            @csrf
            
            <div class="form-grid">
                
                <div class="input-group col-full">
                    <label for="complete_name">Nome Completo *</label>
                    <input type="text" id="complete_name" name="complete_name" value="{{ old('complete_name') }}" required>
                    @error('complete_name')
                        <span style="color: #ef4444; font-size: 0.8rem; margin-top: 4px; display: block;">{{ $message }}</span>
                    @enderror
                </div>

                <div class="input-group">
                    <label for="cpf">CPF *</label>
                    <input type="text" id="cpf" name="cpf" value="{{ old('cpf') }}" required maxlength="14" oninput="mascaraCPF(this)">
                    @error('cpf')
                        <span style="color: #ef4444; font-size: 0.8rem; margin-top: 4px; display: block;">{{ $message }}</span>
                    @enderror
                </div>

                <div class="input-group">
                    <label for="phone">Telefone</label>
                    <input type="text" id="phone" name="phone" value="{{ old('phone') }}" maxlength="15" oninput="mascaraTelefone(this)">
                    @error('phone')
                        <span style="color: #ef4444; font-size: 0.8rem; margin-top: 4px; display: block;">{{ $message }}</span>
                    @enderror
                </div>

                <div class="input-group">
                    <label for="email">E-mail *</label>
                    <input type="email" id="email" name="email" value="{{ old('email') }}" required>
                    @error('email')
                        <span style="color: #ef4444; font-size: 0.8rem; margin-top: 4px; display: block;">{{ $message }}</span>
                    @enderror
                </div>

                <div class="input-group">
                    <label for="password">Senha *</label>
                    <input type="password" id="password" name="password" required>
                    @error('password')
                        <span style="color: #ef4444; font-size: 0.8rem; margin-top: 4px; display: block;">{{ $message }}</span>
                    @enderror
                </div>

                <!-- CAMPO DE FOTO COM CROPPER -->
                <div class="input-group col-full file-upload-wrapper">
                    <span style="display: block; font-weight: 600; color: var(--cor-principal); margin-bottom: 5px;">📸 Selfie para a Carteirinha</span>
                    <span style="font-size: 0.85rem; color: #64748b;">Formato 3x4 (Rosto bem visível)</span>
                    
                    <!-- Input de arquivo invisível nativo do HTML para o JS manipular -->
                    <input type="file" name="selfie" accept="image/*" style="display: none;">
                    
                    @error('selfie')
                        <span style="color: #ef4444; font-size: 0.8rem; margin-top: 4px; margin-bottom: 8px; display: block;">{{ $message }}</span>
                    @enderror
                    
                    <div style="margin-top: 10px;">
                        <button type="button" class="btn-escolher-foto" onclick="document.querySelector('input[type=file]').click();">
                            Selecionar Imagem
                        </button>
                    </div>

                    <div class="crop-container" id="cropContainer">
                        <img id="imagePreview" class="img-preview" src="">
                        <button type="button" class="btn-confirmar-corte" id="btnConfirmarCorte">Confirmar Corte (3x4)</button>
                    </div>

                    <div class="badge-sucesso" id="badgeSucesso">
                        ✓ Imagem cortada e pronta para envio!
                    </div>
                </div>

                <div class="col-full" style="margin-top: 10px; margin-bottom: 10px; display: flex; align-items: flex-start; gap: 8px;">
                    <input type="checkbox" id="termos" name="termos" required style="margin-top: 3px; cursor: pointer; width: 18px; height: 18px;">
                    <label for="termos" style="font-size: 0.85rem; color: #475569; font-weight: normal; cursor: pointer;">
                        Eu li e concordo com o <a href="{{ asset('docs/termo_aceite.pdf') }}" target="_blank" style="color: var(--cor-principal); text-decoration: underline; font-weight: bold;">Termo de Aceite de Informações</a> (LGPD).
                    </label>
                </div>

                <div class="col-full">
                    <button type="submit">Finalizar Registro</button>
                    
                    <div class="links-rodape">
                        <p style="margin: 0; color: #6b7280; font-size: 0.95rem;">
                            Já possui uma conta? <a href="{{ route('login') }}">Faça login aqui</a>
                        </p>
                        <a href="{{ route('home') }}" style="color: #9ca3af; font-size: 0.9rem; font-weight: 500;">← Voltar para a página inicial</a>
                    </div>
                </div>

            </div>
        </form>
    </div>

    <!-- JS DO CROPPER.JS -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.5.13/cropper.min.js"></script>

    <script>
        function mascaraCPF(i){
            let v = i.value.replace(/\D/g,"");
            v = v.replace(/(\d{3})(\d)/,"$1.$2");
            v = v.replace(/(\d{3})(\d)/,"$1.$2");
            v = v.replace(/(\d{3})(\d{1,2})$/,"$1-$2");
            i.value = v;
        }

        function mascaraTelefone(i){
            let v = i.value.replace(/\D/g,"");
            v = v.replace(/^(\d{2})(\d)/g,"($1) $2");
            v = v.replace(/(\d)(\d{4})$/,"$1-$2");
            i.value = v;
        }

        document.addEventListener('DOMContentLoaded', function() {
            // LÓGICA DO CROPPER (Corte 3x4)
            const fileInput = document.querySelector('input[type="file"]');
            const imagePreview = document.getElementById('imagePreview');
            const cropContainer = document.getElementById('cropContainer');
            const btnConfirmarCorte = document.getElementById('btnConfirmarCorte');
            const badgeSucesso = document.getElementById('badgeSucesso');
            let cropper;

            if (fileInput) {
                fileInput.addEventListener('change', function(e) {
                    const files = e.target.files;
                    if (files && files.length > 0) {
                        const file = files[0];
                        const reader = new FileReader();

                        reader.onload = function(event) {
                            cropContainer.style.display = 'block';
                            badgeSucesso.style.display = 'none';
                            imagePreview.src = event.target.result;

                            if (cropper) { cropper.destroy(); }

                            cropper = new Cropper(imagePreview, {
                                aspectRatio: 3 / 4,
                                viewMode: 1,
                                autoCropArea: 1,
                                background: false,
                            });
                        };
                        reader.readAsDataURL(file);
                    }
                });

                btnConfirmarCorte.addEventListener('click', function() {
                    if (!cropper) return;

                    cropper.getCroppedCanvas({
                        width: 600,
                        height: 800
                    }).toBlob(function(blob) {
                        const croppedFile = new File([blob], "selfie_cortada.jpg", { type: "image/jpeg", lastModified: new Date().getTime() });
                        const dataTransfer = new DataTransfer();
                        dataTransfer.items.add(croppedFile);
                        fileInput.files = dataTransfer.files;

                        cropContainer.style.display = 'none';
                        cropper.destroy();
                        cropper = null;

                        badgeSucesso.style.display = 'inline-block';
                    }, 'image/jpeg', 0.9);
                });
            }

            // Lógica do Loading (Aguarde...)
            const form = document.getElementById('registroForm');
            const overlay = document.getElementById('loadingOverlay');
            const submitBtn = form.querySelector('button[type="submit"]');

            form.addEventListener('submit', function(e) {
                if (cropper) {
                    e.preventDefault();
                    alert('Por favor, clique em "Confirmar Corte (3x4)" antes de finalizar o registro.');
                    return;
                }
                submitBtn.disabled = true;
                overlay.style.display = 'flex';
            });
        });
    </script>

    <!-- Overlay de Carregamento -->
    <div id="loadingOverlay" style="display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(15, 23, 42, 0.9); z-index: 9999; flex-direction: column; align-items: center; justify-content: center; color: white;">
        <div class="spinner" style="border: 4px solid rgba(255,255,255,0.1); border-radius: 50%; border-top: 4px solid #3b82f6; width: 60px; height: 60px; animation: spin 1s linear infinite; margin-bottom: 24px;"></div>
        <h2 style="font-family: 'Space Grotesk', sans-serif; font-size: 1.5rem; margin: 0 0 10px 0;">Aguarde...</h2>
        <p style="font-family: 'Inter', sans-serif; color: #cbd5e1; text-align: center; max-width: 80%; margin: 0;">Estamos procurando você na folha de servidores oficiais</p>
        <style>@keyframes spin { 0% { transform: rotate(0deg); } 100% { transform: rotate(360deg); } }</style>
    </div>
</body>
</html>