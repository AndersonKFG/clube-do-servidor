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

document.addEventListener('submit', function(e) {
    const cpfs = e.target.querySelectorAll('input[name="cpf_dono"], input[name="cpf"], input[name="novo_dono_cpf"], input[name="cpf_funcionario"]');
    
    for(let i = 0; i < cpfs.length; i++) {
        let val = cpfs[i].value.replace(/\D/g, '');
        if (cpfs[i].name === 'novo_dono_cpf' && val === '') continue;
        
        if (val.length > 0 && !window.validarCPF(val)) {
            e.preventDefault();
            cpfs[i].style.borderColor = '#ef4444';
            
            let errorMsg = cpfs[i].parentNode.querySelector('.cpf-error-msg');
            if(!errorMsg) {
                errorMsg = document.createElement('div');
                errorMsg.className = 'cpf-error-msg';
                errorMsg.style.color = '#ef4444';
                errorMsg.style.fontSize = '0.85rem';
                errorMsg.style.marginTop = '4px';
                errorMsg.style.fontWeight = '600';
                cpfs[i].parentNode.appendChild(errorMsg);
            }
            errorMsg.textContent = 'CPF Inválido. Verifique os números digitados.';
            return;
        } else {
            cpfs[i].style.borderColor = '';
            let errorMsg = cpfs[i].parentNode.querySelector('.cpf-error-msg');
            if(errorMsg) errorMsg.remove();
        }
    }
});

// Lógica para trocar as abas do painel
function mudarAba(abaId, elementoMenu) {
    document.querySelectorAll('.secao-conteudo').forEach(el => {
        el.classList.remove('ativo');
    });
    
    document.querySelectorAll('.menu-item').forEach(el => {
        el.classList.remove('ativo');
    });
    
    const aba = document.getElementById('aba-' + abaId);
    if(aba) {
        aba.classList.add('ativo');
        elementoMenu.classList.add('ativo');
        document.getElementById('titulo-pagina').innerText = elementoMenu.innerText.trim();
        
        // NOVIDADE: Atualiza a URL sem recarregar a página (ex: adiciona #admin-empresas)
        window.history.replaceState(null, null, '#' + abaId);
    }
}
// Abre a aba correta quando a página carrega (vindo de um F5 ou Redirecionamento do Django)
window.addEventListener('DOMContentLoaded', () => {
    const hash = window.location.hash.substring(1); // Pega a palavra depois do #
    if (hash) {
        // Procura o botão do menu que tem exatamente a função mudarAba com este hash
        const menuBtn = document.querySelector(`[onclick="mudarAba('${hash}', this)"]`);
        if (menuBtn) {
            // Executa o clique automaticamente
            mudarAba(hash, menuBtn);
        }
    }
});

// Filtro client-side removido (agora é server-side)

