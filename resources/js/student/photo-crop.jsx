import { useEffect, useRef, useState } from 'react';
import { t } from './i18n';
import { Icon } from './ui';

const VIEW = 280; // size of the square crop frame on screen, in px
const OUTPUT = 512; // size of the saved photo, in px
const MAX_ZOOM = 4;

/**
 * Lets the student position and zoom a photo inside a round frame, then
 * hands back a 512×512 JPEG. Big phone photos become small uploads.
 */
export function PhotoCropper({ file, onCancel, onDone }) {
    const [src, setSrc] = useState('');
    const [natural, setNatural] = useState(null); // { w, h }
    const [zoom, setZoom] = useState(1);
    const [offset, setOffset] = useState({ x: 0, y: 0 });
    const [busy, setBusy] = useState(false);
    const imgRef = useRef(null);
    const drag = useRef(null);

    useEffect(() => {
        const url = URL.createObjectURL(file);
        setSrc(url);
        return () => URL.revokeObjectURL(url);
    }, [file]);

    // Scale at zoom 1: the photo just covers the frame.
    const base = natural ? Math.max(VIEW / natural.w, VIEW / natural.h) : 1;
    const scale = base * zoom;
    const shown = natural ? { w: natural.w * scale, h: natural.h * scale } : { w: VIEW, h: VIEW };

    function clamp(next, size = shown) {
        const maxX = Math.max(0, (size.w - VIEW) / 2);
        const maxY = Math.max(0, (size.h - VIEW) / 2);
        return { x: Math.min(maxX, Math.max(-maxX, next.x)), y: Math.min(maxY, Math.max(-maxY, next.y)) };
    }

    function changeZoom(value) {
        const next = Math.min(MAX_ZOOM, Math.max(1, value));
        setZoom(next);
        if (natural) {
            const s = base * next;
            setOffset((current) => clamp(current, { w: natural.w * s, h: natural.h * s }));
        }
    }

    function onPointerDown(event) {
        event.currentTarget.setPointerCapture(event.pointerId);
        drag.current = { x: event.clientX, y: event.clientY, start: offset };
    }

    function onPointerMove(event) {
        if (!drag.current) return;
        const { x, y, start } = drag.current;
        setOffset(clamp({ x: start.x + event.clientX - x, y: start.y + event.clientY - y }));
    }

    function onPointerUp() {
        drag.current = null;
    }

    function onKeyDown(event) {
        const step = event.shiftKey ? 20 : 6;
        const moves = { ArrowLeft: [step, 0], ArrowRight: [-step, 0], ArrowUp: [0, step], ArrowDown: [0, -step] };
        if (moves[event.key]) {
            event.preventDefault();
            setOffset((current) => clamp({ x: current.x + moves[event.key][0], y: current.y + moves[event.key][1] }));
        } else if (event.key === '+' || event.key === '=') {
            changeZoom(zoom + 0.1);
        } else if (event.key === '-') {
            changeZoom(zoom - 0.1);
        }
    }

    function save() {
        if (!natural || !imgRef.current) return;
        setBusy(true);

        // The part of the original photo that is inside the frame.
        const size = VIEW / scale;
        const sx = (shown.w / 2 - VIEW / 2 - offset.x) / scale;
        const sy = (shown.h / 2 - VIEW / 2 - offset.y) / scale;

        const canvas = document.createElement('canvas');
        canvas.width = OUTPUT;
        canvas.height = OUTPUT;
        const ctx = canvas.getContext('2d');
        ctx.fillStyle = '#ffffff'; // transparent PNGs get a white background in the JPEG
        ctx.fillRect(0, 0, OUTPUT, OUTPUT);
        ctx.imageSmoothingQuality = 'high';
        ctx.drawImage(imgRef.current, sx, sy, size, size, 0, 0, OUTPUT, OUTPUT);

        canvas.toBlob((blob) => {
            setBusy(false);
            if (blob) onDone(new File([blob], 'profile-photo.jpg', { type: 'image/jpeg' }));
        }, 'image/jpeg', 0.9);
    }

    return (
        <div className="cropper" role="group" aria-label={t("Adjust your photo")}>
            <p className="cropper-title">{t("Adjust your photo")}</p>
            <p className="small muted">{t("Drag the photo to move it and use the slider to zoom.")}</p>

            <div
                className="cropper-frame"
                style={{ width: VIEW, height: VIEW }}
                onPointerDown={onPointerDown}
                onPointerMove={onPointerMove}
                onPointerUp={onPointerUp}
                onPointerCancel={onPointerUp}
                onWheel={(event) => changeZoom(zoom - event.deltaY * 0.0015)}
                onKeyDown={onKeyDown}
                tabIndex={0}
                aria-label={t("Photo position. Use the arrow keys to move and + or - to zoom.")}
            >
                {src && (
                    <img
                        ref={imgRef}
                        src={src}
                        alt=""
                        draggable={false}
                        onLoad={(event) => setNatural({ w: event.currentTarget.naturalWidth, h: event.currentTarget.naturalHeight })}
                        style={{
                            width: shown.w,
                            height: shown.h,
                            transform: `translate(calc(-50% + ${offset.x}px), calc(-50% + ${offset.y}px))`,
                        }}
                    />
                )}
                <span className="cropper-mask" aria-hidden="true" />
            </div>

            <div className="cropper-zoom">
                <button type="button" className="cropper-zoom-btn" onClick={() => changeZoom(zoom - 0.2)} aria-label={t("Zoom out")}>−</button>
                <input
                    type="range"
                    min="1"
                    max={MAX_ZOOM}
                    step="0.01"
                    value={zoom}
                    onChange={(event) => changeZoom(Number(event.target.value))}
                    aria-label={t("Zoom")}
                />
                <button type="button" className="cropper-zoom-btn" onClick={() => changeZoom(zoom + 0.2)} aria-label={t("Zoom in")}>+</button>
            </div>

            <div className="cropper-actions">
                <button type="button" className="btn btn-ghost" onClick={onCancel}>{t("Cancel")}</button>
                <button type="button" className="btn btn-primary" onClick={save} disabled={!natural || busy}>
                    <Icon name="check" size={16} /> {t("Use this photo")}
                </button>
            </div>
        </div>
    );
}
