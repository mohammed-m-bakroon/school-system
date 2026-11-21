import { useEffect, useRef, useState } from 'react';
import { t } from './i18n';
import { errorText, ensureCsrf, http, isNetworkError } from './api';
import { isOffline } from './offline';
import { Alert, EmptyState, Icon, Loader, formatDateTime } from './ui';

const ACCEPT = '.jpg,.jpeg,.png,.webp,.pdf,.doc,.docx,image/*,application/pdf';
const MAX_BYTES = 10 * 1024 * 1024;
const UPLOAD_ATTEMPTS = 3;
const RETRY_WAIT_MS = 3000;

/** Waits `ms`, or longer if offline: until the connection is back. */
function waitForConnection(ms) {
    return new Promise((resolve) => {
        setTimeout(() => {
            if (navigator.onLine) return resolve();
            window.addEventListener('online', () => resolve(), { once: true });
        }, ms);
    });
}

/**
 * Photos from a phone camera are often 4–8 MB. On a weak connection that
 * upload can fail again and again, so photos are shrunk in the browser to
 * about 1600px (usually 200–500 KB) before they are sent. Other files and
 * small photos are sent as they are.
 */
async function shrinkPhoto(file) {
    if (!/^image\/(jpeg|png|webp)$/.test(file.type) || file.size < 700 * 1024) return file;

    try {
        const bitmap = await createImageBitmap(file);
        const scale = Math.min(1, 1600 / Math.max(bitmap.width, bitmap.height));
        const canvas = document.createElement('canvas');
        canvas.width = Math.round(bitmap.width * scale);
        canvas.height = Math.round(bitmap.height * scale);
        const context = canvas.getContext('2d');
        context.fillStyle = '#fff';
        context.fillRect(0, 0, canvas.width, canvas.height);
        context.drawImage(bitmap, 0, 0, canvas.width, canvas.height);
        bitmap.close?.();

        const blob = await new Promise((resolve) => canvas.toBlob(resolve, 'image/jpeg', 0.8));
        if (!blob || blob.size >= file.size) return file;

        return new File([blob], file.name.replace(/\.[^.]+$/, '') + '.jpg', { type: 'image/jpeg' });
    } catch {
        return file;
    }
}

function formatSize(bytes) {
    if (bytes >= 1024 * 1024) return `${(bytes / (1024 * 1024)).toFixed(1)} MB`;
    return `${Math.max(1, Math.round(bytes / 1024))} KB`;
}

/** Homework list on the course page, for enrolled students. */
export function CourseAssignments({ courseId }) {
    const [state, setState] = useState({ loading: true, items: [], error: '' });

    useEffect(() => {
        let active = true;
        http.get(`/api/student/courses/${courseId}/assignments`)
            .then((response) => active && setState({ loading: false, items: response.data.data, error: '' }))
            .catch((error) => active && setState({ loading: false, items: [], error: errorText(error) }));
        return () => {
            active = false;
        };
    }, [courseId]);

    function replace(updated) {
        setState((current) => ({ ...current, items: current.items.map((item) => (item.id === updated.id ? updated : item)) }));
    }

    if (state.loading) return <Loader label={t("Loading assignments…")} />;
    if (state.error) return <Alert type="error">{state.error}</Alert>;
    if (state.items.length === 0) {
        return <EmptyState icon="book" title={t("No assignments yet")}>{t("Your teacher will post homework here.")}</EmptyState>;
    }

    return (
        <ul className="assignment-list">
            {state.items.map((item) => <AssignmentItem key={item.id} item={item} onChange={replace} />)}
        </ul>
    );
}

function AssignmentStatus({ item }) {
    const submission = item.submission;

    if (submission?.is_graded) {
        return <span className="assignment-badge is-graded">{t("Graded: {score} / {max}", { score: submission.score, max: item.max_score })}</span>;
    }
    if (submission) {
        return <span className="assignment-badge is-sent">{submission.is_late ? t("Sent late") : t("Sent")}</span>;
    }
    if (item.is_past_due) {
        return <span className="assignment-badge is-missing">{item.allow_late ? t("Late") : t("Missed")}</span>;
    }
    return <span className="assignment-badge">{t("To do")}</span>;
}

