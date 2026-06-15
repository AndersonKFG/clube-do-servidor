<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Clube do Servidor - Prefeitura de Caruaru</title>
    <link rel="icon" type="image/x-icon" href="{{ asset('img/favicon.ico') }}">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Space+Grotesk:wght@500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/home.css') }}">
    <style>
        @font-face {
            font-family: 'Space Grotesk Local';
            src: url('{{ asset("fonts/SpaceGrotesk-VariableFont_wght.ttf") }}') format('truetype');
            font-weight: normal;
            font-style: normal;
        }
        * { font-family: 'Space Grotesk Local', sans-serif !important; }
    </style>
</head>
<body>

    <header class="navbar" id="mainNav">
        <div class="container">
            <div class="logo-nav">
                <img src="{{ asset('img/logo-clube-cch.png') }}" alt="Logo Clube do Servidor" height="60" style="object-fit: contain;">
            </div>
            <div class="nav-direita">
                <nav class="scrollspy-nav">
                    <a href="#sobre" class="nav-item">O Programa</a>
                    <a href="#parceiras" class="nav-item">Rede Credenciada</a>
                    <a href="#motivos-servidor" class="nav-item">Servidor</a>
                    <a href="#motivos-empresa" class="nav-item">Empresa</a>
                    <a href="#faq" class="nav-item">FAQ</a>
                </nav>
                
                <a href="{{ route('dashboard') }}" class="btn btn-primary" id="btnAcessoNav">Acessar sistema</a>
            </div>
        </div>
    </header>

    <section class="hero">
        <video class="hero-video" autoplay loop muted playsinline>
            <source src="{{ asset('video/fundo-hero.mp4') }}" type="video/mp4">
        </video>

        <div class="container">
            <div class="hero-content">
                <img src="{{ asset('img/logo-clube-cch.png') }}" alt="Logo Clube do Servidor" class="hero-big-logo">
                <h1 style="max-width: 800px; margin: 0 auto 20px auto;">Uma ponte para o desenvolvimento de Caruaru</h1>
                <p style="max-width: 700px; margin: 0 auto 45px auto; font-size: 1.25rem;">Aproximando os servidores das melhores oportunidades e vantagens da cidade.</p>
                
                <a href="#sobre" class="btn btn-destaque-cta btn-saiba-mais">
                    Descubra o Clube
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="margin-left: 8px;"><polyline points="6 9 12 15 18 9"></polyline></svg>
                </a>
            </div>
        </div>
    </section>

    <section id="sobre" class="sobre-features" style="background-color: white; padding: 100px 0;">
        <div class="container">
            <div class="sobre-header" style="text-align: left; margin-bottom: 50px; max-width: 800px;">
                <span class="eyebrow" style="color: var(--cor-principal); font-weight: bold; text-transform: uppercase; letter-spacing: 1px;">O Programa</span>
                <h2 style="font-size: 3rem; margin-top: 10px; margin-bottom: 20px; line-height: 1.2; color: #1a1a1a;">
                    Muito mais que descontos. Uma ponte para o desenvolvimento.
                </h2>
                <p style="font-size: 1.2rem; color: #666; line-height: 1.6;">
                    O Clube do Servidor é uma iniciativa da Secretaria de Administração para criar um ecossistema inteligente, gratuito e 100% digital, conectando diretamente o poder de compra do funcionalismo público ao comércio de Caruaru.
                </p>
            </div>
            
            <div class="grid-programa">
                <div class="card-programa">
                    <div class="card-programa-header">Valorização e Bem-estar</div>
                    <img src="{{ asset('img/sobre-1.jpg') }}" alt="Servidores utilizando o app" class="card-programa-img">
                    <div class="card-programa-body">Criado para reconhecer quem faz a cidade acontecer diariamente, garantindo acesso a descontos reais e exclusivos que fazem a diferença no orçamento no fim do mês.</div>
                </div>

                <div class="card-programa">
                    <div class="card-programa-header">100% Gratuito e Digital</div>
                    <img src="{{ asset('img/sobre-2.jpg') }}" alt="Sistema digital gratuito" class="card-programa-img">
                    <div class="card-programa-body">Sem taxas para os lojistas e sem anuidades para os servidores. Toda a gestão, validação e uso dos benefícios ocorre de forma automatizada na palma da mão, livre de burocracias.</div>
                </div>

                <div class="card-programa">
                    <div class="card-programa-header">Impulso à Economia</div>
                    <img src="{{ asset('img/sobre-3.jpg') }}" alt="Comércio local aquecido" class="card-programa-img">
                    <div class="card-programa-body">O Clube atua como uma vitrine poderosa, direcionando milhares de potenciais clientes com renda fixa para as empresas parceiras, gerando novas vendas e movimentando o setor produtivo.</div>
                </div>
            </div>
        </div>
    </section>

    <section id="parceiras" class="stats-section" style="background-color: #018333; padding-top: 60px; padding-bottom: 60px;">
        <div class="container">
            <div class="stats-header" style="text-align: center; margin: 0 auto 40px auto; color: white;">
                <h2>Rede Credenciada</h2>
                <p>Navegue pelas categorias e descubra as melhores oportunidades em Caruaru.</p>
            </div>

            <div class="rede-container">
                <div class="rede-menu">
                    <button class="btn-categoria ativo" data-filter="todos">Todos</button>
                    <button class="btn-categoria" data-filter="saude">Saúde</button>
                    <button class="btn-categoria" data-filter="gastronomia">Gastronomia</button>
                    <button class="btn-categoria" data-filter="educacao">Educação</button>
                    <button class="btn-categoria" data-filter="esporte">Esporte & Lazer</button>
                    <button class="btn-categoria" data-filter="automotivo">Automotivo</button>
                    <button class="btn-categoria" data-filter="servicos">Serviços</button>
                </div>

                <div class="rede-view" id="autoScrollContainer">
                    <div class="grid-empresas-scroll" id="empresasGrid">
                        @forelse($empresas as $empresa)
                        <div class="card-empresa" data-categoria="{{ $empresa->categoria }}" style="border-radius: 12px; overflow: hidden; box-shadow: 0 4px 15px rgba(0,0,0,0.05); background: white; border: 1px solid #f1f5f9; display: flex; flex-direction: column;">
                            
                            <div style="height: 120px; background-color: var(--cor-principal); position: relative; @if($empresa->banner)background-image: url('{{ route('media.public', ['path' => $empresa->banner]) }}'); background-size: cover; background-position: center;@endif">
                                <div style="position: absolute; bottom: -30px; left: 20px; width: 75px; height: 75px; border-radius: 14px; background: white; border: 3px solid white; box-shadow: 0 4px 10px rgba(0,0,0,0.1); overflow: hidden; display: flex; align-items: center; justify-content: center;">
                                    @if($empresa->logo)
                                        <img src="{{ route('media.public', ['path' => $empresa->logo]) }}" alt="Logo" style="width: 100%; height: 100%; object-fit: cover;">
                                    @else
                                        <span style="font-size: 0.65rem; color: #9ca3af; font-weight: 700; text-transform: uppercase;">Logo</span>
                                    @endif
                                </div>
                            </div>
                            
                            <div style="padding: 40px 20px 20px 20px; flex-grow: 1; display: flex; flex-direction: column;"> 
                                <span style="font-size: 0.7rem; color: #888; text-transform: uppercase; font-weight: 700;">{{ ucfirst($empresa->categoria ?? '') }}</span>
                                <h4 style="margin: 5px 0 5px 0; font-size: 1.15rem; color: #0f172a; display: -webkit-box; -webkit-line-clamp: 1; -webkit-box-orient: vertical; overflow: hidden;">{{ $empresa->nome_empresa }}</h4>
                                <p style="color: var(--cor-principal); font-weight: 700; margin: 0 0 10px 0; font-size: 1.1rem;">
                                    @if($empresa->percentual_desconto_maximo) Até {{ $empresa->percentual_desconto_maximo }}% OFF @else Desconto Especial @endif
                                </p>
                                <p style="color: #64748b; font-size: 0.85rem; margin: 0 0 15px 0; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; line-height: 1.4; flex-grow: 1;">
                                    @if($empresa->descricao_empresa) {{ $empresa->descricao_empresa }} @else Empresa parceira do Clube do Servidor. @endif
                                </p>
                                <button type="button" class="btn-outline" 
                                    style="border: 1px solid var(--cor-principal); color: var(--cor-principal); width: 100%; padding: 10px; font-size: 0.9rem; font-weight: 600; border-radius: 8px; cursor: pointer; transition: 0.2s;" 
                                    onmouseover="this.style.background='var(--cor-principal)'; this.style.color='white';" 
                                    onmouseout="this.style.background='transparent'; this.style.color='var(--cor-principal)';" 
                                    onclick="abrirModalRegras(
                                        {{ Js::from($empresa->nome_empresa) }},
                                        {{ Js::from($empresa->descricao_empresa ?? 'Sem descrição') }},
                                        {{ Js::from($empresa->produtos_com_desconto ?? 'Consulte as regras no estabelecimento.') }},
                                        {{ Js::from($empresa->logo ? route('media.public', ['path' => $empresa->logo]) : '') }},
                                        {{ Js::from($empresa->whatsapp) }},
                                        {{ Js::from($empresa->instagram) }},
                                        {{ Js::from($empresa->site) }},
                                        {{ Js::from($empresa->localizacao) }}
                                    )">
                                    Ver detalhes
                                </button>
                            </div>
                        </div>
                        @empty
                        <div style="grid-column: 1 / -1; text-align: center; padding: 40px; color: #64748b;">
                            <p>Nenhuma empresa credenciada no momento.</p>
                        </div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section id="motivos-servidor" class="sobre-features" style="background-color: white; padding: 80px 0;">
        <div class="container">
            <div class="partner-grid">
                <div style="text-align: center;">
                    <img src="{{ asset('img/carteirinha_exemplo.png') }}" alt="Carteirinha Digital do Servidor" style="max-width: 100%; height: auto; border-radius: 12px; box-shadow: 0 20px 40px rgba(0,0,0,0.1);">
                </div>
                <div>
                    <span class="eyebrow" style="color: var(--cor-principal); font-weight: bold; text-transform: uppercase;">PARA OS SERVIDORES</span>
                    <h2 style="font-size: 2.8rem; margin-bottom: 20px;">Servidor, emita sua Carteira Digital.</h2>
                    <ul style="list-style: none; padding: 0; margin-bottom: 30px;">
                        <li style="margin-bottom: 15px; display: flex; gap: 10px; align-items: flex-start;"><strong style="color: var(--cor-principal);"></strong> <span><strong>Economia Real:</strong> Descontos nos melhores parceiros.</span></li>
                        <li style="margin-bottom: 15px; display: flex; gap: 10px; align-items: flex-start;"><strong style="color: var(--cor-principal);"></strong> <span><strong>Praticidade:</strong> Sem burocracia, sempre no seu celular.</span></li>
                        <li style="margin-bottom: 15px; display: flex; gap: 10px; align-items: flex-start;"><strong style="color: var(--cor-principal);"></strong> <span><strong>Gratuidade:</strong> 100% gratuito para todas as categorias (servidores ou empresas).</span></li>
                    </ul>
                    <a href="{{ route('register') }}" class="btn btn-primary" style="padding: 18px 40px; font-size: 1.1rem; border-radius: 12px;">Quero realizar minha adesão</a>
                </div>
            </div>
        </div>
    </section>

    <section id="motivos-empresa" class="partner-cta">
        <div class="container partner-grid">
            <div class="partner-main">
                <span class="eyebrow" style="color: var(--cor-destaque); font-weight: bold; text-transform: uppercase;">PARA AS EMPRESAS</span>
                <h2>Cadastre sua empresa no Clube.</h2>
                <p>Seja um parceiro oficial e conecte sua marca a milhares de servidores municipais. Movimente o comércio de Caruaru oferecendo benefícios exclusivos.</p>
                <a href="https://wa.me/5581988351714?text=Olá,%20tenho%20interesse%20em%20cadastrar%20minha%20empresa%20no%20clube%20do%20servidor" target="_blank" class="btn btn-destaque-cta" style="text-decoration: none;">
                    Quero cadastrar minha empresa
                </a>
            </div>
            <div class="partner-docs">
                <h3>Documentação Oficial</h3>
                <p>Consulte as regras de credenciamento e o edital de chamamento público.</p>
                <div class="doc-buttons">
                    <a href="{{ asset('docs/normativa.pdf') }}" target="_blank" class="btn btn-doc" style="text-decoration: none;"><span style="font-weight: 600;">Normativa do Clube</span></a>
                    <a href="{{ asset('docs/edital.pdf') }}" target="_blank" class="btn btn-doc" style="text-decoration: none;"><span style="font-weight: 600;">Edital de Chamamento</span></a>
                </div>
            </div>
        </div>
    </section>

    <section id="faq" class="faq-section" style="background-color: #f9fafb; padding: 80px 0;">
        <div class="container">
            <div class="faq-header" style="text-align: center; margin-bottom: 50px;">
                <h2>Perguntas Frequentes</h2>
                <p>Tire suas dúvidas sobre o funcionamento do Clube do Servidor.</p>
            </div>
            
            <div class="faq-grid" style="display: grid; gap: 40px;">
                
                <div>
                    <h3 style="margin-bottom: 20px; color: var(--cor-principal); font-size: 1.4rem; display: flex; align-items: center; gap: 10px;">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path><circle cx="12" cy="7" r="4"></circle></svg>
                        Para Servidores
                    </h3>
                    <div class="faq-container">
                        <div class="faq-item">
                            <button class="faq-pergunta">
                                Quem tem direito a participar do Clube?
                                <span class="faq-icone">+</span>
                            </button>
                            <div class="faq-resposta">
                                <p>Todos os servidores ativos, inativos, aposentados e pensionistas vinculados à Prefeitura Municipal de Caruaru.</p>
                            </div>
                        </div>
                        <div class="faq-item">
                            <button class="faq-pergunta">
                                Como acesso a minha Carteirinha Digital?
                                <span class="faq-icone">+</span>
                            </button>
                            <div class="faq-resposta">
                                <p>Após realizar o seu cadastro no sistema clicando em "Acessar Sistema", sua carteirinha será gerada automaticamente na tela inicial do seu painel. Basta apresentá-la na tela do celular.</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div>
                    <h3 style="margin-bottom: 20px; color: var(--cor-destaque); font-size: 1.4rem; display: flex; align-items: center; gap: 10px;">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path><polyline points="9 22 9 12 15 12 15 22"></polyline></svg>
                        Para Empresas
                    </h3>
                    <div class="faq-container">
                        <div class="faq-item">
                            <button class="faq-pergunta">
                                Existe alguma taxa para credenciar minha empresa?
                                <span class="faq-icone">+</span>
                            </button>
                            <div class="faq-resposta">
                                <p>Não. O credenciamento é 100% gratuito. O único compromisso da empresa é garantir o desconto estipulado no edital de chamamento público para os servidores.</p>
                            </div>
                        </div>
                        <div class="faq-item">
                            <button class="faq-pergunta">
                                Como eu valido se o cliente é realmente servidor?
                                <span class="faq-icone">+</span>
                            </button>
                            <div class="faq-resposta">
                                <p>No balcão, você solicitará a Carteirinha Digital do Clube acompanhada de um documento oficial com foto. A carteirinha possui elementos de segurança que atestam a validade no momento da compra.</p>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <div id="modalRegras" style="display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.6); z-index: 9999; align-items: center; justify-content: center; backdrop-filter: blur(4px);">
        <div style="background: white; width: 90%; max-width: 500px; border-radius: 16px; overflow: hidden; box-shadow: 0 25px 50px -12px rgba(0,0,0,0.25); animation: fadeInSutil 0.3s ease; display: flex; flex-direction: column; max-height: 90vh;">
            
            <div style="padding: 20px; display: flex; justify-content: space-between; align-items: center; border-bottom: 1px solid #f1f5f9;">
                <h3 style="margin: 0; font-size: 1.2rem; color: #0f172a; display: flex; align-items: center; gap: 10px;">
                    <img id="modalLogo" src="" style="width: 40px; height: 40px; border-radius: 8px; object-fit: cover; display: none;">
                    <span id="modalNome">Nome da Empresa</span>
                </h3>
                <button onclick="fecharModalRegras()" style="background: none; border: none; font-size: 1.5rem; cursor: pointer; color: #64748b;">&times;</button>
            </div>

            <div style="padding: 25px; overflow-y: auto;">
                <h4 style="margin: 0 0 5px 0; color: #475569; font-size: 0.9rem;">Sobre o Negócio</h4>
                <p id="modalDescricao" style="color: #64748b; font-size: 0.95rem; line-height: 1.5; margin-bottom: 20px;"></p>

                <div style="background: #ecfdf5; border: 1px solid #a7f3d0; padding: 15px; border-radius: 8px; margin-bottom: 25px;">
                    <h4 style="margin: 0 0 10px 0; color: #047857; font-size: 0.9rem;">Regras para o Desconto</h4>
                    <p id="modalRegrasTexto" style="color: #065f46; font-size: 0.95rem; line-height: 1.5; margin: 0; white-space: pre-line;"></p>
                </div>

                <div id="modalRedes" style="display: flex; flex-direction: column; gap: 10px;">
                    </div>
            </div>
            
            <div style="padding: 15px 25px; background: #f8fafc; display: flex; flex-direction: column; align-items: center; gap: 10px; border-top: 1px solid #f1f5f9;">
                <p style="margin: 0; font-size: 0.8rem; color: #64748b; text-align: center;">Apresente sua Carteirinha Digital no balcão de pagamento para garantir os benefícios.</p>
                
                <a href="#" id="modalBtnReport" target="_blank" style="font-size: 0.75rem; color: #ef4444; text-decoration: underline; opacity: 0.7; transition: 0.2s;">
                    Reportar problema com esta empresa
                </a>
            </div>
        </div>
    </div>

    <footer style="background-color: white; color: black; border-top: 1px solid #eee;">
        <div class="container footer-grid">
            <div>
                <h3>Contato</h3>
                <p>WhatsApp: (81) 98835-1714</p>
                <p>Suporte: clubedoservidordecaruaru@gmail.com</p>
            </div>
            <div>
                <h3>Gestão</h3>
                <p>Secretaria de Administração</p>
                <p>Prefeitura Municipal de Caruaru</p>
            </div>
            
            <div style="display: flex; flex-direction: column; gap: 20px;">
                <div>
                    <p style="margin: 0 0 5px 0; font-size: 0.85rem; color: black; font-weight: bold; text-transform: uppercase;">
                        Produzido por:
                    </p>
                    <img src="{{ asset('img/logo-sad-mono-preto.png') }}" alt="Logo Produtor" style="max-height: 45px; min-height: 45px; object-fit: contain;">
                </div>
                
                <div>
                    <p style="margin: 0 0 5px 0; font-size: 0.85rem; color: black; font-weight: bold; text-transform: uppercase;">
                        Fiscalizado pela Gerência Geral de TI:
                    </p>
                    <img src="{{ asset('img/logo-seplag-mono-preto.png') }}" alt="Logo Fiscalizador" style="max-height: 45px; min-height: 45px; object-fit: contain;">
                </div>
            </div>
        </div>
    </footer>

    <script src="{{ asset('js/home.js') }}"></script>
</body>
</html>