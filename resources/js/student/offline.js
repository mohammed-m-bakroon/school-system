import { useEffect, useRef, useSyncExternalStore } from 'react';

/*
 * Everything about a slow or missing connection, in one place:
 * - the service worker (public/sw.js) that keeps a copy of the site and the
 *   student's last-seen data on the phone,
 * - the connection state the offline banner shows,
 * - deleting the saved data when a student signs in or out.
 *
 * This file must not import api.js (api.js imports this one).
 */

const SAVED_CACHES = ['student-data', 'student-images'];
const PROFILE_KEY = 'school.student';

/* ------------------------------------------------------------------ */
/* Service worker                                                       */
/* ------------------------------------------------------------------ */

export function registerServiceWorker() {
    // Production builds only: in `npm run dev` it would serve stale files.
    if (!import.meta.env.PROD || !('serviceWorker' in navigator)) return;
    window.addEventListener('load', () => {
        navigator.serviceWorker.register('/sw.js').catch(() => {});
    });
}

/** Deletes the saved student data and photos (on sign-in, sign-out, or an expired session). */
export async function clearSavedData() {
    forgetProfile();
    if (!('caches' in window)) return;
    try {
        await Promise.all(SAVED_CACHES.map((name) => caches.delete(name)));
    } catch {
        // Storage blocked (private window): nothing was saved anyway.
    }
}

/* ------------------------------------------------------------------ */
/* The signed-in student, kept so the site still knows who is signed  */
/* in when it opens without a connection.                              */
/* ------------------------------------------------------------------ */

export function savedProfile() {
    try {
        const raw = localStorage.getItem(PROFILE_KEY);
        return raw ? JSON.parse(raw) : null;
    } catch {
        return null;
    }
}

export function saveProfile(student) {
    try {
        if (student) localStorage.setItem(PROFILE_KEY, JSON.stringify(student));
        else localStorage.removeItem(PROFILE_KEY);
    } catch {
        // Storage full or blocked: the site works the same, just not offline.
    }
}

function forgetProfile() {
    saveProfile(null);
}

/* ------------------------------------------------------------------ */
/* Connection state                                                     */
/* ------------------------------------------------------------------ */

/*
 * `navigator.onLine` alone is not enough: a phone can be on Wi-Fi with no
 * internet behind it, or the server can be very slow. So api.js also
 * reports what actually happened to each request: a network failure, or
 * an older saved copy from the service worker (marked with X-Saved-At).
 *
 * When the server was too slow and the page got an older copy, the
 * service worker sends an "updated" message once the real answer is in.
 * The page then reloads its data by itself, unless the student has
 * started typing in a form; then the banner offers a button instead, so
 * nothing they typed is lost.
 */
const oldCopies = new Map(); // request path -> when that copy was saved

let state = {
    offline: typeof navigator !== 'undefined' && !navigator.onLine, // no answer at all
    savedAt: null, // the oldest saved copy on screen, or null
    updateReady: false, // newer data arrived but the student is typing
    refreshKey: 0, // bumped to make the current page load its data again
};
const listeners = new Set();

function setState(changes) {
    const next = { ...state, ...changes };
    if (Object.keys(next).every((key) => next[key] === state[key])) return;
    state = next;
    listeners.forEach((listener) => listener());
}

function oldestCopy() {
    let oldest = null;
    oldCopies.forEach((savedAt) => { if (!oldest || savedAt < oldest) oldest = savedAt; });
    return oldest;
}

/** Called by api.js after every request. */
export function reportResponse(response) {
    const path = response?.config?.url;
    const savedAt = response?.headers?.['x-saved-at'] ?? null;
    if (path) {
        if (savedAt) oldCopies.set(path, savedAt);
        else oldCopies.delete(path);
    }
    // A current answer proves the connection works.
    setState(savedAt ? { savedAt: oldestCopy() } : { offline: false, savedAt: oldestCopy() });
}

/** Called by api.js when a request got no answer at all. */
export function reportNetworkError() {
    setState({ offline: true });
}

/** Shows the newer data now (the banner's button). */
export function showNewerData() {
    typing = false;
    setState({ updateReady: false, refreshKey: state.refreshKey + 1 });
}

/** Called when the student opens another page: its old copies no longer matter. */
export function startNewPage() {
    oldCopies.clear();
    typing = false;
    setState({ savedAt: null, updateReady: false });
}

let typing = false;
let refreshTimer = 0;

function newerDataArrived(path) {
    // Only for data the current page is showing an old copy of.
    if (!oldCopies.has(path)) return;
    oldCopies.delete(path);
    setState({ savedAt: oldestCopy() });
    // Several answers often arrive together: reload the page once.
    clearTimeout(refreshTimer);
    refreshTimer = setTimeout(() => {
        if (typing) setState({ updateReady: true });
        else showNewerData();
    }, 400);
}

if (typeof window !== 'undefined') {
    window.addEventListener('offline', () => setState({ offline: true }));
    // Back online: the next request confirms it; until then trust the browser.
    window.addEventListener('online', () => setState({ offline: false }));
    document.addEventListener('input', () => { typing = true; }, true);
    navigator.serviceWorker?.addEventListener('message', (event) => {
        if (event.data?.type === 'updated' && typeof event.data.url === 'string') newerDataArrived(event.data.url);
    });
}

function subscribe(listener) {
    listeners.add(listener);
    return () => listeners.delete(listener);
}

/** { offline, savedAt, updateReady, refreshKey } (see `state` above). */
export function useConnection() {
    return useSyncExternalStore(subscribe, () => state);
}

/** True when sending something (a form, an upload) has no chance of working. */
export function isOffline() {
    return !navigator.onLine;
}

/* ------------------------------------------------------------------ */
/* Polling                                                              */
/* ------------------------------------------------------------------ */

/**
 * Runs callback every `ms` while the tab is visible and the browser is
 * online, and once straight away when the tab is shown again or the
 * connection comes back.
 */
export function useVisiblePolling(callback, ms, enabled = true) {
    const saved = useRef(callback);
    saved.current = callback;

    useEffect(() => {
        if (!enabled) return undefined;
        const tick = () => {
            if (document.visibilityState === 'visible' && navigator.onLine) saved.current();
        };
        const timer = setInterval(tick, ms);
        document.addEventListener('visibilitychange', tick);
        window.addEventListener('online', tick);
        return () => {
            clearInterval(timer);
            document.removeEventListener('visibilitychange', tick);
            window.removeEventListener('online', tick);
        };
    }, [ms, enabled]);
}
