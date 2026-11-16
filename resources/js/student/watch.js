import { lang } from './i18n';

/**
 * Watch tracking for the lecture player.
 *
 * Each provider (VdoCipher, YouTube, Vimeo) is wrapped so it reports the
 * same two things: "the video is at second X of Y" while it plays, and
 * "it stopped". The tracker turns that into 10-second segments that were
 * really played (seeking does not count) and sends them to the server every
 * 15 seconds and whenever playback stops, so a dropped connection loses at
 * most a few seconds. Segments that fail to send are kept and retried.
 */

export const SEGMENT_SECONDS = 10;
const REPORT_EVERY_MS = 15000;
// A gap larger than this between two time updates is a seek, not playback.
const MAX_NATURAL_STEP = 2.5;

const scripts = new Map();

function loadScript(src) {
    if (!scripts.has(src)) {
        scripts.set(src, new Promise((resolve, reject) => {
            const tag = document.createElement('script');
            tag.src = src;
            tag.async = true;
            tag.onload = resolve;
            tag.onerror = () => {
                scripts.delete(src);
                reject(new Error(`Could not load ${src}`));
            };
            document.head.appendChild(tag);
        }));
    }
    return scripts.get(src);
}

function xsrfToken() {
    const match = document.cookie.match(/(?:^|;\s*)XSRF-TOKEN=([^;]*)/);
    return match ? decodeURIComponent(match[1]) : '';
}

/** Adds the start time (and, for YouTube, the JS API switch) to an embed URL. */
export function playerSrc(type, src, startAt) {
    if (type === 'vdocipher') return src;

    const url = new URL(src);
    if (url.hostname.includes('youtube')) {
        url.searchParams.set('enablejsapi', '1');
        url.searchParams.set('origin', window.location.origin);
        url.searchParams.set('rel', '0');
        if (startAt > 0) url.searchParams.set('start', String(startAt));
        return url.toString();
    }
    if (url.hostname.includes('vimeo') && startAt > 0) {
        url.hash = `t=${startAt}s`;
    }
    return url.toString();
}

/* ------------------------------------------------------------------ */
/* Providers                                                           */
/* ------------------------------------------------------------------ */

async function attachVdoCipher(iframe, startAt, { onTime, onStop }) {
    await loadScript('https://player.vdocipher.com/v2/api.js');
    const player = window.VdoPlayer.getInstance(iframe);
    const video = player.video;
    let seeked = startAt <= 0;

    const seekToStart = () => {
        if (!seeked) {
            seeked = true;
            video.currentTime = startAt;
        }
    };
    const time = () => onTime(video.currentTime, video.duration);

    video.addEventListener('loadedmetadata', seekToStart);
    video.addEventListener('play', seekToStart);
    video.addEventListener('timeupdate', time);
    video.addEventListener('pause', onStop);
    video.addEventListener('ended', onStop);

    return () => {
        video.removeEventListener('loadedmetadata', seekToStart);
        video.removeEventListener('play', seekToStart);
        video.removeEventListener('timeupdate', time);
        video.removeEventListener('pause', onStop);
        video.removeEventListener('ended', onStop);
    };
}

async function attachYouTube(iframe, { onTime, onStop }) {
    if (!window.YT?.Player) {
        const ready = new Promise((resolve) => {
            const previous = window.onYouTubeIframeAPIReady;
            window.onYouTubeIframeAPIReady = () => {
                previous?.();
                resolve();
            };
        });
        await loadScript('https://www.youtube.com/iframe_api');
        if (!window.YT?.Player) await ready;
    }

    let timer = null;
    const player = new window.YT.Player(iframe, {
        events: {
            onStateChange: (event) => {
                clearInterval(timer);
                if (event.data === window.YT.PlayerState.PLAYING) {
                    // YouTube has no time event; read the time once a second.
                    timer = setInterval(() => onTime(player.getCurrentTime(), player.getDuration()), 1000);
                } else {
                    onStop();
                }
            },
        },
    });

    return () => clearInterval(timer);
}

