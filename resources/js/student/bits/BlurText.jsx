// Blur Text from React Bits (https://github.com/DavidHDev/react-bits), ported
// from Motion to GSAP so the site ships one animation library. Splits by
// word only: splitting Arabic into letters would break its joined script.

import { Fragment, useLayoutEffect, useMemo, useRef } from 'react';
import { gsap, prefersReducedMotion } from '../motion';

/**
 * `parts` is a list of { text, className } runs. Words are split on spaces;
 * runs that touch without a space (a name and its full stop) stay one word.
 */
function toWords(parts) {
    const words = [[]];
    parts.forEach(({ text, className }) => {
        text.split(/(\s+)/).forEach((chunk) => {
            if (chunk === '') return;
            if (/^\s+$/.test(chunk)) {
                if (words[words.length - 1].length > 0) words.push([]);
                return;
            }
            words[words.length - 1].push({ text: chunk, className });
        });
    });
    return words.filter((word) => word.length > 0);
}

export default function BlurText({
    as: Tag = 'p',
    parts,
    className = '',
    delay = 0.09,
    duration = 0.7,
    blur = 8,
    distance = 14,
}) {
    const rootRef = useRef(null);
    // Keyed on the text itself, so a re-render with an equal array doesn't replay it.
    const textKey = parts.map((run) => `${run.className ?? ''}\u0001${run.text}`).join('\u0002');
    // eslint-disable-next-line react-hooks/exhaustive-deps
    const words = useMemo(() => toWords(parts), [textKey]);

    useLayoutEffect(() => {
        if (prefersReducedMotion()) return undefined;

        const ctx = gsap.context(() => {
            gsap.fromTo(
                '.blur-text-word',
                { autoAlpha: 0, y: -distance, filter: `blur(${blur}px)` },
                {
                    autoAlpha: 1,
                    y: 0,
                    filter: 'blur(0px)',
                    duration,
                    ease: 'power2.out',
                    stagger: delay,
                    delay: 0.1,
                    clearProps: 'filter,transform,will-change',
                },
            );
        }, rootRef);

        return () => ctx.revert();
    }, [words, delay, duration, blur, distance]);

    return (
        <Tag ref={rootRef} className={className}>
            {words.map((word, index) => (
                <Fragment key={index}>
                    {index > 0 && ' '}
                    <span className="blur-text-word">
                        {word.map((run, runIndex) => (
                            run.className
                                ? <span key={runIndex} className={run.className}>{run.text}</span>
                                : <Fragment key={runIndex}>{run.text}</Fragment>
                        ))}
                    </span>
                </Fragment>
            ))}
        </Tag>
    );
}
