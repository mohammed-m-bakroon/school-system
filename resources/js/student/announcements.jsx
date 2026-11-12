import { useEffect, useState } from 'react';
import { Link } from 'react-router-dom';
import { errorText, http } from './api';
import { useAuth } from './auth';
import { Alert, EmptyState, Loader, PageHeader } from './ui';

/** School and course news. Opening the page marks everything as read. */
export function AnnouncementsPage() {
    const { student, setStudent } = useAuth();
    const [state, setState] = useState({ loading: true, items: [], error: '' });

    useEffect(() => {
        let active = true;
        http.get('/api/student/announcements')
            .then((response) => {
                if (!active) return;
                setState({ loading: false, items: response.data.data, error: '' });
                if (student?.unread_announcements) {
                    setStudent({ ...student, unread_announcements: 0 });
                }
            })
            .catch((error) => active && setState({ loading: false, items: [], error: errorText(error) }));
        return () => {
            active = false;
        };
        // eslint-disable-next-line react-hooks/exhaustive-deps
    }, []);

    return (
        <>
            <PageHeader eyebrow="Student portal" title="Announcements" />
            <section className="section">
                <div className="container announcement-list">
                    <Alert type="error">{state.error}</Alert>
                    {state.loading && <Loader label="Loading announcements…" />}
                    {!state.loading && !state.error && state.items.length === 0 && (
                        <EmptyState icon="mail" title="No announcements yet">News from your school and teachers will appear here.</EmptyState>
                    )}
                    {state.items.map((item) => (
                        <article key={item.id} className={`panel announcement${item.is_new ? ' is-new' : ''}`}>
                            <p className="eyebrow">
                                {item.course_id ? <Link to={`/courses/${item.course_id}`}>{item.course_title}</Link> : 'Whole school'}
                                {item.is_new && <span className="new-pill">New</span>}
                            </p>
                            <h2>{item.title}</h2>
                            <p className="announcement-body">{item.body}</p>
                            <p className="muted small">
                                {item.author_name ? `${item.author_name} · ` : ''}
                                {new Date(item.created_at).toLocaleString(undefined, { dateStyle: 'medium', timeStyle: 'short' })}
                            </p>
                        </article>
                    ))}
                </div>
            </section>
        </>
    );
}
