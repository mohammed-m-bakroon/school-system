import { useEffect, useRef } from 'react';

/** Runs callback every `ms` while the tab is visible, and once when it becomes visible again. */
export function useVisiblePolling(callback, ms, enabled = true) {
    const saved = useRef(callback);
    saved.current = callback;

    useEffect(() => {
        if (!enabled) return undefined;
        const tick = () => {
            if (document.visibilityState === 'visible') saved.current();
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