// ================= CROPPER.JS PARA EDIÇÃO DA FOTO DE PERFIL =================
document.addEventListener('DOMContentLoaded', function() {
    const inputFotoPerfil = document.getElementById('inputFotoPerfil');
    const cropperContainer = document.getElementById('cropperPerfilContainer');
    const cropperImage = document.getElementById('cropperPerfilImage');
    const btnConfirmarCorte = document.getElementById('btnConfirmarCortePerfil');
    const previewFinal = document.getElementById('previewPerfilFinal');
    let cropperInstance;

    if (inputFotoPerfil) {
        inputFotoPerfil.addEventListener('change', function(e) {
            const files = e.target.files;
            if (files && files.length > 0) {
                const file = files[0];
                const reader = new FileReader();

                reader.onload = function(event) {
                    // Mostra a área de corte
                    cropperContainer.style.display = 'block';
                    cropperImage.src = event.target.result;

                    // Destrói instância anterior se existir
                    if (cropperInstance) { cropperInstance.destroy(); }

                    // Inicia o Cropper forçando a proporção 3x4 (0.75)
                    cropperInstance = new Cropper(cropperImage, {
                        aspectRatio: 3 / 4,
                        viewMode: 1,
                        autoCropArea: 1,
                        background: false,
                    });
                };
                reader.readAsDataURL(file);
            }
        });

        // Quando clicar em Confirmar Corte
        btnConfirmarCorte.addEventListener('click', function() {
            if (!cropperInstance) return;

            cropperInstance.getCroppedCanvas({
                width: 600, // Tamanho ideal para renderizar na carteirinha futuramente
                height: 800
            }).toBlob(function(blob) {
                
                // Cria um arquivo JPG em memória
                const nomeArquivo = "selfie_" + new Date().getTime() + ".jpg";
                const croppedFile = new File([blob], nomeArquivo, { type: "image/jpeg", lastModified: new Date().getTime() });
                
                // Sobrescreve o input file nativo do HTML com o arquivo cortado
                const dataTransfer = new DataTransfer();
                dataTransfer.items.add(croppedFile);
                inputFotoPerfil.files = dataTransfer.files;

                // Atualiza o visual da foto grande na tela (cria URL temporária)
                const tempUrl = URL.createObjectURL(blob);
                if (previewFinal.tagName.toLowerCase() === 'img') {
                    previewFinal.src = tempUrl;
                } else {
                    // Se for a div 'Sem Foto', troca ela por uma tag img dinamicamente
                    const novaImg = document.createElement('img');
                    novaImg.src = tempUrl;
                    novaImg.className = 'foto-atual';
                    novaImg.id = 'previewPerfilFinal';
                    previewFinal.parentNode.replaceChild(novaImg, previewFinal);
                }

                // Esconde o modal do cropper
                cropperContainer.style.display = 'none';
                cropperInstance.destroy();
                cropperInstance = null;

            }, 'image/jpeg', 0.9);
        });
    }
});

// ================= CONTROLE DE MODAIS =================
function abrirModal(modalId) {
    const modal = document.getElementById(modalId);
    if(modal) modal.classList.add('ativo');
}

function fecharModal(modalId) {
    const modal = document.getElementById(modalId);
    if(modal) modal.classList.remove('ativo');
}


function atualizarTextoStatus(checkbox) {
    const label = document.getElementById('texto_status_empresa');
    if (checkbox.checked) {
        label.innerHTML = '<span style="color: #047857; font-weight: bold;">Empresa visível</span> no site público.';
    } else {
        label.innerHTML = '<span style="color: #922d0e; font-weight: bold;">Empresa oculta</span> no site público.';
    }
}

// ================= MÁSCARAS E BUSCA DINÂMICA (CNPJ E CPF) =================
document.addEventListener('DOMContentLoaded', function() {
    
    // Máscara de CNPJ
    const inputCnpj = document.getElementById('inputCnpjNovo');
    if (inputCnpj) {
        inputCnpj.addEventListener('input', function(e) {
            // Remove tudo que não for letra ou número e passa para maiúsculo
            let v = e.target.value.replace(/[^A-Za-z0-9]/g, "").toUpperCase(); 
            
            if (v.length > 14) v = v.substring(0, 14); // Limita a 14 caracteres alfanuméricos
            
            // Aplica a formatação XX.XXX.XXX/XXXX-XX (Funciona para letras e números)
            v = v.replace(/^([A-Z0-9]{2})([A-Z0-9])/, "$1.$2");
            v = v.replace(/^([A-Z0-9]{2})\.([A-Z0-9]{3})([A-Z0-9])/, "$1.$2.$3");
            v = v.replace(/\.([A-Z0-9]{3})([A-Z0-9])/, ".$1/$2");
            v = v.replace(/([A-Z0-9]{4})([A-Z0-9]{1,2})$/, "$1-$2");
            
            e.target.value = v;
        });
    }

    // Máscara de Whatsapp para Empresas (00) 0-0000.0000
    const inputWhatsapp = document.getElementById('gerenciar_whatsapp');
    if (inputWhatsapp) {
        inputWhatsapp.addEventListener('input', function(e) {
            let v = e.target.value.replace(/\D/g, "");
            if (v.length > 11) v = v.substring(0, 11);
            v = v.replace(/^(\d{2})(\d)/g, "($1) $2");
            v = v.replace(/(\(\d{2}\)\s\d)(\d{4})(\d)/, "$1-$2.$3");
            e.target.value = v;
        });
    }
    
});


