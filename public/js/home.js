document.addEventListener('DOMContentLoaded', function() {
    
    // 1. ANIMAÇÃO DA NAVBAR NO SCROLL
    const navbar = document.getElementById('mainNav');
    
    window.addEventListener('scroll', function() {
        if (window.scrollY > 150) {
            navbar.classList.add('nav-scrolled');
        } else {
            navbar.classList.remove('nav-scrolled');
        }
    });

    // 2. SCROLL SUAVE PARA O BOTÃO "DESCUBRA O CLUBE"
    const btnSaibaMais = document.querySelector('.btn-saiba-mais');
    if (btnSaibaMais) {
        btnSaibaMais.addEventListener('click', function(e) {
            e.preventDefault();
            const destino = document.querySelector('#sobre');
            window.scrollTo({
                top: destino.offsetTop - 80,
                behavior: 'smooth'
            });
        });
    }

    // 3. FAQ: ACORDEÃO (ABRE UM, FECHA OS OUTROS)
    const faqItems = document.querySelectorAll('.faq-item');
    
    faqItems.forEach(item => {
        const perguntaBtn = item.querySelector('.faq-pergunta');
        
        perguntaBtn.addEventListener('click', () => {
            const isActive = item.classList.contains('ativo');
            
            // Fecha todos os itens primeiro
            faqItems.forEach(faq => {
                faq.classList.remove('ativo');
                faq.querySelector('.faq-icone').textContent = '+';
            });
            
            // Se o item clicado NÃO estava ativo, abra ele
            if (!isActive) {
                item.classList.add('ativo');
                item.querySelector('.faq-icone').textContent = '×';
            }
        });
    });

    // 4. FILTROS DA REDE CREDENCIADA (Seu código original mantido)
    const btnsFiltro = document.querySelectorAll('.btn-categoria');
    const cardsEmpresa = document.querySelectorAll('.card-empresa');

    btnsFiltro.forEach(btn => {
        btn.addEventListener('click', function() {
            // Remove ativo de todos e bota no clicado
            btnsFiltro.forEach(b => b.classList.remove('ativo'));
            this.classList.add('ativo');

            const categoria = this.getAttribute('data-filter');

            cardsEmpresa.forEach(card => {
                if (categoria === 'todos' || card.getAttribute('data-categoria') === categoria) {
                    card.style.display = 'flex';
                } else {
                    card.style.display = 'none';
                }
            });
        });
    });

    // ========================================================
    // 5. ROLAGEM AUTOMÁTICA DA REDE CREDENCIADA (Ping-Pong e Pausa de 5s)
    // ========================================================
    const scrollContainer = document.getElementById('autoScrollContainer');
    
    if (scrollContainer) {
        let autoScrollInterval;
        let isHovered = false;
        let isPausedByUser = false; // Controla os 5 segundos
        let resumeTimeout; // O cronômetro
        let direction = 1; // 1 = desce, -1 = sobe

        const startScroll = () => {
            autoScrollInterval = setInterval(() => {
                // Só movimenta se o mouse não estiver em cima E não estiver na pausa de 5s
                if (!isHovered && !isPausedByUser) {
                    scrollContainer.scrollTop += direction;
                    
                    // Se estiver descendo e bater no fundo, inverte a direção para subir (-1)
                    if (direction === 1 && Math.ceil(scrollContainer.scrollTop + scrollContainer.clientHeight) >= scrollContainer.scrollHeight - 2) {
                        direction = -1;
                    } 
                    // Se estiver subindo e bater no topo, inverte a direção para descer (1)
                    else if (direction === -1 && scrollContainer.scrollTop <= 0) {
                        direction = 1;
                    }
                }
            }, 30); // Velocidade suave
        };

        // Função que aplica a "Pênalti" de 5 segundos sem rolar
        const applyFiveSecondPause = () => {
            isPausedByUser = true; // Trava a rolagem
            clearTimeout(resumeTimeout); // Zera o cronômetro se ele já estiver rodando
            
            // Daqui a 5000 milissegundos, libera a rolagem de novo
            resumeTimeout = setTimeout(() => {
                isPausedByUser = false;
            }, 5000);
        };

        // Interações de Mouse (Computador)
        scrollContainer.addEventListener('mouseenter', () => isHovered = true);
        scrollContainer.addEventListener('mouseleave', () => {
            isHovered = false;
            applyFiveSecondPause(); // Dispara os 5s quando tira o mouse
        });
        
        // Interações de Toque (Celular)
        scrollContainer.addEventListener('touchstart', () => isHovered = true, {passive: true});
        scrollContainer.addEventListener('touchend', () => {
            isHovered = false;
            applyFiveSecondPause(); // Dispara os 5s quando solta o dedo
        });

        // Se a pessoa usar a rodinha do mouse ou arrastar pelo touchpad
        scrollContainer.addEventListener('wheel', applyFiveSecondPause, {passive: true});

        // Dá o pontapé inicial
        startScroll();
    }

    // ========================================================
    // 6. SCROLLSPY DA NAVBAR (Destaque do Tópico Atual)
    // ========================================================
    const sections = document.querySelectorAll('section');
    const navItems = document.querySelectorAll('.nav-item');

    // Configura o "olheiro" para avisar quando a seção chega no meio da tela
    const observerOptions = {
        root: null,
        rootMargin: '-50% 0px -50% 0px', 
        threshold: 0
    };

    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                const currentId = entry.target.getAttribute('id');
                
                navItems.forEach(item => {
                    item.classList.remove('active');
                    if (item.getAttribute('href') === `#${currentId}`) {
                        item.classList.add('active');
                        // Se estiver no celular, desliza o menu suavemente pro link ativo
                        if (window.innerWidth <= 992) {
                            item.scrollIntoView({ behavior: 'smooth', block: 'nearest', inline: 'center' });
                        }
                    }
                });
            }
        });
    }, observerOptions);

    sections.forEach(section => {
        if(section.getAttribute('id')) {
            observer.observe(section);
        }
    });
});

