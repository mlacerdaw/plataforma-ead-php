/**
 * SERVICE WORKER - PLATAFORMA EAD
 * Implementa cache, offline support e background sync
 */

const CACHE_NAME = 'plataforma-ead-v1.0.0';
const STATIC_CACHE_NAME = 'static-v1.0.0';
const DYNAMIC_CACHE_NAME = 'dynamic-v1.0.0';

// Recursos críticos para cache
const STATIC_ASSETS = [
    '/',
    '/assets/css/modern-theme.css',
    '/assets/js/theme-toggle.js',
    '/assets/js/pwa.js',
    '/login.php',
    '/dashboard.php',
    'https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css',
    'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css',
    'https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap'
];

// Recursos dinâmicos para cache
const CACHE_STRATEGIES = {
    images: 'cache-first',
    api: 'network-first',
    pages: 'stale-while-revalidate'
};

// Instalação do Service Worker
self.addEventListener('install', (event) => {
    console.log('Service Worker: Instalando...');
    
    event.waitUntil(
        caches.open(STATIC_CACHE_NAME)
            .then((cache) => {
                console.log('Service Worker: Cache estático criado');
                return cache.addAll(STATIC_ASSETS);
            })
            .then(() => {
                console.log('Service Worker: Recursos estáticos em cache');
                return self.skipWaiting();
            })
            .catch((error) => {
                console.error('Service Worker: Erro na instalação', error);
            })
    );
});

// Ativação do Service Worker
self.addEventListener('activate', (event) => {
    console.log('Service Worker: Ativando...');
    
    event.waitUntil(
        caches.keys()
            .then((cacheNames) => {
                return Promise.all(
                    cacheNames.map((cacheName) => {
                        if (cacheName !== STATIC_CACHE_NAME && cacheName !== DYNAMIC_CACHE_NAME) {
                            console.log('Service Worker: Removendo cache antigo', cacheName);
                            return caches.delete(cacheName);
                        }
                    })
                );
            })
            .then(() => {
                console.log('Service Worker: Ativado');
                return self.clients.claim();
            })
    );
});

// Interceptação de requisições
self.addEventListener('fetch', (event) => {
    const { request } = event;
    const url = new URL(request.url);

    // Ignorar requisições não-HTTP
    if (!request.url.startsWith('http')) {
        return;
    }

    // Estratégia baseada no tipo de recurso
    if (isImageRequest(request)) {
        event.respondWith(cacheFirst(request));
    } else if (isAPIRequest(request)) {
        event.respondWith(networkFirst(request));
    } else if (isPageRequest(request)) {
        event.respondWith(staleWhileRevalidate(request));
    } else {
        event.respondWith(cacheFirst(request));
    }
});

// Estratégia Cache First (para imagens, CSS, JS)
async function cacheFirst(request) {
    try {
        const cachedResponse = await caches.match(request);
        if (cachedResponse) {
            return cachedResponse;
        }

        const networkResponse = await fetch(request);
        if (networkResponse.ok) {
            const cache = await caches.open(DYNAMIC_CACHE_NAME);
            cache.put(request, networkResponse.clone());
        }
        return networkResponse;
    } catch (error) {
        console.error('Cache First falhou:', error);
        return getOfflineFallback(request);
    }
}

// Estratégia Network First (para APIs)
async function networkFirst(request) {
    try {
        const networkResponse = await fetch(request);
        if (networkResponse.ok) {
            const cache = await caches.open(DYNAMIC_CACHE_NAME);
            cache.put(request, networkResponse.clone());
        }
        return networkResponse;
    } catch (error) {
        console.log('Network First: Buscando no cache');
        const cachedResponse = await caches.match(request);
        if (cachedResponse) {
            return cachedResponse;
        }
        return getOfflineFallback(request);
    }
}

// Estratégia Stale While Revalidate (para páginas)
async function staleWhileRevalidate(request) {
    const cache = await caches.open(DYNAMIC_CACHE_NAME);
    const cachedResponse = await cache.match(request);
    
    const fetchPromise = fetch(request)
        .then((networkResponse) => {
            if (networkResponse.ok) {
                cache.put(request, networkResponse.clone());
            }
            return networkResponse;
        })
        .catch(() => cachedResponse || getOfflineFallback(request));

    return cachedResponse || fetchPromise;
}

// Verificadores de tipo de requisição
function isImageRequest(request) {
    return request.destination === 'image' || 
           /\.(jpg|jpeg|png|gif|webp|svg)$/i.test(new URL(request.url).pathname);
}

function isAPIRequest(request) {
    return request.url.includes('/api/') || 
           request.url.includes('ajax') ||
           request.method !== 'GET';
}

function isPageRequest(request) {
    return request.mode === 'navigate' ||
           (request.method === 'GET' && request.headers.get('accept').includes('text/html'));
}