// ================= MOTOR UNIFICADO DO MODAL DE EMPRESA =================
window.abrirModalGerenciarEmpresa = function(btn) {
    document.getElementById('gerenciar_empresa_id').value = btn.getAttribute('data-id');
    
    // Trata a Razão Social e Nome Fantasia (Se for texto padrão do sistema, limpa para o Lojista)
    let razao = btn.getAttribute('data-razao');
    let nomeFantasia = btn.getAttribute('data-nome');
    if (nomeFantasia === 'Pendente de preenchimento do lojista') nomeFantasia = '';
    
    // Dados da Vitrine (Ambos Lojista e Admin veem)
    if(document.getElementById('gerenciar_nome_fantasia')) {
        document.getElementById('gerenciar_nome_fantasia').value = nomeFantasia;
    }
    document.getElementById('gerenciar_descricao').value = btn.getAttribute('data-desc');
    document.getElementById('gerenciar_produtos').value = btn.getAttribute('data-prods');
    document.getElementById('gerenciar_desconto').value = btn.getAttribute('data-desc-max');
    
    // Redes Sociais Novas e Localizacao
    if(document.getElementById('gerenciar_whatsapp')) document.getElementById('gerenciar_whatsapp').value = btn.getAttribute('data-whatsapp') || '';
    if(document.getElementById('gerenciar_instagram')) document.getElementById('gerenciar_instagram').value = btn.getAttribute('data-instagram') || '';
    if(document.getElementById('gerenciar_site')) document.getElementById('gerenciar_site').value = btn.getAttribute('data-site') || '';
    if(document.getElementById('gerenciar_localizacao')) document.getElementById('gerenciar_localizacao').value = btn.getAttribute('data-localizacao') || '';

    // Lógica Exclusiva se for Admin (Verifica se os campos existem na tela)
    if (document.getElementById('gerenciar_razao_social')) {
        // Se a razao_social da tab admin existir (porque é admin)
        document.getElementById('gerenciar_razao_social').value = razao;
        document.getElementById('gerenciar_cnpj').value = btn.getAttribute('data-cnpj');
        if (document.getElementById('gerenciar_dono')) document.getElementById('gerenciar_dono').value = btn.getAttribute('data-dono');
        if (document.getElementById('gerenciar_dono_nome')) document.getElementById('gerenciar_dono_nome').textContent = btn.getAttribute('data-dono');
        if (document.getElementById('gerenciar_dono_cpf')) document.getElementById('gerenciar_dono_cpf').value = '';
        if (document.getElementById('gerenciar_razao')) document.getElementById('gerenciar_razao').value = razao;
        document.getElementById('gerenciar_segmento').value = btn.getAttribute('data-cat');
        
        const ativa = btn.getAttribute('data-ativa');
        const toggleAtiva = document.getElementById('gerenciar_ativa');
        toggleAtiva.checked = (ativa === 'True' || ativa === 'true' || ativa === true || ativa === '1');
        atualizarTextoStatus(toggleAtiva);
    }

    // Lógica da Logo Visual
    const logoUrl = btn.getAttribute('data-logo');
    const imgPreview = document.getElementById('previewLogoGerenciar');
    const divSemLogo = document.getElementById('semLogoGerenciar');

    if (logoUrl) {
        imgPreview.src = logoUrl;
        imgPreview.style.display = 'block';
        if(divSemLogo) divSemLogo.style.display = 'none';
    } else {
        imgPreview.src = '';
        imgPreview.style.display = 'none';
        if(divSemLogo) divSemLogo.style.display = 'flex';
    }

    // Lógica do Banner Visual
    const bannerUrl = btn.getAttribute('data-banner');
    const imgPreviewBanner = document.getElementById('previewBannerGerenciar');
    const divSemBanner = document.getElementById('semBannerGerenciar');

    if (bannerUrl) {
        imgPreviewBanner.src = bannerUrl;
        imgPreviewBanner.style.display = 'block';
        if(divSemBanner) divSemBanner.style.display = 'none';
    } else {
        imgPreviewBanner.src = '';
        imgPreviewBanner.style.display = 'none';
        if(divSemBanner) divSemBanner.style.display = 'flex';
    }

    if (document.getElementById('delete_super_empresa_id')) {
        document.getElementById('delete_super_empresa_id').value = btn.getAttribute('data-id');
    }

    abrirModal('modalGerenciarEmpresa');
};

