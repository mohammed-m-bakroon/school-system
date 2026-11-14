// Count Up from React Bits (https://github.com/DavidHDev/react-bits), ported
// from Motion to GSAP + ScrollTrigger. Counts once, when it scrolls into view.

import { useLayoutEffect, useRef } from 'react';
import { gsap, prefersReducedMotion, ScrollTrigger } from '../motion';

export default function CountUp({ to, duration = 1.6, className }) {
    const ref = useRef(null);

    useLayoutEffect(() => {
        const el = ref.current;
        const show = (value) => { el.textContent = String(Math.round(value)); };

        if (prefersReducedMotion() || to === 0) {
            show(to);
            return undefined;
        }

        const counter = { value: 0 };
        show(0);
        const tween = gsap.to(counter, {
            value: to,
            duration,
            ease: 'power2.out',
            paused: true,
            onUpdate: () => show(counter.value),
        });
        const trigger = ScrollTrigger.create({
            trigger: el,
            start: 'top 92%',
            once: true,
            onEnter: () => tween.play(),
        });

        return () => {
            trigger.kill();
            tween.kill();
        };
    }, [to, duration]);

    // React renders nothing inside; the effect owns the text so the two never fight.
    return <span ref={ref} className={className} />;
}
