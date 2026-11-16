import { useCallback, useEffect, useRef, useState } from 'react';
import { Link, useNavigate, useParams } from 'react-router-dom';
import { ensureCsrf, errorText, http } from './api';
import { useAuth } from './auth';
import { locale, t } from './i18n';
import { Alert, Avatar, EmptyState, Icon, Loader, PageHeader } from './ui';

/**
 * Private chat with the student's teachers.
 *
 * "Real time" is done by asking the server for new messages every few
 * seconds while the chat is open and the tab is visible. That needs no
 * extra server, and it recovers by itself after the connection drops.
 */
const POLL_MS = 3000;
const LIST_POLL_MS = 15000;

/** Runs callback every `ms` while the tab is visible, and once when it becomes visible again. */
function useVisiblePolling(callback, ms, enabled = true) {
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

/** Unread chat messages, for the badge in the header. */
export function useUnreadMessages() {
    const { student, setStudent } = useAuth();
    const studentId = student?.id;

    const refresh = useCallback(() => {
        http.get('/api/student/chats/unread')
            .then((response) => {
                const unread = response.data.data.unread;
                setStudent((current) => (current && current.unread_messages !== unread ? { ...current, unread_messages: unread } : current));
            })
            .catch(() => {});
    }, [setStudent]);

    useVisiblePolling(refresh, 30000, Boolean(studentId));
}

function formatTime(iso) {
    const date = new Date(iso);
    const today = new Date();
    const sameDay = date.toDateString() === today.toDateString();
    return sameDay
        ? date.toLocaleTimeString(locale, { hour: '2-digit', minute: '2-digit' })
        : date.toLocaleString(locale, { day: 'numeric', month: 'short', hour: '2-digit', minute: '2-digit' });
}

export function MessagesPage() {
    const { teacherId } = useParams();
    const { setStudent } = useAuth();
    const [list, setList] = useState({ loading: true, rows: [], error: '' });

    const loadList = useCallback(() => {
        http.get('/api/student/chats')
            .then((response) => {
                const rows = response.data.data;
                setList({ loading: false, rows, error: '' });
                // Keep the header badge in step with what is on screen.
                const unread = rows.reduce((sum, row) => sum + row.unread, 0);
                setStudent((current) => (current && current.unread_messages !== unread ? { ...current, unread_messages: unread } : current));
            })
            .catch((error) => setList((current) => ({ ...current, loading: false, error: current.rows.length ? '' : errorText(error) })));
    }, [setStudent]);

    useEffect(loadList, [loadList, teacherId]);
    useVisiblePolling(loadList, LIST_POLL_MS);

    const active = list.rows.find((row) => String(row.teacher.id) === teacherId);

    return (
        <>
            <PageHeader eyebrow={t("Student portal")} title={t("Messages")} />
            <section className="section">
                <div className="container">
                    <Alert type="error">{list.error}</Alert>
                    {list.loading ? <Loader label={t("Loading messages…")} /> : list.rows.length === 0 ? (
                        <EmptyState icon="chat" title={t("No teachers to message yet")}>
                            {t("Once you are enrolled in a course, you can message its teacher here.")}
                        </EmptyState>
                    ) : (
                        <div className={`chat${teacherId ? ' has-thread' : ''}`}>
                            <ul className="chat-list" aria-label={t("Your teachers")}>
                                {list.rows.map((row) => (
                                    <li key={row.teacher.id}>
                                        <Link
                                            className={`chat-person${String(row.teacher.id) === teacherId ? ' is-active' : ''}`}
                                            to={`/messages/${row.teacher.id}`}
                                        >
                                            <Avatar name={row.teacher.name} src={row.teacher.photo_url} />
                                            <span className="chat-person-text">
                                                <strong>{row.teacher.name}</strong>
                                                <span className="chat-preview">
                                                    {row.last_message
                                                        ? `${row.last_message.mine ? t("You: ") : ''}${row.last_message.body}`
                                                        : row.teacher.course}
                                                </span>
                                            </span>
                                            {row.unread > 0 && (
                                                <span className="nav-badge" aria-label={t("{count} unread", { count: row.unread })}>
                                                    {row.unread > 9 ? '9+' : row.unread}
                                                </span>
                                            )}
                                        </Link>
                                    </li>
                                ))}
                            </ul>
                            {teacherId && active ? (
                                <ChatThread key={teacherId} teacher={active.teacher} onActivity={loadList} />
                            ) : teacherId ? (
                                <div className="chat-thread-empty"><p className="muted">{t("This teacher is not available to message.")}</p></div>
                            ) : (
                                <div className="chat-thread-empty"><Icon name="chat" size={32} /><p className="muted">{t("Choose a teacher to start chatting.")}</p></div>
                            )}
                        </div>
                    )}
                </div>
            </section>
        </>
    );
}

function ChatThread({ teacher, onActivity }) {
    const navigate = useNavigate();
    const [messages, setMessages] = useState([]);
    const [loading, setLoading] = useState(true);
    const [offline, setOffline] = useState(false);
    const [error, setError] = useState('');
    const [readUpTo, setReadUpTo] = useState(0);
    const [body, setBody] = useState('');
    const lastId = useRef(0);
    const scroller = useRef(null);
    const stickToBottom = useRef(true);
    const polling = useRef(false);
    const opened = useRef(false);

    const merge = useCallback((incoming) => {
        if (incoming.length === 0) return;
        lastId.current = Math.max(lastId.current, ...incoming.map((message) => message.id));
        setMessages((current) => {
            const known = new Set(current.filter((message) => !message.pending).map((message) => message.id));
            return [...current, ...incoming.filter((message) => !known.has(message.id))]
                // Keep messages still being sent at the end.
                .sort((a, b) => (a.pending === b.pending ? 0 : a.pending ? 1 : -1));
        });
    }, []);

    const poll = useCallback(() => {
        if (polling.current) return;
        polling.current = true;
        http.get(`/api/student/chats/${teacher.id}`, { params: lastId.current ? { after: lastId.current } : {} })
            .then((response) => {
                const data = response.data.data;
                merge(data.messages);
                setReadUpTo(data.read_up_to);
                setOffline(false);
                setError('');
                // Opening the chat (or new replies) marks messages read: refresh the unread counts.
                if (!opened.current || data.messages.some((message) => !message.mine)) onActivity?.();
                opened.current = true;
            })
            .catch((requestError) => {
                if (requestError.response?.status === 403) {
                    navigate('/messages', { replace: true });
                    return;
                }
                setOffline(true);
            })
            .finally(() => {
                polling.current = false;
                setLoading(false);
            });
    }, [teacher.id, merge, navigate, onActivity]);

    useEffect(poll, [poll]);
    useVisiblePolling(poll, POLL_MS);

    // Follow new messages unless the student scrolled up to read older ones.
    useEffect(() => {
        const element = scroller.current;
        if (element && stickToBottom.current) element.scrollTop = element.scrollHeight;
    }, [messages, loading]);

    async function send(text) {
        const trimmed = text.trim();
        if (!trimmed) return;

        const tempId = `temp-${Date.now()}`;
        setMessages((current) => [...current, { id: tempId, body: trimmed, mine: true, pending: true, created_at: new Date().toISOString() }]);
        stickToBottom.current = true;
        setError('');

        try {
            await ensureCsrf();
            const response = await http.post(`/api/student/chats/${teacher.id}`, { body: trimmed });
            const saved = response.data.data;
            lastId.current = Math.max(lastId.current, saved.id);
            setMessages((current) => {
                const withoutTemp = current.filter((message) => message.id !== tempId);
                return withoutTemp.some((message) => message.id === saved.id) ? withoutTemp : [...withoutTemp, saved];
            });
            onActivity?.();
        } catch (requestError) {
            setMessages((current) => current.map((message) => (message.id === tempId ? { ...message, pending: false, failed: true } : message)));
            setError(errorText(requestError, t("Your message was not sent. Check your connection and try again.")));
        }
    }

    function retry(message) {
        setMessages((current) => current.filter((item) => item.id !== message.id));
        send(message.body);
    }

    function submit(event) {
        event.preventDefault();
        const text = body;
        setBody('');
        send(text);
    }

    return (
        <div className="chat-main">
            <header className="chat-head">
                <Link className="chat-back" to="/messages" aria-label={t("Back to conversations")}><Icon name="arrow" size={18} /></Link>
                <Avatar name={teacher.name} src={teacher.photo_url} />
                <div>
                    <strong>{teacher.name}</strong>
                    <p className="muted small">{teacher.course}</p>
                </div>
            </header>

            {offline && <p className="chat-offline" role="status">{t("Connection lost. Reconnecting…")}</p>}

            <div
                className="chat-thread"
                ref={scroller}
                onScroll={(event) => {
                    const element = event.currentTarget;
                    stickToBottom.current = element.scrollHeight - element.scrollTop - element.clientHeight < 80;
                }}
                aria-live="polite"
            >
                {loading ? <Loader label={t("Loading messages…")} /> : messages.length === 0 ? (
                    <p className="chat-thread-empty muted">{t("No messages yet. Ask {name} anything about the course.", { name: teacher.name })}</p>
                ) : messages.map((message) => (
                    <div key={message.id} className={`chat-bubble ${message.mine ? 'mine' : 'theirs'}${message.failed ? ' failed' : ''}`} dir="auto">
                        {message.body}
                        <span className="chat-time">
                            {message.pending ? t("Sending…") : formatTime(message.created_at)}
                            {message.mine && !message.pending && !message.failed && message.id <= readUpTo && ` · ${t("Seen")}`}
                        </span>
                        {message.failed && (
                            <button type="button" className="chat-retry" onClick={() => retry(message)}>{t("Not sent. Tap to retry")}</button>
                        )}
                    </div>
                ))}
            </div>

            <Alert type="error">{error}</Alert>

            <form className="chat-form" onSubmit={submit}>
                <textarea
                    value={body}
                    onChange={(event) => setBody(event.target.value)}
                    onKeyDown={(event) => {
                        if (event.key === 'Enter' && !event.shiftKey) {
                            event.preventDefault();
                            event.currentTarget.form.requestSubmit();
                        }
                    }}
                    rows={1}
                    maxLength={2000}
                    dir="auto"
                    placeholder={t("Write a message…")}
                    aria-label={t("Message")}
                />
                <button className="btn btn-primary" type="submit" disabled={!body.trim()}>
                    <Icon name="send" size={18} /> <span className="hide-sm">{t("Send")}</span>
                </button>
            </form>
        </div>
    );
}
