const CACHE_NAME = 'clube-servidor-v2';

const STATIC_ASSETS = [
    '/css/hub.css',
    '/js/manifest.json',
    '/img/logo-clube-cch.png',
    '/img/favicon.ico',
    '/fonts/SpaceGrotesk-VariableFont_wght.ttf'
];

// Instalação: Guarda o esqueleto estático
self.addEventListener('install', event => {
    event.waitUntil(
        caches.open(CACHE_NAME).then(cache => {
            return cache.addAll(STATIC_ASSETS);
        })
    );
    self.skipWaiting();
});

// Ativação: Limpa caches velhos
self.addEventListener('activate', event => {
    event.waitUntil(
        caches.keys().then(keys => Promise.all(
            keys.filter(key => key !== CACHE_NAME).map(key => caches.delete(key))
        ))
    );
    event.waitUntil(clients.claim());
});

// Interceptação de requisições
self.addEventListener('fetch', event => {
    const req = event.request;
    const url = new URL(req.url);

    // Ignora requisições que não sejam GET (POST, PUT, DELETE não vão pro cache)
    if (req.method !== 'GET') return;

    // 1. Assets estáticos (CSS, Fontes, JS, Manifest, Logos base) -> Cache First
    if (STATIC_ASSETS.some(asset => url.pathname.includes(asset))) {
        event.respondWith(
            caches.match(req).then(cached => cached || fetch(req).then(res => {
                const clone = res.clone();
                caches.open(CACHE_NAME).then(cache => cache.put(req, clone));
                return res;
            }))
        );
        return;
    }

    // 2. Imagens e Fotos Seguras (Selfies) -> Stale-While-Revalidate (Mostra o cache rápido, atualiza no fundo)
    if (req.destination === 'image' || url.pathname.includes('/foto-segura/')) {
        event.respondWith(
            caches.match(req).then(cached => {
                const networkFetch = fetch(req).then(res => {
                    const clone = res.clone();
                    caches.open(CACHE_NAME).then(cache => cache.put(req, clone));
                    return res;
                }).catch(() => null); // Se a rede falhar, ignora o erro
                
                return cached || networkFetch; // Retorna o cache na hora. Se não tiver, aguarda a rede.
            })
        );
        return;
    }

    // 3. Páginas HTML (Navegação - Hub, Validar Venda, etc) -> Network First (Rede primeiro, Cache como plano B offline)
    if (req.mode === 'navigate' || req.headers.get('accept').includes('text/html')) {
        event.respondWith(
            fetch(req).then(res => {
                // Se deu certo, salva no cache a página fresquinha
                const clone = res.clone();
                caches.open(CACHE_NAME).then(cache => cache.put(req, clone));
                return res;
            }).catch(() => {
                // Caiu a internet! Busca a última versão salva no cache
                return caches.match(req).then(cached => {
                    if (cached) return cached;
                    
                    // Se não tiver nem no cache, pode retornar uma tela offline fixa se existir,
                    // mas como estamos focando no Hub, o cache do Hub geralmente estará lá.
                    return new Response('<div style="padding:20px; text-align:center; font-family:sans-serif;"><h1>Sem Conexão</h1><p>Você está offline e esta página ainda não foi salva no seu dispositivo.</p></div>', { headers: { 'Content-Type': 'text/html' }});
                });
            })
        );
        return;
    }

    // Default
    event.respondWith(fetch(req));
});