function AssignmentItem({ item, onChange }) {
    const [open, setOpen] = useState(false);
    const submission = item.submission;
    const due = formatDateTime(item.due_at);

    return (
        <li className="assignment-item">
            <div className="assignment-head">
                <div>
                    <h3>{item.title}</h3>
                    <p className="muted small">
                        {due ? t("Due {date}", { date: due.full }) : t("No due date")}
                        {t(" · out of {max}", { max: item.max_score })}
                        {item.lecture_title ? ` · ${item.lecture_title}` : ''}
                    </p>
                </div>
                <AssignmentStatus item={item} />
            </div>

            {item.instructions && <p className="assignment-instructions">{item.instructions}</p>}

            {item.attachment && (
                <a className="link-arrow small" href={item.attachment.url} target="_blank" rel="noopener">
                    <Icon name="download" size={16} /> {t("Worksheet")}: <bdi dir="ltr">{item.attachment.name}</bdi>
                </a>
            )}

            {submission?.is_graded && (
                <div className="assignment-feedback">
                    <strong>{t("Your grade: {score} / {max}", { score: submission.score, max: item.max_score })}</strong>
                    {submission.feedback && <p>{submission.feedback}</p>}
                </div>
            )}

            {submission && (
                <p className="small muted">
                    {t("You sent")}{' '}
                    <a href={submission.url} target="_blank" rel="noopener"><bdi dir="ltr">{submission.file_name}</bdi></a>
                    {' · '}{formatSize(submission.size)}{' · '}{formatDateTime(submission.submitted_at)?.full}
                </p>
            )}

            {item.can_submit && !open && (
                <div>
                    <button className="btn btn-sm btn-primary" type="button" onClick={() => setOpen(true)}>
                        {submission ? t("Replace my work") : t("Send my work")}
                    </button>
                </div>
            )}

            {item.can_submit && open && (
                <SubmitForm item={item} onCancel={() => setOpen(false)} onSent={(updated) => { onChange(updated); setOpen(false); }} />
            )}

            {!item.can_submit && !submission && item.is_past_due && (
                <p className="small muted">{t("The due date has passed. Talk to your teacher if you still need to send this.")}</p>
            )}
        </li>
    );
}

function SubmitForm({ item, onCancel, onSent }) {
    const [file, setFile] = useState(null);
    const [note, setNote] = useState(item.submission?.note ?? '');
    const [progress, setProgress] = useState(null);
    const [error, setError] = useState('');
    const [retrying, setRetrying] = useState(null);
    const input = useRef(null);
    // Stops the automatic retries if the student leaves the page meanwhile.
    const open = useRef(true);
    useEffect(() => {
        open.current = true;
        return () => { open.current = false; };
    }, []);

    async function choose(event) {
        setError('');
        const chosen = event.target.files?.[0];
        if (!chosen) return;
        const ready = await shrinkPhoto(chosen);
        if (ready.size > MAX_BYTES) {
            setFile(null);
            setError(t("This file is larger than 10 MB. Send a smaller file or a photo."));
            return;
        }
        setFile(ready);
    }

    async function send(event) {
        event.preventDefault();
        if (!file) {
            setError(t("Choose a photo or file of your work first."));
            return;
        }
        if (isOffline()) {
            setError(t("You are offline. Your file is still chosen: press Send when the connection is back."));
            return;
        }
        setError('');
        setProgress(0);
        const form = new FormData();
        form.append('file', file);
        if (note.trim()) form.append('note', note.trim());

        // A dropped connection is retried by itself. Safe: sending again
        // replaces the earlier upload (AssignmentService::submit).
        for (let attempt = 1; ; attempt++) {
            try {
                await ensureCsrf();
                const response = await http.post(`/api/student/assignments/${item.id}/submission`, form, {
                    onUploadProgress: (event) => event.total && setProgress(Math.round((event.loaded / event.total) * 100)),
                });
                setRetrying(null);
                setProgress(null);
                onSent(response.data.data);
                return;
            } catch (requestError) {
                if (isNetworkError(requestError) && attempt < UPLOAD_ATTEMPTS) {
                    setRetrying(attempt + 1);
                    setProgress(0);
                    await waitForConnection(RETRY_WAIT_MS * attempt);
                    if (!open.current) return;
                    continue;
                }
                setRetrying(null);
                setProgress(null);
                setError(requestError.response
                    ? errorText(requestError)
                    : t("The upload did not finish. Check your connection and press Send again."));
                return;
            }
        }
    }

    const sending = progress !== null;

    return (
        <form className="assignment-form" onSubmit={send}>
            <label className="assignment-file">
                <input ref={input} type="file" accept={ACCEPT} onChange={choose} disabled={sending} />
                <Icon name="send" size={18} />
                <span>{file ? <bdi dir="ltr">{file.name}</bdi> : t("Choose a photo or file (PDF, Word, image)")}</span>
                {file && <span className="muted small">{formatSize(file.size)}</span>}
            </label>
            <textarea
                rows={2}
                maxLength={2000}
                placeholder={t("Note for your teacher (optional)")}
                value={note}
                onChange={(event) => setNote(event.target.value)}
                disabled={sending}
            />
            {sending && (
                <div className="assignment-progress" role="progressbar" aria-valuenow={progress} aria-valuemin={0} aria-valuemax={100}>
                    <span style={{ width: `${progress}%` }} />
                </div>
            )}
            {retrying && (
                <p className="muted small" role="status">
                    {t("The connection dropped. Trying again… ({attempt}/{total})", { attempt: retrying, total: UPLOAD_ATTEMPTS })}
                </p>
            )}
            <Alert type="error">{error}</Alert>
            <div className="assignment-actions">
                <button className="btn btn-sm btn-primary" type="submit" disabled={sending}>
                    {sending ? t("Sending… {percent}%", { percent: progress }) : t("Send")}
                </button>
                <button className="btn btn-sm btn-ghost" type="button" onClick={onCancel} disabled={sending}>{t("Cancel")}</button>
            </div>
        </form>
    );
}