window.abrirModalCaixasFromGerenciar = function() {
    const empresaId = document.getElementById('gerenciar_empresa_id').value;
    let empresaNome = '';
    if(document.getElementById('gerenciar_nome_fantasia')) {
        empresaNome = document.getElementById('gerenciar_nome_fantasia').value;
    }
    
    // Simula o formato esperado por abrirModalCaixas
    const mockBtn = document.createElement('button');
    mockBtn.setAttribute('data-id', empresaId);
    mockBtn.setAttribute('data-nome', empresaNome);
    
    // Fecha o atual antes de abrir o de caixas para evitar bug visual
    fecharModal('modalGerenciarEmpresa');
    setTimeout(() => {
        window.abrirModalCaixas(mockBtn);
    }, 300);
};

// ================= ACORDEÃO (MINHAS EMPRESAS) =================
function toggleAccordion(headerElement) {
    const currentItem = headerElement.closest('.accordion-item');
    const allItems = document.querySelectorAll('.accordion-item');

    // Se o item clicado JÁ ESTIVER ativo, ele fecha.
    if (currentItem.classList.contains('ativo')) {
        currentItem.classList.remove('ativo');
    } else {
        // OBRIGATÓRIO: Se não estiver ativo, fecha TODOS os outros primeiro
        allItems.forEach(item => {
            item.classList.remove('ativo');
        });
        
        // E só então abre o que foi clicado
        currentItem.classList.add('ativo');
    }
}

// ================= AUTO-FECHAR NOTIFICAÇÕES =================
document.addEventListener('DOMContentLoaded', () => {
    const toasts = document.querySelectorAll('.toast');
    
    toasts.forEach(toast => {
        // Depois de 4 segundos, começa a desaparecer
        setTimeout(() => {
            toast.style.opacity = '0';
            toast.style.transform = 'translateX(100%)'; // Desliza pra fora
            
            // Depois que a animação termina (0.3s), remove o elemento do HTML
            setTimeout(() => {
                toast.remove();
            }, 300);
        }, 4000);
    });
});