async function attachVimeo(iframe, { onTime, onStop }) {
    await loadScript('https://player.vimeo.com/api/player.js');
    const player = new window.Vimeo.Player(iframe);
    const time = (data) => onTime(data.seconds, data.duration);

    player.on('timeupdate', time);
    player.on('pause', onStop);
    player.on('ended', onStop);

    return () => {
        player.off('timeupdate', time);
        player.off('pause', onStop);
        player.off('ended', onStop);
    };
}

/* ------------------------------------------------------------------ */
/* Tracker                                                             */
/* ------------------------------------------------------------------ */

/**
 * Starts tracking an embedded player. Returns a function that stops
 * tracking and sends what is left.
 *
 * onReport receives the server's answer: { watched_percent, completed, position_seconds }.
 */
export function trackPlayer({ iframe, type, src, lectureId, startAt, onReport }) {
    const played = new Map(); // segment -> seconds played in it
    const pending = new Set(); // watched segments not yet saved
    const counted = new Set(); // segments already marked watched
    let lastTime = null;
    let position = startAt;
    let duration = 0;
    let dirty = false;
    let sending = false;
    let stopped = false;
    let detach = () => {};

    function onTime(seconds, total) {
        if (!Number.isFinite(seconds)) return;
        if (Number.isFinite(total) && total > 0) duration = total;

        if (lastTime !== null) {
            const step = seconds - lastTime;
            if (step > 0 && step <= MAX_NATURAL_STEP) {
                const segment = Math.floor(lastTime / SEGMENT_SECONDS);
                const length = duration > 0 ? Math.min(SEGMENT_SECONDS, duration - segment * SEGMENT_SECONDS) : SEGMENT_SECONDS;
                const total = (played.get(segment) ?? 0) + step;
                played.set(segment, total);
                // Most of a segment must really play before it counts.
                if (!counted.has(segment) && total >= Math.max(1, length * 0.6)) {
                    counted.add(segment);
                    pending.add(segment);
                }
            }
        }

        lastTime = seconds;
        position = seconds;
        dirty = true;
    }

    function onStop() {
        lastTime = null;
        report(false);
    }

    async function report(keepalive) {
        if (!dirty || duration <= 0 || (sending && !keepalive)) return;

        const segments = [...pending].slice(0, 500);
        segments.forEach((segment) => pending.delete(segment));
        dirty = false;
        sending = true;

        try {
            const response = await fetch(`/api/student/lectures/${lectureId}/watch`, {
                method: 'POST',
                credentials: 'same-origin',
                keepalive,
                headers: {
                    Accept: 'application/json',
                    'Content-Type': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest',
                    'X-XSRF-TOKEN': xsrfToken(),
                    'Accept-Language': lang,
                },
                body: JSON.stringify({ position: Math.floor(position), duration: Math.round(duration), segments }),
            });
            if (!response.ok) throw new Error(`HTTP ${response.status}`);
            const body = await response.json();
            onReport?.(body.data);
        } catch {
            // Offline or a server hiccup: keep the segments for the next report.
            segments.forEach((segment) => pending.add(segment));
            dirty = true;
        } finally {
            sending = false;
        }
    }

    const timer = setInterval(() => report(false), REPORT_EVERY_MS);
    const onLeave = () => report(true);
    window.addEventListener('pagehide', onLeave);

    const handlers = { onTime, onStop };
    const attach = type === 'vdocipher'
        ? attachVdoCipher(iframe, startAt, handlers)
        : src.includes('vimeo') ? attachVimeo(iframe, handlers) : attachYouTube(iframe, handlers);

    attach.then((cleanup) => {
        if (stopped) cleanup();
        else detach = cleanup;
    }).catch(() => {
        // The provider's script did not load (blocked or offline). The video
        // still plays; it just is not tracked this time.
    });

    return () => {
        stopped = true;
        clearInterval(timer);
        window.removeEventListener('pagehide', onLeave);
        detach();
        report(true);
    };
}

/** 754 -> "12:34", 3725 -> "1:02:05". */
export function formatClock(seconds) {
    const total = Math.max(0, Math.floor(seconds));
    const h = Math.floor(total / 3600);
    const m = Math.floor((total % 3600) / 60);
    const s = String(total % 60).padStart(2, '0');
    return h > 0 ? `${h}:${String(m).padStart(2, '0')}:${s}` : `${m}:${s}`;
}
