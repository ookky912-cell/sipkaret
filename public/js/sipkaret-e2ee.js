/**
 * SIPKaret End-to-End Encryption (E2EE) Engine
 * Algoritma: ECDH P-256 + HKDF-SHA256 + AES-256-GCM (WebCrypto API Native)
 * Cadangan Kunci: PBKDF2-SHA256 (250.000 iterasi) + AES-256-GCM (Zero-Knowledge)
 */
(function (global) {
    'use strict';

    const DB_NAME = 'sipkaret_e2ee_v1';
    const STORE_NAME = 'keys';
    const E2EE_PREFIX = 'e2ee:v1:';
    const PBKDF2_ITERATIONS = 250000;
    const IMAGE_MIMES = new Set(['image/jpeg', 'image/png', 'image/webp', 'image/gif']);

    function isSupported() {
        return Boolean(
            typeof global.crypto !== 'undefined' &&
            global.crypto.subtle &&
            typeof global.indexedDB !== 'undefined'
        );
    }

    function bytesToB64Url(bytes) {
        const arr = bytes instanceof Uint8Array ? bytes : new Uint8Array(bytes);
        let binary = '';
        const chunk = 0x8000;
        for (let i = 0; i < arr.length; i += chunk) {
            binary += String.fromCharCode.apply(null, arr.subarray(i, i + chunk));
        }
        return btoa(binary).replace(/\+/g, '-').replace(/\//g, '_').replace(/=+$/, '');
    }

    function b64UrlToBytes(str) {
        const pad = '='.repeat((4 - (str.length % 4)) % 4);
        const raw = atob((str + pad).replace(/-/g, '+').replace(/_/g, '/'));
        const out = new Uint8Array(raw.length);
        for (let i = 0; i < raw.length; i++) {
            out[i] = raw.charCodeAt(i);
        }
        return out;
    }

    function openKeyDb() {
        return new Promise((resolve, reject) => {
            const req = indexedDB.open(DB_NAME, 1);
            req.onupgradeneeded = () => {
                const db = req.result;
                if (!db.objectStoreNames.contains(STORE_NAME)) {
                    db.createObjectStore(STORE_NAME, { keyPath: 'id' });
                }
            };
            req.onsuccess = () => resolve(req.result);
            req.onerror = () => reject(req.error || new Error('Gagal membuka IndexedDB kunci E2EE.'));
        });
    }

    async function getStoredKeyRecord(userId) {
        const db = await openKeyDb();
        return new Promise((resolve, reject) => {
            const tx = db.transaction(STORE_NAME, 'readonly');
            const store = tx.objectStore(STORE_NAME);
            const req = store.get('user_' + String(userId));
            req.onsuccess = () => resolve(req.result || null);
            req.onerror = () => reject(req.error);
        });
    }

    async function saveStoredKeyRecord(userId, publicJwk, privateJwk) {
        const db = await openKeyDb();
        return new Promise((resolve, reject) => {
            const tx = db.transaction(STORE_NAME, 'readwrite');
            const store = tx.objectStore(STORE_NAME);
            store.put({
                id: 'user_' + String(userId),
                userId: Number(userId),
                publicJwk,
                privateJwk,
                updatedAt: Date.now(),
            });
            tx.oncomplete = () => resolve();
            tx.onerror = () => reject(tx.error);
        });
    }

    async function generateKeyPair() {
        const pair = await crypto.subtle.generateKey(
            { name: 'ECDH', namedCurve: 'P-256' },
            true,
            ['deriveKey', 'deriveBits']
        );
        const publicJwk = await crypto.subtle.exportKey('jwk', pair.publicKey);
        const privateJwk = await crypto.subtle.exportKey('jwk', pair.privateKey);
        const cleanPublicJwk = {
            kty: publicJwk.kty,
            crv: publicJwk.crv,
            x: publicJwk.x,
            y: publicJwk.y,
            ext: true,
        };
        return {
            publicKey: pair.publicKey,
            privateKey: pair.privateKey,
            publicJwk: cleanPublicJwk,
            privateJwk,
        };
    }

    async function importPrivateKey(privateJwk) {
        return crypto.subtle.importKey(
            'jwk',
            privateJwk,
            { name: 'ECDH', namedCurve: 'P-256' },
            false,
            ['deriveKey', 'deriveBits']
        );
    }

    async function importPublicKey(publicJwkOrStr) {
        const jwk = typeof publicJwkOrStr === 'string' ? JSON.parse(publicJwkOrStr) : publicJwkOrStr;
        return crypto.subtle.importKey(
            'jwk',
            { kty: jwk.kty, crv: jwk.crv, x: jwk.x, y: jwk.y, ext: true },
            { name: 'ECDH', namedCurve: 'P-256' },
            false,
            []
        );
    }

    async function deriveConversationKey(myPrivateKey, peerPublicJwkStr, conversationId) {
        const peerPubKey = await importPublicKey(peerPublicJwkStr);
        const sharedBits = await crypto.subtle.deriveBits(
            { name: 'ECDH', public: peerPubKey },
            myPrivateKey,
            256
        );
        const hkdfBase = await crypto.subtle.importKey('raw', sharedBits, 'HKDF', false, ['deriveKey']);
        const enc = new TextEncoder();
        return crypto.subtle.deriveKey(
            {
                name: 'HKDF',
                hash: 'SHA-256',
                salt: enc.encode('sipkaret-e2ee-v1-conv-' + String(conversationId)),
                info: enc.encode('sipkaret-chat-aes-gcm-256'),
            },
            hkdfBase,
            { name: 'AES-GCM', length: 256 },
            false,
            ['encrypt', 'decrypt']
        );
    }

    async function encryptText(aesKey, plaintext) {
        const iv = crypto.getRandomValues(new Uint8Array(12));
        const encoded = new TextEncoder().encode(String(plaintext));
        const cipherBuf = await crypto.subtle.encrypt({ name: 'AES-GCM', iv }, aesKey, encoded);
        return E2EE_PREFIX + bytesToB64Url(iv) + '.' + bytesToB64Url(new Uint8Array(cipherBuf));
    }

    async function decryptText(aesKey, cipherPayload) {
        const raw = String(cipherPayload || '');
        if (!raw.startsWith(E2EE_PREFIX)) {
            return raw;
        }
        const rest = raw.slice(E2EE_PREFIX.length);
        const parts = rest.split('.');
        if (parts.length !== 2) {
            throw new Error('Format ciphertext E2EE tidak valid.');
        }
        const iv = b64UrlToBytes(parts[0]);
        const ct = b64UrlToBytes(parts[1]);
        const plainBuf = await crypto.subtle.decrypt({ name: 'AES-GCM', iv }, aesKey, ct);
        return new TextDecoder().decode(plainBuf);
    }

    async function encryptFile(aesKey, file) {
        const arrayBuf = await file.arrayBuffer();
        const iv = crypto.getRandomValues(new Uint8Array(12));
        const cipherBuf = await crypto.subtle.encrypt({ name: 'AES-GCM', iv }, aesKey, arrayBuf);
        const combined = new Uint8Array(iv.length + cipherBuf.byteLength);
        combined.set(iv, 0);
        combined.set(new Uint8Array(cipherBuf), iv.length);

        const mime = (file.type || 'application/octet-stream').toLowerCase();
        const metaObj = {
            name: file.name || 'lampiran',
            mime,
            size: file.size || 0,
            is_image: IMAGE_MIMES.has(mime),
        };
        const encryptedMeta = await encryptText(aesKey, JSON.stringify(metaObj));
        const encryptedBlob = new Blob([combined], { type: 'application/octet-stream' });

        return {
            blob: encryptedBlob,
            encryptedMeta,
            meta: metaObj,
        };
    }

    async function decryptFileBytes(aesKey, encryptedArrayBuffer, mime) {
        const bytes = new Uint8Array(encryptedArrayBuffer);
        if (bytes.length < 28) {
            throw new Error('File terenkripsi tidak valid.');
        }
        const iv = bytes.slice(0, 12);
        const ct = bytes.slice(12);
        const plainBuf = await crypto.subtle.decrypt({ name: 'AES-GCM', iv }, aesKey, ct);
        return new Blob([plainBuf], { type: mime || 'application/octet-stream' });
    }

    async function derivePinWrapKey(pin, saltBytes) {
        const baseKey = await crypto.subtle.importKey(
            'raw',
            new TextEncoder().encode(String(pin)),
            'PBKDF2',
            false,
            ['deriveKey']
        );
        return crypto.subtle.deriveKey(
            {
                name: 'PBKDF2',
                salt: saltBytes,
                iterations: PBKDF2_ITERATIONS,
                hash: 'SHA-256',
            },
            baseKey,
            { name: 'AES-GCM', length: 256 },
            false,
            ['encrypt', 'decrypt']
        );
    }

    async function encryptPrivateKeyWithPin(privateJwk, pin) {
        const salt = crypto.getRandomValues(new Uint8Array(16));
        const iv = crypto.getRandomValues(new Uint8Array(12));
        const wrapKey = await derivePinWrapKey(pin, salt);
        const plain = new TextEncoder().encode(JSON.stringify(privateJwk));
        const cipherBuf = await crypto.subtle.encrypt({ name: 'AES-GCM', iv }, wrapKey, plain);
        return {
            encrypted_private_key: bytesToB64Url(new Uint8Array(cipherBuf)),
            key_salt: bytesToB64Url(salt),
            key_iv: bytesToB64Url(iv),
        };
    }

    async function decryptPrivateKeyWithPin(encryptedPrivateKeyB64, saltB64, ivB64, pin) {
        const salt = b64UrlToBytes(saltB64);
        const iv = b64UrlToBytes(ivB64);
        const ct = b64UrlToBytes(encryptedPrivateKeyB64);
        const wrapKey = await derivePinWrapKey(pin, salt);
        const plainBuf = await crypto.subtle.decrypt({ name: 'AES-GCM', iv }, wrapKey, ct);
        const privateJwk = JSON.parse(new TextDecoder().decode(plainBuf));
        if (!privateJwk || privateJwk.kty !== 'EC' || privateJwk.crv !== 'P-256' || !privateJwk.d) {
            throw new Error('Kunci privat yang dipulihkan tidak valid.');
        }
        return privateJwk;
    }

    function publicKeyFingerprintInput(jwkOrStr) {
        const jwk = typeof jwkOrStr === 'string' ? JSON.parse(jwkOrStr) : jwkOrStr;
        return String(jwk.x || '') + '.' + String(jwk.y || '');
    }

    async function computeSafetyCode(pubA, pubB) {
        const parts = [publicKeyFingerprintInput(pubA), publicKeyFingerprintInput(pubB)].sort();
        const digest = await crypto.subtle.digest(
            'SHA-256',
            new TextEncoder().encode('sipkaret-safety-v1|' + parts.join('|'))
        );
        const bytes = new Uint8Array(digest);
        const groups = [];
        for (let i = 0; i < 6; i++) {
            const val = ((bytes[i * 4] << 24) >>> 0) + ((bytes[i * 4 + 1] << 16) >>> 0) + ((bytes[i * 4 + 2] << 8) >>> 0) + bytes[i * 4 + 3];
            groups.push(String(val % 100000).padStart(5, '0'));
        }
        return groups.join(' ');
    }

    global.SipkaretE2EE = {
        PREFIX: E2EE_PREFIX,
        isSupported,
        getStoredKeyRecord,
        saveStoredKeyRecord,
        generateKeyPair,
        importPrivateKey,
        deriveConversationKey,
        encryptText,
        decryptText,
        encryptFile,
        decryptFileBytes,
        encryptPrivateKeyWithPin,
        decryptPrivateKeyWithPin,
        computeSafetyCode,
        publicKeyFingerprintInput,
    };
})(window);
