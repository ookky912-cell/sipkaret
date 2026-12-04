// SIPKaret Lightweight Service Worker (PWA + Notifikasi Chat HP)
// Sengaja tidak menyimpan cache HTML halaman terautentikasi agar token CSRF & data selalu mutakhir.

self.addEventListener('install', function () {
    self.skipWaiting();
});

self.addEventListener('activate', function (event) {
    event.waitUntil(self.clients.claim());
});

self.addEventListener('push', function (event) {
    var payload = {
        title: 'Pesan Baru SIPKaret',
        body: 'Anda menerima pesan chat baru.',
        url: '/chat',
        tag: 'sipkaret-chat',
    };

    if (event.data) {
        try {
            var parsed = event.data.json();
            if (parsed && typeof parsed === 'object') {
                payload.title = parsed.title || payload.title;
                payload.body = parsed.body || payload.body;
                payload.url = parsed.url || payload.url;
                payload.tag = parsed.tag || payload.tag;
            }
        } catch (err) {
            payload.body = event.data.text() || payload.body;
        }
    }

    event.waitUntil(
        self.registration.showNotification(payload.title, {
            body: payload.body,
            icon: '/images/sipkaret-icon-192.png',
            badge: '/images/sipkaret-icon-192.png',
            tag: payload.tag,
            renotify: true,
            vibrate: [180, 80, 180],
            data: { url: payload.url },
        })
    );
});

self.addEventListener('notificationclick', function (event) {
    event.notification.close();
    var targetUrl = (event.notification && event.notification.data && event.notification.data.url) || '/chat';

    event.waitUntil(
        self.clients.matchAll({ type: 'window', includeUncontrolled: true }).then(function (clientList) {
            for (var i = 0; i < clientList.length; i++) {
                var client = clientList[i];
                if (client.url && client.url.indexOf(self.location.origin) === 0 && 'focus' in client) {
                    if ('navigate' in client && client.url !== targetUrl) {
                        return client.navigate(targetUrl).then(function (navigated) {
                            return navigated ? navigated.focus() : client.focus();
                        }).catch(function () {
                            return client.focus();
                        });
                    }
                    return client.focus();
                }
            }

            if (self.clients.openWindow) {
                return self.clients.openWindow(targetUrl);
            }
        })
    );
});
