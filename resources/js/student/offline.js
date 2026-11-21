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
 * internet behind it. So api.js also reports what actually happened to
 * each request: a network failure, or an older saved copy from the
 * service worker (marked with X-Saved-At).
 */
let state = { offline: typeof navigator !== 'undefined' && !navigator.onLine, savedAt: null };
const listeners = new Set();

function setState(next) {
    if (next.offline === state.offline && next.savedAt === state.savedAt) return;
    state = next;
    listeners.forEach((listener) => listener());
}

/** Called by api.js after every request. */
export function reportResponse(response) {
    const savedAt = response?.headers?.['x-saved-at'] ?? null;
    if (savedAt) {
        // An older saved copy: keep the earliest time, it is the oldest data on screen.
        setState({ offline: true, savedAt: state.savedAt && state.savedAt < savedAt ? state.savedAt : savedAt });
    } else {
        setState({ offline: false, savedAt: null });
    }
}

/** Called by api.js when a request got no answer at all. */
export function reportNetworkError() {
    setState({ offline: true, savedAt: state.savedAt });
}

if (typeof window !== 'undefined') {
    window.addEventListener('offline', () => setState({ offline: true, savedAt: state.savedAt }));
    // Back online: the next request confirms it; until then trust the browser.
    window.addEventListener('online', () => setState({ offline: false, savedAt: state.savedAt }));
}

function subscribe(listener) {
    listeners.add(listener);
    return () => listeners.delete(listener);
}

/** { offline, savedAt }: savedAt is set when the page shows an older saved copy. */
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
