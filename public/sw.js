/*
 * Service worker for the student site: keeps a copy of the site and of the
 * student's last-seen data on the phone, so the site still opens and shows
 * something useful when the connection is slow or gone.
 *
 * It only handles the student site. The admin and teacher panels, logins,
 * uploads, file downloads, videos and live chat always go to the server.
 *
 * Signing out deletes the saved student data (resources/js/student/offline.js),
 * so the next person on a shared phone does not see it.
 */

const VERSION = 'v2';
const ASSETS = `assets-${VERSION}`; // built JS/CSS/fonts: names change on every build
const SHELL = `shell-${VERSION}`; // the one HTML page the React app starts from
const DATA = 'student-data'; // API answers, deleted on sign-out
const IMAGES = 'student-images'; // course, teacher and profile photos, deleted on sign-out
const KEEP = [ASSETS, SHELL, DATA, IMAGES];

const SHELL_KEY = '/__student-shell';
const NETWORK_WAIT_MS = 6000; // after this, a slow answer loses to the saved copy
const JUST_SAVED_MS = 30000; // how long a late answer waits for the page to ask again

// Late answers the page has been told about: path -> when it arrived.
const lateAnswers = new Map();
const MAX_ASSETS = 80;
const MAX_IMAGES = 120;

// Server pages that are not the student site.
const NOT_STUDENT_SITE = /^\/(admin|teacher|api|sanctum|livewire|filament|storage|certificates|up|build|js|css|fonts)(\/|$)/;

// API answers worth showing again offline. Not saved: /me (kept by the app
// itself), chats (live), quiz attempts in progress, video playback and
// file downloads.
const SAVED_API = [
    /^\/api\/(courses|teachers)(\/[^/]+)?$/,
    /^\/api\/student\/(courses|announcements|payments|continue-watching|grades)$/,
    /^\/api\/student\/courses\/[^/]+\/(lectures|materials|announcements|assignments|quizzes|certificate)$/,
];

self.addEventListener('install', () => self.skipWaiting());

self.addEventListener('activate', (event) => {
    event.waitUntil((async () => {
        const names = await caches.keys();
        await Promise.all(names.filter((name) => !KEEP.includes(name)).map((name) => caches.delete(name)));
        await self.clients.claim();
    })());
});

self.addEventListener('fetch', (event) => {
    const { request } = event;
    if (request.method !== 'GET') return;

    const url = new URL(request.url);
    if (url.origin !== self.location.origin) return;

    if (request.mode === 'navigate') {
        if (!NOT_STUDENT_SITE.test(url.pathname)) event.respondWith(page(event));
        return;
    }

    if (url.pathname.startsWith('/build/assets/')) {
        event.respondWith(savedFirst(request, ASSETS, MAX_ASSETS));
        return;
    }

    if (url.pathname.startsWith('/storage/') && request.destination === 'image') {
        event.respondWith(savedFirst(request, IMAGES, MAX_IMAGES));
        return;
    }

    if (SAVED_API.some((pattern) => pattern.test(url.pathname))) {
        event.respondWith(apiAnswer(event));
    }
});

/** Asks the server, but gives up waiting after `ms` (the request carries on in the background). */
function fetchWithin(request, ms) {
    const answer = fetch(request);
    const timeout = new Promise((resolve) => setTimeout(() => resolve(null), ms));
    return { answer, first: Promise.race([answer.catch(() => null), timeout]) };
}

/** Page loads: the newest page from the server, or the saved one when offline or too slow. */
async function page(event) {
    const { answer, first } = fetchWithin(event.request, NETWORK_WAIT_MS);
    const save = answer.then(async (response) => {
        if (response.ok && (response.headers.get('Content-Type') || '').includes('text/html')) {
            // Copy now, before the browser starts reading the page.
            const copy = response.clone();
            const cache = await caches.open(SHELL);
            await cache.put(SHELL_KEY, copy);
        }
        return response;
    }).catch(() => null);
    event.waitUntil(save);

    const response = await first;
    if (response) return response;

    const saved = await caches.match(SHELL_KEY, { cacheName: SHELL });
    return saved || (await save) || Response.error();
}

/** Built files and photos: never change under the same name, so the saved copy wins. */
async function savedFirst(request, cacheName, limit) {
    const cache = await caches.open(cacheName);
    const saved = await cache.match(request);
    if (saved) return saved;

    const response = await fetch(request);
    if (response.ok) {
        await cache.put(request, response.clone());
        trim(cache, limit);
    }
    return response;
}

/**
 * Student data: the server's answer when it comes in time, otherwise the
 * last saved answer, marked with X-Saved-At so the site can say it is an
 * older copy.
 */
async function apiAnswer(event) {
    const { request } = event;
    const path = pathOf(request);
    const saved = await caches.match(request, { cacheName: DATA });

    // The page was shown an older copy, the real answer came in late, and
    // the page is now asking again to show it: hand over that answer at once
    // instead of waiting on the slow server again. Used once only.
    const lateAt = lateAnswers.get(path);
    lateAnswers.delete(path);
    if (saved && lateAt && Date.now() - lateAt < JUST_SAVED_MS) {
        return withoutSavedMark(saved);
    }

    let servedOldCopy = false;
    const { answer, first } = fetchWithin(request, NETWORK_WAIT_MS);
    const save = answer.then(async (response) => {
        if (response.ok) {
            // Copy now, before the site starts reading the answer.
            const body = await response.clone().blob();
            const headers = new Headers(response.headers);
            headers.set('X-Saved-At', new Date().toISOString());
            const cache = await caches.open(DATA);
            await cache.put(request, new Response(body, { status: 200, headers }));
            // The page is showing an older copy: tell it the real answer is here.
            if (servedOldCopy) {
                lateAnswers.set(path, Date.now());
                await tellPages({ type: 'updated', url: path }, event.clientId);
            }
        }
        return response;
    }).catch(() => null);
    event.waitUntil(save);

    const response = await first;
    if (response) return response;

    if (saved) {
        servedOldCopy = true;
        return saved;
    }

    // Nothing saved yet: wait for the server after all, or fail like a normal
    // network error so the page shows its usual message.
    return (await save) || Response.error();
}

function pathOf(request) {
    const url = new URL(request.url);
    return url.pathname + url.search;
}

/** The same answer without X-Saved-At, so the site treats it as current. */
async function withoutSavedMark(response) {
    const headers = new Headers(response.headers);
    headers.delete('X-Saved-At');
    return new Response(await response.blob(), { status: response.status, headers });
}

async function tellPages(message, clientId) {
    const client = clientId && (await self.clients.get(clientId));
    const targets = client ? [client] : await self.clients.matchAll({ type: 'window' });
    targets.forEach((target) => target.postMessage(message));
}

async function trim(cache, limit) {
    const keys = await cache.keys();
    await Promise.all(keys.slice(0, Math.max(0, keys.length - limit)).map((key) => cache.delete(key)));
}