// ================= FUNÇÕES GLOBAIS DO MODAL =================
window.abrirModalRegras = function(nome, descricao, regras, logoSrc, whatsapp, instagram, site, localizacao) {
    document.getElementById('modalNome').innerText = nome;
    document.getElementById('modalDescricao').innerText = descricao || 'Sem descrição cadastrada.';
    document.getElementById('modalRegrasTexto').innerText = regras || 'Consulte as regras no estabelecimento.';

    // Lida com a Logo
    const logoImg = document.getElementById('modalLogo');
    if (logoSrc) {
        logoImg.src = logoSrc;
        logoImg.style.display = 'block';
    } else {
        logoImg.style.display = 'none';
    }

    // Lida com as Redes Sociais
    const containerRedes = document.getElementById('modalRedes');
    containerRedes.innerHTML = ''; // Limpa os botões antigos
    
    if (whatsapp) {
        // Formata o número (tira espaços, traços e parênteses) para a API do Zap
        const zapLimpo = whatsapp.replace(/\D/g, ''); 
        containerRedes.innerHTML += `
            <a href="https://wa.me/55${zapLimpo}" target="_blank" style="display: flex; align-items: center; justify-content: center; gap: 8px; width: 100%; padding: 12px; background-color: #25D366; color: white; text-decoration: none; border-radius: 8px; font-weight: 600; font-size: 0.95rem; transition: 0.2s;" onmouseover="this.style.opacity='0.9'" onmouseout="this.style.opacity='1'">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.38 8.38 0 0 1-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.38 8.38 0 0 1 3.8-.9h.5a8.48 8.48 0 0 1 8 8v.5z"></path></svg>
                Falar no WhatsApp
            </a>`;
    }
    
    if (instagram) {
        // Se a pessoa colocou @ ou a URL inteira, limpamos para mandar pro link certo
        let instaLimpo = instagram.replace('@', '').trim();
        if(!instaLimpo.includes('instagram.com')){
            instaLimpo = `https://instagram.com/${instaLimpo}`;
        }
        containerRedes.innerHTML += `
            <a href="${instaLimpo}" target="_blank" style="display: flex; align-items: center; justify-content: center; gap: 8px; width: 100%; padding: 12px; background: linear-gradient(45deg, #f09433 0%, #e6683c 25%, #dc2743 50%, #cc2366 75%, #bc1888 100%); color: white; text-decoration: none; border-radius: 8px; font-weight: 600; font-size: 0.95rem; transition: 0.2s;" onmouseover="this.style.opacity='0.9'" onmouseout="this.style.opacity='1'">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="2" width="20" height="20" rx="5" ry="5"></rect><path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"></path><line x1="17.5" y1="6.5" x2="17.51" y2="6.5"></line></svg>
                Acessar Instagram
            </a>`;
    }
    
    if (site) {
        // Garante que o site tenha http://
        let siteLimpo = site.trim();
        if (!siteLimpo.startsWith('http://') && !siteLimpo.startsWith('https://')) {
            siteLimpo = 'https://' + siteLimpo;
        }
        containerRedes.innerHTML += `
            <a href="${siteLimpo}" target="_blank" style="display: flex; align-items: center; justify-content: center; gap: 8px; width: 100%; padding: 12px; background-color: #475569; color: white; text-decoration: none; border-radius: 8px; font-weight: 600; font-size: 0.95rem; transition: 0.2s;" onmouseover="this.style.opacity='0.9'" onmouseout="this.style.opacity='1'">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"></circle><line x1="2" y1="12" x2="22" y2="12"></line><path d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"></path></svg>
                Acessar Site
            </a>`;
    }

    if (localizacao) {
        containerRedes.innerHTML += `
            <a href="https://maps.google.com/?q=${encodeURIComponent(localizacao)}" target="_blank" style="display: flex; align-items: center; justify-content: center; gap: 8px; width: 100%; padding: 12px; background-color: #3b82f6; color: white; text-decoration: none; border-radius: 8px; font-weight: 600; font-size: 0.95rem; transition: 0.2s;" onmouseover="this.style.opacity='0.9'" onmouseout="this.style.opacity='1'">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path><circle cx="12" cy="10" r="3"></circle></svg>
                Ver no Mapa
            </a>`;
    }

    // Configura a Mensagem do Botão de Report
    // Altere o número "5581988351714" para o WhatsApp real de suporte do Clube
    const btnReport = document.getElementById('modalBtnReport');
    const msgReport = encodeURIComponent(`Olá, gostaria de reportar um problema com a empresa *${nome}* no Clube do Servidor.`);
    btnReport.href = `https://wa.me/5581988351714?text=${msgReport}`;

    document.getElementById('modalRegras').style.display = 'flex';
};

window.fecharModalRegras = function() {
    document.getElementById('modalRegras').style.display = 'none';
};