// ================= MOTOR UNIVERSAL DE CROPPER (EMPRESAS E BANNERS) =================
document.addEventListener('DOMContentLoaded', () => {
    
    // Função universal para inicializar o Cropper e salvar a imagem convertida
    function ativarCropperEmpresa(inputId, previewImgId, containerId, btnCropId, ratio, width, height, finalVisId, finalSemImgId) {
        const input = document.getElementById(inputId);
        const container = document.getElementById(containerId);
        const image = document.getElementById(previewImgId);
        const btn = document.getElementById(btnCropId);
        let cropperInstance = null;

        if (!input) return;

        input.addEventListener('change', (e) => {
            const file = e.target.files[0];
            if (file) {
                container.style.display = 'block';
                image.src = URL.createObjectURL(file);
                
                image.onload = () => {
                    if (cropperInstance) cropperInstance.destroy();
                    
                    cropperInstance = new Cropper(image, {
                        aspectRatio: ratio, // Trava a proporção na marra (ex: 1/1 ou 3/1)
                        viewMode: 1,
                        autoCropArea: 1,
                        background: false,
                    });
                };
            }
        });

        btn.addEventListener('click', () => {
            if (!cropperInstance) return;
            
            // Força a imagem a sair no tamanho exato para não pesar no banco
            cropperInstance.getCroppedCanvas({ width: width, height: height }).toBlob((blob) => {
                const dt = new DataTransfer();
                const croppedFile = new File([blob], "imagem_recortada.jpg", { type: "image/jpeg" });
                dt.items.add(croppedFile);
                input.files = dt.files;

                // Atualiza o preview visual no Admin se existir
                if (finalVisId && document.getElementById(finalVisId)) {
                    document.getElementById(finalVisId).src = URL.createObjectURL(blob);
                    document.getElementById(finalVisId).style.display = 'block';
                    if (document.getElementById(finalSemImgId)) {
                        document.getElementById(finalSemImgId).style.display = 'none';
                    }
                }

                container.style.display = 'none';
                cropperInstance.destroy();
                cropperInstance = null;
                
                // Transforma o botão num check verde temporário
                const originalText = btn.innerHTML;
                btn.innerHTML = "✅ Recorte Salvo!";
                btn.style.backgroundColor = "#047857";
                setTimeout(() => { 
                    btn.innerHTML = originalText; 
                    btn.style.backgroundColor = ""; 
                }, 3000);

            }, 'image/jpeg', 0.85); // Compressão de 85% para a Home abrir voando
        });
    }

    // LIGANDO OS FIOS: MODAL UNIFICADO DE EMPRESAS
    // Logo: 1:1 Quadrado (400x400)
    ativarCropperEmpresa('gerenciar_logo_input', 'cropImgLogoGerenciar', 'cropContainerLogoGerenciar', 'btnCropLogoGerenciar', 1, 400, 400, 'previewLogoGerenciar', 'semLogoGerenciar');
    // Banner: 3:1 Paisagem (900x300)
    ativarCropperEmpresa('gerenciar_banner_input', 'cropImgBannerGerenciar', 'cropContainerBannerGerenciar', 'btnCropBannerGerenciar', 3 / 1, 900, 300, 'previewBannerGerenciar', 'semBannerGerenciar');
});

window.abrirModalCaixas = function(btn) {
    const id = btn.getAttribute('data-id');
    const nome = btn.getAttribute('data-nome');
    
    document.getElementById('caixa_empresa_id').value = id;
    document.getElementById('tituloModalCaixas').textContent = `Caixas: ${nome}`;
    
    const lista = document.getElementById('listaDeCaixas');
    lista.innerHTML = '<div style="text-align: center; padding: 20px;"><div class="spinner" style="border: 4px solid #f3f3f3; border-top: 4px solid #3498db; border-radius: 50%; width: 30px; height: 30px; animation: spin 1s linear infinite; margin: 0 auto;"></div></div>';
    
    let csrfToken = '';
    const tokenInput = document.querySelector('input[name="_token"]');
    if(tokenInput) csrfToken = tokenInput.value;

    fetch(`/empresa/caixas/${id}`)
        .then(res => res.json())
        .then(data => {
            if(data.length === 0) {
                lista.innerHTML = '<p style="font-size: 0.9rem; color: #475569;">Nenhum caixa autorizado. Digite o CPF acima para autorizar um novo caixa.</p>';
            } else {
                let html = '<div style="display: flex; flex-direction: column; gap: 10px;">';
                data.forEach(caixa => {
                    // Mascara o CPF
                    let cpfMask = caixa.cpf.replace(/(\d{3})(\d{3})(\d{3})(\d{2})/, "$1.$2.$3-$4");
                    html += `
                    <div style="display: flex; justify-content: space-between; align-items: center; background: #f8fafc; padding: 10px 15px; border-radius: 8px; border: 1px solid #e2e8f0;">
                        <div>
                            <div style="font-weight: bold; color: #1e293b;">${caixa.complete_name}</div>
                            <div style="font-size: 0.8rem; color: #64748b;">CPF: ${cpfMask}</div>
                        </div>
                        <form method="POST" action="/empresa/caixa/remover">
                            <input type="hidden" name="_token" value="${csrfToken}">
                            <input type="hidden" name="empresa_id" value="${id}">
                            <input type="hidden" name="funcionario_id" value="${caixa.id}">
                            <button type="button" onclick="confirmarRemocaoCaixa(this.closest('form'))" style="background: none; border: none; color: #ef4444; font-weight: bold; cursor: pointer; text-decoration: underline;">Remover</button>
                        </form>
                    </div>`;
                });
                html += '</div>';
                lista.innerHTML = html;
            }
        }).catch(err => {
            lista.innerHTML = '<p style="color: #ef4444;">Erro ao carregar a lista de caixas.</p>';
        });
    
    abrirModal('modalGerenciarCaixas');
};