// Fallbacks offline
async function getOfflineFallback(request) {
    if (isPageRequest(request)) {
        const offlinePage = await caches.match('/offline.html');
        return offlinePage || new Response('Página offline não disponível', {
            status: 404,
            headers: { 'Content-Type': 'text/html' }
        });
    }

    if (isImageRequest(request)) {
        return new Response(
            '<svg xmlns="http://www.w3.org/2000/svg" width="200" height="200" viewBox="0 0 200 200">' +
            '<rect width="200" height="200" fill="#f0f0f0"/>' +
            '<text x="100" y="100" text-anchor="middle" dy=".3em" font-family="Arial" font-size="14" fill="#666">' +
            'Imagem offline' +
            '</text></svg>',
            { 
                headers: { 'Content-Type': 'image/svg+xml' }
            }
        );
    }

    return new Response('Recurso não disponível offline', {
        status: 503,
        headers: { 'Content-Type': 'text/plain' }
    });
}

// Background Sync para formulários offline
self.addEventListener('sync', (event) => {
    console.log('Service Worker: Background sync', event.tag);
    
    if (event.tag === 'background-sync-forms') {
        event.waitUntil(syncOfflineForms());
    }
});

// Sincronizar formulários salvos offline
async function syncOfflineForms() {
    try {
        const db = await openIndexedDB();
        const forms = await getAllOfflineForms(db);
        
        for (const form of forms) {
            try {
                const response = await fetch(form.url, {
                    method: form.method,
                    headers: form.headers,
                    body: form.data
                });
                
                if (response.ok) {
                    await deleteOfflineForm(db, form.id);
                    console.log('Formulário sincronizado:', form.id);
                }
            } catch (error) {
                console.error('Erro ao sincronizar formulário:', error);
            }
        }
    } catch (error) {
        console.error('Erro no background sync:', error);
    }
}

// IndexedDB para armazenar dados offline
function openIndexedDB() {
    return new Promise((resolve, reject) => {
        const request = indexedDB.open('PlataformaEAD', 1);
        
        request.onerror = () => reject(request.error);
        request.onsuccess = () => resolve(request.result);
        
        request.onupgradeneeded = (event) => {
            const db = event.target.result;
            
            if (!db.objectStoreNames.contains('offlineForms')) {
                const store = db.createObjectStore('offlineForms', { 
                    keyPath: 'id', 
                    autoIncrement: true 
                });
                store.createIndex('timestamp', 'timestamp', { unique: false });
            }
        };
    });
}

// Buscar formulários offline
function getAllOfflineForms(db) {
    return new Promise((resolve, reject) => {
        const transaction = db.transaction(['offlineForms'], 'readonly');
        const store = transaction.objectStore('offlineForms');
        const request = store.getAll();
        
        request.onerror = () => reject(request.error);
        request.onsuccess = () => resolve(request.result);
    });
}

// Deletar formulário após sincronização
function deleteOfflineForm(db, id) {
    return new Promise((resolve, reject) => {
        const transaction = db.transaction(['offlineForms'], 'readwrite');
        const store = transaction.objectStore('offlineForms');
        const request = store.delete(id);
        
        request.onerror = () => reject(request.error);
        request.onsuccess = () => resolve();
    });
}

// Push Notifications
self.addEventListener('push', (event) => {
    console.log('Service Worker: Push recebido');
    
    const options = {
        body: 'Você tem novas notificações na plataforma EAD',
        icon: '/assets/images/icon-192x192.png',
        badge: '/assets/images/badge-72x72.png',
        vibrate: [100, 50, 100],
        data: {
            dateOfArrival: Date.now(),
            primaryKey: '1'
        },
        actions: [
            {
                action: 'explore',
                title: 'Ver detalhes',
                icon: '/assets/images/checkmark.png'
            },
            {
                action: 'close',
                title: 'Fechar',
                icon: '/assets/images/xmark.png'
            }
        ]
    };

    if (event.data) {
        const data = event.data.json();
        options.body = data.body || options.body;
        options.title = data.title || 'Plataforma EAD';
    }

    event.waitUntil(
        self.registration.showNotification('Plataforma EAD', options)
    );
});

// Clique em notificação
self.addEventListener('notificationclick', (event) => {
    console.log('Service Worker: Notificação clicada');
    
    event.notification.close();
    
    if (event.action === 'explore') {
        event.waitUntil(
            clients.openWindow('/dashboard.php')
        );
    } else if (event.action === 'close') {
        // Apenas fechar a notificação
        return;
    } else {
        // Clique padrão na notificação
        event.waitUntil(
            clients.matchAll().then((clientList) => {
                for (const client of clientList) {
                    if (client.url === '/' && 'focus' in client) {
                        return client.focus();
                    }
                }
                if (clients.openWindow) {
                    return clients.openWindow('/');
                }
            })
        );
    }
});

// Limpeza periódica do cache
self.addEventListener('message', (event) => {
    if (event.data && event.data.type === 'CLEAN_CACHE') {
        event.waitUntil(cleanOldCache());
    }
});

async function cleanOldCache() {
    const cache = await caches.open(DYNAMIC_CACHE_NAME);
    const requests = await cache.keys();
    const now = Date.now();
    const maxAge = 7 * 24 * 60 * 60 * 1000; // 7 dias

    for (const request of requests) {
        const response = await cache.match(request);
        const dateHeader = response.headers.get('date');
        
        if (dateHeader) {
            const cacheDate = new Date(dateHeader).getTime();
            if (now - cacheDate > maxAge) {
                await cache.delete(request);
                console.log('Cache limpo:', request.url);
            }
        }
    }
}

console.log('Service Worker: Carregado e pronto');