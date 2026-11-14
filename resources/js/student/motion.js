import { useEffect, useLayoutEffect } from 'react';
import { gsap } from 'gsap';
import { ScrollTrigger } from 'gsap/ScrollTrigger';
import Lenis from 'lenis';
import 'lenis/dist/lenis.css';

gsap.registerPlugin(ScrollTrigger);

export { gsap, ScrollTrigger };

export function prefersReducedMotion() {
    return typeof window !== 'undefined'
        && (window.matchMedia?.('(prefers-reduced-motion: reduce)').matches ?? false);
}

let lenis = null;

/**
 * Smooth scrolling with Lenis, driven by GSAP's ticker so Lenis and
 * ScrollTrigger read the same scroll position on the same frame.
 * Skipped entirely for visitors who ask for reduced motion.
 */
export function useSmoothScroll() {
    useEffect(() => {
        if (prefersReducedMotion()) return undefined;

        const instance = new Lenis({
            duration: 1.1,
            autoRaf: false,
            allowNestedScroll: true,
        });
        lenis = instance;

        instance.on('scroll', ScrollTrigger.update);
        const tick = (time) => instance.raf(time * 1000);
        gsap.ticker.add(tick);
        gsap.ticker.lagSmoothing(0);

        // Courses and teachers load after the page renders, so the page grows;
        // keep every trigger's start position in step with the real layout.
        let timer = 0;
        const resizeObserver = new ResizeObserver(() => {
            clearTimeout(timer);
            timer = setTimeout(() => ScrollTrigger.refresh(), 150);
        });
        resizeObserver.observe(document.body);

        return () => {
            clearTimeout(timer);
            resizeObserver.disconnect();
            gsap.ticker.remove(tick);
            gsap.ticker.lagSmoothing(500, 33);
            instance.destroy();
            if (lenis === instance) lenis = null;
        };
    }, []);
}

export function scrollToTop() {
    if (lenis) {
        lenis.scrollTo(0, { immediate: true, force: true });
    } else {
        window.scrollTo({ top: 0 });
    }
}

/**
 * Fades each content section up a little as it scrolls into view.
 * Runs again on every page change (`key`).
 */
export function useSectionReveal(key) {
    useLayoutEffect(() => {
        if (prefersReducedMotion()) return undefined;

        const ctx = gsap.context(() => {
            const sections = gsap.utils
                .toArray('#content section')
                .filter((el) => !el.matches('.hero, .page-header') && !el.parentElement.closest('section'));
            if (sections.length === 0) return;

            gsap.set(sections, { autoAlpha: 0, y: 24 });
            ScrollTrigger.batch(sections, {
                start: 'top 88%',
                once: true,
                onEnter: (batch) => gsap.to(batch, {
                    autoAlpha: 1,
                    y: 0,
                    duration: 0.8,
                    ease: 'power2.out',
                    stagger: 0.08,
                    overwrite: true,
                    clearProps: 'transform,opacity,visibility',
                }),
            });
        });

        return () => ctx.revert();
    }, [key]);
}
