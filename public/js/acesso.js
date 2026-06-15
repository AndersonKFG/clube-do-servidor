window.validarCPF = function(cpf) {
    cpf = cpf.replace(/\D/g, '');
    if(cpf.length !== 11 || /^(\d)\1{10}$/.test(cpf)) return false;
    let soma = 0, resto;
    for(let i=1; i<=9; i++) soma += parseInt(cpf.substring(i-1, i)) * (11 - i);
    resto = (soma * 10) % 11;
    if((resto == 10) || (resto == 11)) resto = 0;
    if(resto != parseInt(cpf.substring(9, 10))) return false;
    soma = 0;
    for(let i=1; i<=10; i++) soma += parseInt(cpf.substring(i-1, i)) * (12 - i);
    resto = (soma * 10) % 11;
    if((resto == 10) || (resto == 11)) resto = 0;
    if(resto != parseInt(cpf.substring(10, 11))) return false;
    return true;
};

document.addEventListener('DOMContentLoaded', function() {
    let currentSlide = 0;
    let flowType = '';
    let photoAttempts = 0;
    
    const progressContainer = document.getElementById('progressContainer');
    const progressBar = document.getElementById('progressBar');
    const loader = document.getElementById('globalLoader');
    const globalError = document.getElementById('globalError');
    const slides = document.querySelectorAll('.slide');
    
    let idleTimer;
    let timeoutDuration = 30000;
    const helpModal = document.getElementById('helpModal');
    const btnFecharModal = document.getElementById('btnFecharModal');
    
    ['input', 'click', 'keydown', 'scroll'].forEach(evt => {
        window.addEventListener(evt, resetIdleTimer);
    });

    function resetIdleTimer() {
        clearTimeout(idleTimer);
        if (currentSlide !== 0 && currentSlide !== 'login') {
            idleTimer = setTimeout(showHelpModal, timeoutDuration);
        }
    }

    function showHelpModal(msg = "Percebemos que você já está a um tempo nessa tela, está precisando de ajuda?") {
        document.getElementById('helpText').innerText = msg;
        helpModal.style.display = 'flex';
        setTimeout(() => helpModal.classList.add('show'), 10);
    }

    btnFecharModal.addEventListener('click', () => {
        helpModal.classList.remove('show');
        setTimeout(() => helpModal.style.display = 'none', 300);
        timeoutDuration = 60000;
        resetIdleTimer();
    });

    // ---- MODAL DE TERMOS ----
    const termosModal = document.getElementById('termosModal');
    const btnAceitarTermos = document.getElementById('btnAceitarTermos');
    const linkTermos = document.getElementById('linkTermos');
    const termosContent = document.getElementById('termosContent');

    linkTermos.addEventListener('click', async () => {
        termosModal.style.display = 'flex';
        setTimeout(() => termosModal.classList.add('show'), 10);
        
        try {
            const res = await fetch('/Termo_de_Aceite_de_Informacoes.md');
            if (res.ok) {
                const text = await res.text();
                // Usa o marked.js (importado na blade) para renderizar o MD
                termosContent.innerHTML = marked.parse(text);
            } else {
                termosContent.innerHTML = '<p>Erro ao carregar os termos.</p>';
            }
        } catch (e) {
            termosContent.innerHTML = '<p>Erro de conexão ao carregar os termos.</p>';
        }
    });

    btnAceitarTermos.addEventListener('click', () => {
        termosModal.classList.remove('show');
        setTimeout(() => termosModal.style.display = 'none', 300);
        document.getElementById('termos').checked = true;
        document.getElementById('termos_error').style.display = 'none';
    });

    function applyMask(el, regex, replaceStr) {
        if(!el) return;
        el.addEventListener('input', function(e) {
            let v = e.target.value.replace(/\D/g, "");
            if (el.id === 'cpf_busca') {
                if (v.length > 11) v = v.substring(0, 11);
                v = v.replace(/(\d{3})(\d)/, "$1.$2");
                v = v.replace(/(\d{3})(\d)/, "$1.$2");
                v = v.replace(/(\d{3})(\d{1,2})$/, "$1-$2");
            } else if (el.id === 'telefone') {
                v = v.replace(/^(\d{2})(\d)/g, "($1) $2");
                v = v.replace(/(\d)(\d{4})$/, "$1-$2");
            }
            e.target.value = v;
        });
    }
    applyMask(document.getElementById('cpf_busca'));
    applyMask(document.getElementById('telefone'));

    function showSlide(index, direction = 'forward') {
        document.querySelector('.slide.active')?.classList.remove('active', 'slide-out-left');
        const target = (index === 'login') ? document.getElementById('slide-login') : document.getElementById('slide-' + index);
        
        if (direction === 'forward') {
            document.querySelector('.slide.active')?.classList.add('slide-out-left');
        }
        
        target.classList.add('active');
        currentSlide = index;
        updateProgress();
        resetIdleTimer();
    }

    function updateProgress() {
        if (currentSlide === 0 || currentSlide === 'login') {
            progressContainer.style.display = 'none';
        } else {
            progressContainer.style.display = 'block';
            const pct = (currentSlide / 3) * 100;
            progressBar.style.width = pct + '%';
        }
    }

    document.querySelectorAll('.btn-voltar').forEach(btn => {
        btn.addEventListener('click', () => {
            if (currentSlide === 'login') showSlide(0, 'back');
            else showSlide(currentSlide - 1, 'back');
        });
    });

    function clearErrors() {
        document.querySelectorAll('.error-msg').forEach(el => el.style.display = 'none');
        globalError.style.display = 'none';
        document.querySelectorAll('input').forEach(el => el.style.borderColor = 'var(--cor-borda)');
    }

    function showError(inputId, msg) {
        const err = document.getElementById(inputId + '_error');
        if(err) {
            err.innerHTML = msg;
            err.style.display = 'block';
        }
        document.getElementById(inputId).style.borderColor = 'var(--cor-erro)';
    }

    document.getElementById('btnVerificarCpf').addEventListener('click', async () => {
        clearErrors();
        const cpfVal = document.getElementById('cpf_busca').value.replace(/\D/g, "");
        if (!window.validarCPF(cpfVal)) {
            showError('cpf_busca', 'CPF inválido. Verifique os números digitados.');
            return;
        }

        loader.style.display = 'flex';
        try {
            const fd = new FormData();
            fd.append('cpf', cpfVal);
            fd.append('_token', window.csrfToken);

            const res = await fetch(window.routes.verificarCpf, {
                method: 'POST',
                body: fd,
                headers: { 'Accept': 'application/json' }
            });
            
            const data = await res.json();
            loader.style.display = 'none';

            if (data.status === 'registered') {
                flowType = 'login';
                document.getElementById('cpf_login').value = cpfVal;
                showSlide('login');
            } else if (data.status === 'old') {
                flowType = 'old';
                document.getElementById('cpf_registro').value = cpfVal;
                document.getElementById('cpf_display').value = document.getElementById('cpf_busca').value;
                document.getElementById('nome').value = data.nome.toUpperCase();
                document.getElementById('welcomeMsg').innerHTML = `Olá, <b>${data.nome}</b>, que bom ter você aqui de novo! Para acessar sua nova carteirinha, confirme suas informações e crie uma senha.<br> Não esqueça a foto bem bonita!`;
                document.getElementById('welcomeMsg').style.display = 'block';
                document.getElementById('dicaNome').style.display = 'block';
                showSlide(1);
            } else {
                flowType = 'new';
                document.getElementById('cpf_registro').value = cpfVal;
                document.getElementById('cpf_display').value = document.getElementById('cpf_busca').value;
                document.getElementById('nome').value = '';
                document.getElementById('welcomeMsg').innerHTML = `Que bom ter você aqui conosco, o processo é bem rápido! Vamos pedir só algumas informações e uma foto bem bonita sua.`;
                document.getElementById('welcomeMsg').style.display = 'block';
                document.getElementById('dicaNome').style.display = 'none';
                showSlide(1);
            }
        } catch (e) {
            loader.style.display = 'none';
            globalError.innerText = 'Erro ao verificar CPF. Tente novamente.';
            globalError.style.display = 'block';
        }
    });

    document.getElementById('btnFazerLogin').addEventListener('click', async () => {
        clearErrors();
        const cpfLoginVal = document.getElementById('cpf_login').value.replace(/\D/g, "");
        if (!window.validarCPF(cpfLoginVal)) {
            globalError.innerText = 'CPF inválido.';
            globalError.style.display = 'block';
            return;
        }

        const pass = document.getElementById('password_login').value;
        if(!pass) return alert("Digite a senha");
        
        loader.style.display = 'flex';
        const fd = new FormData();
        fd.append('username', document.getElementById('cpf_login').value);
        fd.append('password', pass);
        fd.append('_token', window.csrfToken);

        try {
            const res = await fetch(window.routes.login, {
                method: 'POST',
                body: fd,
                headers: { 'Accept': 'application/json' }
            });
            const data = await res.json();
            if(data.success) {
                window.location.href = data.redirect;
            } else {
                loader.style.display = 'none';
                globalError.innerText = data.message || 'CPF ou senha inválidos.';
                globalError.style.display = 'block';
            }
        } catch (e) {
            loader.style.display = 'none';
            globalError.innerText = 'Erro ao fazer login.';
            globalError.style.display = 'block';
        }
    });

    document.getElementById('btnNext1').addEventListener('click', () => {
        clearErrors();
        const nome = document.getElementById('nome').value.trim();
        if(nome.length < 3) {
            showError('nome', 'Preencha o nome corretamente.');
            return;
        }
        showSlide(2);
    });

    // ---- VALIDAÇÃO ASSÍNCRONA DE E-MAIL ----
    let emailEmUso = false;
    const emailInput = document.getElementById('email');
    
    emailInput.addEventListener('blur', async () => {
        const email = emailInput.value.trim();
        if(!email.includes('@')) return;

        const fd = new FormData();
        fd.append('email', email);
        fd.append('_token', window.csrfToken);

        try {
            const res = await fetch(window.routes.verificarEmail, {
                method: 'POST',
                body: fd,
                headers: { 'Accept': 'application/json' }
            });
            const data = await res.json();
            if(data.em_uso) {
                emailEmUso = true;
                showError('email', 'Ops! Esse email já está sendo usado por outra pessoa');
            } else {
                emailEmUso = false;
                document.getElementById('email_error').style.display = 'none';
                emailInput.style.borderColor = 'var(--cor-borda)';
            }
        } catch(e) {
            console.error('Erro ao verificar email', e);
        }
    });

    document.getElementById('btnNext2').addEventListener('click', () => {
        clearErrors();
        let valid = true;
        
        const email = document.getElementById('email').value.trim();
        if(!email.includes('@')) { showError('email', 'E-mail inválido.'); valid = false; }
        if(emailEmUso) { showError('email', 'Ops! Esse email já está sendo usado por outra pessoa'); valid = false; }
        
        const senha = document.getElementById('senha_nova').value;
        if(senha.length < 6) { showError('senha_nova', 'Mínimo 6 caracteres.'); valid = false; }
        
        const termos = document.getElementById('termos').checked;
        if(!termos) { document.getElementById('termos_error').style.display = 'block'; valid = false; }

        if(valid) showSlide(3);
    });

    // ---- CÂMERA E CROPPER ----
    let cropper = null;
    let croppedBlob = null;
    const fileAnexo = document.getElementById('fileAnexo');
    const cropContainer = document.getElementById('cropContainer');
    const imagePreview = document.getElementById('imagePreview');
    const photoOptions = document.getElementById('photoOptions');
    
    const cameraModal = document.getElementById('cameraModal');
    const cameraVideo = document.getElementById('cameraVideo');
    const cameraCanvas = document.getElementById('cameraCanvas');
    let stream = null;

    document.getElementById('btnAnexarFoto').addEventListener('click', () => fileAnexo.click());

    document.getElementById('btnTirarFoto').addEventListener('click', async () => {
        cameraModal.style.display = 'flex';
        setTimeout(() => cameraModal.classList.add('show'), 10);
        try {
            stream = await navigator.mediaDevices.getUserMedia({ video: { facingMode: "user" }, audio: false });
            cameraVideo.srcObject = stream;
        } catch(err) {
            alert("Não foi possível acessar a câmera. Por favor, permita o acesso ou anexe uma foto.");
            cameraModal.classList.remove('show');
            setTimeout(() => cameraModal.style.display = 'none', 300);
        }
    });

    document.getElementById('btnFecharCamera').addEventListener('click', () => {
        if(stream) {
            stream.getTracks().forEach(track => track.stop());
        }
        cameraModal.classList.remove('show');
        setTimeout(() => cameraModal.style.display = 'none', 300);
    });

    document.getElementById('btnCapturarFoto').addEventListener('click', () => {
        cameraCanvas.width = cameraVideo.videoWidth;
        cameraCanvas.height = cameraVideo.videoHeight;
        cameraCanvas.getContext('2d').drawImage(cameraVideo, 0, 0);
        const dataUrl = cameraCanvas.toDataURL('image/jpeg');
        
        if(stream) {
            stream.getTracks().forEach(track => track.stop());
        }
        cameraModal.classList.remove('show');
        setTimeout(() => cameraModal.style.display = 'none', 300);
        
        carregarImagemCropper(dataUrl);
    });

    function handleFileSelect(e) {
        photoAttempts++;
        if(photoAttempts >= 3) {
            showHelpModal("Notamos que você tentou adicionar a foto algumas vezes. Quer ajuda da nossa equipe?");
        }

        const file = e.target.files[0];
        if(!file) return;

        const reader = new FileReader();
        reader.onload = (event) => {
            carregarImagemCropper(event.target.result);
        };
        reader.readAsDataURL(file);
    }

    function carregarImagemCropper(src) {
        photoOptions.style.display = 'none';
        cropContainer.style.display = 'block';
        document.getElementById('badgeSucesso').style.display = 'none';
        imagePreview.src = src;

        if (cropper) cropper.destroy();
        cropper = new Cropper(imagePreview, {
            aspectRatio: 3 / 4,
            viewMode: 1,
            autoCropArea: 1,
            background: false,
        });
    }

    fileAnexo.addEventListener('change', handleFileSelect);

    document.getElementById('btnConfirmarCorte').addEventListener('click', () => {
        if (!cropper) return;
        cropper.getCroppedCanvas({ width: 600, height: 800 }).toBlob((blob) => {
            croppedBlob = blob;
            cropContainer.style.display = 'none';
            document.getElementById('badgeSucesso').style.display = 'block';
            photoOptions.style.display = 'grid';
            cropper.destroy();
            cropper = null;
        }, 'image/jpeg', 0.9);
    });

    document.getElementById('btnFinalizarCadastro').addEventListener('click', async () => {
        clearErrors();
        if(!croppedBlob) {
            document.getElementById('foto_error').style.display = 'block';
            return;
        }

        loader.style.display = 'flex';
        
        const fd = new FormData();
        fd.append('_token', window.csrfToken);
        fd.append('cpf', document.getElementById('cpf_registro').value);
        fd.append('complete_name', document.getElementById('nome').value);
        fd.append('email', document.getElementById('email').value);
        fd.append('phone', document.getElementById('telefone').value);
        fd.append('password', document.getElementById('senha_nova').value);
        fd.append('selfie', new File([croppedBlob], "selfie.jpg", { type: "image/jpeg" }));

        try {
            const res = await fetch(window.routes.registrar, {
                method: 'POST',
                body: fd,
                headers: { 'Accept': 'application/json' }
            });
            const data = await res.json();
            
            if(data.success) {
                window.location.href = data.redirect;
            } else {
                loader.style.display = 'none';
                if (data.errors) {
                    const msgs = Object.values(data.errors).flat().join('<br>');
                    globalError.innerHTML = msgs;
                } else {
                    globalError.innerText = data.message || 'Erro ao registrar.';
                }
                globalError.style.display = 'block';
            }
        } catch (e) {
            loader.style.display = 'none';
            globalError.innerText = 'Erro ao enviar dados. Verifique a conexão.';
            globalError.style.display = 'block';
        }
    });
});