window.confirmarRemocaoCaixa = function(form) {
    Swal.fire({
        title: 'Remover Caixa?',
        text: 'Este funcionário perderá acesso imediato ao leitor de validação.',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#ef4444',
        cancelButtonColor: '#9ca3af',
        confirmButtonText: 'Sim, Remover',
        cancelButtonText: 'Cancelar'
    }).then((result) => {
        if (result.isConfirmed) {
            form.submit();
        }
    });
};

window.mascaraCPF = function(i){
    let v = i.value.replace(/\D/g, "");
    if (v.length > 11) v = v.substring(0, 11);
    v = v.replace(/(\d{3})(\d)/, "$1.$2");
    v = v.replace(/(\d{3})\.(\d{3})(\d)/, "$1.$2.$3");
    v = v.replace(/\.(\d{3})(\d)/, ".$1-$2");
    i.value = v;
};

// ================= GERENCIAMENTO DO MODAL DE SERVIDORES (ADMIN) =================
window.abrirModalUsuario = function(btn) {
    const id = btn.getAttribute('data-id');
    const nome = btn.getAttribute('data-nome');
    const cpf = btn.getAttribute('data-cpf');
    const vinculoValor = btn.getAttribute('data-vinculo');
    const vinculoNome = btn.getAttribute('data-vinculo-nome');
    const telefone = btn.getAttribute('data-telefone');
    const email = btn.getAttribute('data-email');
    const matricula = btn.getAttribute('data-matricula');
    const secretaria = btn.getAttribute('data-secretaria');
    const temCarteirinha = btn.getAttribute('data-tem-carteirinha') === '1' || btn.getAttribute('data-tem-carteirinha') === 'true';
    const podeEmitir = btn.getAttribute('data-pode-emitir') === '1' || btn.getAttribute('data-pode-emitir') === 'True' || btn.getAttribute('data-pode-emitir') === 'true';
    const bloqueada = btn.getAttribute('data-bloqueada') === '1' || btn.getAttribute('data-bloqueada') === 'True' || btn.getAttribute('data-bloqueada') === 'true';
    const carteirinhaUrl = btn.getAttribute('data-carteirinha-url');

    // Formata o CPF Real para exibição limpa e completa ao Admin (000.000.000-00)
    let c = cpf.replace(/\D/g, "");
    if (c.length === 11) {
        if(document.getElementById('adm_user_cpf')) {
            document.getElementById('adm_user_cpf').textContent = `${c.substring(0,3)}.${c.substring(3,6)}.${c.substring(6,9)}-${c.substring(9,11)}`;
        }
    } else {
        if(document.getElementById('adm_user_cpf')) document.getElementById('adm_user_cpf').textContent = cpf;
    }

    // Popula o bloco de dados informativos (se existirem na view, pois para superuser agora são inputs)
    if(document.getElementById('adm_user_nome')) document.getElementById('adm_user_nome').textContent = nome;
    if(document.getElementById('adm_user_vinculo')) document.getElementById('adm_user_vinculo').textContent = vinculoNome;
    if(document.getElementById('adm_user_telefone')) document.getElementById('adm_user_telefone').textContent = telefone;
    if(document.getElementById('adm_user_email')) document.getElementById('adm_user_email').textContent = email;
    if(document.getElementById('adm_user_matricula')) document.getElementById('adm_user_matricula').textContent = matricula;
    if(document.getElementById('adm_user_secretaria')) document.getElementById('adm_user_secretaria').textContent = secretaria;

    // Popula inputs caso seja superuser
    if(document.getElementById('edit_full_user_id')) {
        document.getElementById('edit_full_user_id').value = id;
        document.getElementById('input_user_nome').value = nome;
        document.getElementById('input_user_cpf').value = cpf;
        document.getElementById('input_user_email').value = email;
        document.getElementById('input_user_telefone').value = telefone;
        document.getElementById('input_user_matricula').value = matricula;
        document.getElementById('input_user_vinculo').value = vinculoValor || '';
    }

    // Passa o ID do usuário para as inputs hidden dos formulários
    document.getElementById('restricoes_user_id').value = id;
    if(document.getElementById('delete_super_user_id')) {
        document.getElementById('delete_super_user_id').value = id;
    }
    document.getElementById('apagar_arquivos_user_id').value = id;

    // Seta os estados corretos dos Toggles baseados no banco
    document.getElementById('edit_pode_emitir').checked = podeEmitir;
    document.getElementById('edit_carteirinha_bloqueada').checked = bloqueada;
    
    // Atualiza preview carteirinha
    if (carteirinhaUrl) {
        document.getElementById('preview_carteirinha_admin').src = carteirinhaUrl;
        document.getElementById('preview_carteirinha_admin').style.display = 'block';
    } else {
        document.getElementById('preview_carteirinha_admin').style.display = 'none';
        document.getElementById('preview_carteirinha_admin').src = '';
    }
    
    // Mostra/esconde opções baseadas na carteirinha
    if (!temCarteirinha) {
        document.getElementById('edit_carteirinha_bloqueada').disabled = true;
        document.getElementById('aviso_sem_carteirinha_bloqueio').style.display = 'block';
        document.getElementById('btn_apagar_carteirinha').style.display = 'none';
        document.getElementById('aviso_sem_carteirinha_apagar').style.display = 'block';
    } else {
        document.getElementById('edit_carteirinha_bloqueada').disabled = false;
        document.getElementById('aviso_sem_carteirinha_bloqueio').style.display = 'none';
        document.getElementById('btn_apagar_carteirinha').style.display = 'block';
        document.getElementById('aviso_sem_carteirinha_apagar').style.display = 'none';
    }

    // Abre o modal
    abrirModal('modalGerenciarUsuario');
};

// Função para abrir/fechar o menu no celular
function toggleSidebar() {
    const sidebar = document.querySelector('.sidebar');
    const overlay = document.querySelector('.sidebar-overlay');
    
    sidebar.classList.toggle('aberta');
    
    if (sidebar.classList.contains('aberta')) {
        overlay.style.display = 'block';
        // Pequeno delay para a animação de opacidade funcionar
        setTimeout(() => overlay.style.opacity = '1', 10);
    } else {
        overlay.style.opacity = '0';
        setTimeout(() => overlay.style.display = 'none', 300);
    }
}
// Fechar o menu automaticamente ao clicar em um item (no celular)
document.querySelectorAll('.menu-item').forEach(item => {
    item.addEventListener('click', () => {
        if (window.innerWidth <= 768) {
            toggleSidebar();
        }
    });
});

// ================= AJAX PAGINATION =================
document.addEventListener('click', function(e) {
    const link = e.target.closest('.custom-pagination a.page-item');
    if (link) {
        e.preventDefault();
        const url = link.getAttribute('href');
        const activeTab = document.querySelector('.secao-conteudo.ativo');
        
        if (activeTab && url) {
            activeTab.style.opacity = '0.5';
            activeTab.style.pointerEvents = 'none';
            fetch(url)
                .then(response => response.text())
                .then(html => {
                    const parser = new DOMParser();
                    const doc = parser.parseFromString(html, 'text/html');
                    const newTabContent = doc.getElementById(activeTab.id);
                    if (newTabContent) {
                        activeTab.innerHTML = newTabContent.innerHTML;
                    }
                    activeTab.style.opacity = '1';
                    activeTab.style.pointerEvents = 'auto';
                })
                .catch(err => {
                    console.error('Erro na paginação:', err);
                    window.location.href = url; // fallback em caso de erro
                });
        } else {
            window.location.href = url;
        }
    }
});
