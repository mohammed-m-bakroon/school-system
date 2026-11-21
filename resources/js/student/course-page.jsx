import { useEffect, useRef, useState } from 'react';
import { Link, useParams, useSearchParams } from 'react-router-dom';
import { t } from './i18n';
import { errorText, ensureCsrf, http } from './api';
import { useAuth } from './auth';
import { CourseQuizzes } from './quiz';
import { CourseAssignments } from './assignments';
import { PaidEnrollAction } from './enroll';
import { formatClock, playerSrc, trackPlayer } from './watch';
import { teacherCount, useResource } from './page-bits';
import {
    Alert,
    Avatar,
    CourseCover,
    EmptyState,
    Icon,
    Loader,
    PageHeader,
    Status,
    formatDateTime,
    formatPrice,
} from './ui';

export function CoursePage() {
    const { id } = useParams();
    const { data, loading, error } = useResource(`/api/courses/${id}`);
    const { student } = useAuth();
    const [searchParams] = useSearchParams();
    const [lectures, setLectures] = useState(null);
    const [message, setMessage] = useState({ type: 'info', text: '' });
    const [enrolled, setEnrolled] = useState(false);
    const [enrolling, setEnrolling] = useState(false);
    const [materials, setMaterials] = useState([]);
    const courseFiles = materials.filter((material) => material.lecture_id === null);

    // Files of the course and of its lectures, once the student is enrolled.
    useEffect(() => {
        if (!enrolled) {
            setMaterials([]);
            return;
        }
        http.get(`/api/student/courses/${id}/materials`)
            .then((response) => setMaterials(response.data.data))
            .catch(() => setMaterials([]));
    }, [id, enrolled]);

    useEffect(() => {
        if (!student) {
            setLectures(null);
            setEnrolled(false);
            return;
        }

        http.get(`/api/student/courses/${id}/lectures`)
            .then((response) => {
                setLectures(response.data.data);
                setEnrolled(true);
            })
            .catch(() => {
                setLectures(null);
                setEnrolled(false);
            });
    }, [id, student]);

    async function enroll() {
        setMessage({ type: 'info', text: '' });
        setEnrolling(true);
        try {
            await ensureCsrf();
            await http.post(`/api/student/courses/${id}/enroll`);
            const response = await http.get(`/api/student/courses/${id}/lectures`);
            setLectures(response.data.data);
            setEnrolled(true);
            setMessage({ type: 'success', text: t("You are enrolled. The lecture schedule is now available below.") });
        } catch (requestError) {
            setMessage({ type: 'error', text: errorText(requestError, t("Enrollment failed.")) });
        } finally {
            setEnrolling(false);
        }
    }

    if (loading) {
        return <div className="container section"><Loader label={t("Loading course…")} /></div>;
    }

    if (error || !data) {
        return (
            <div className="container section">
                <EmptyState title={t("Course not found")}>
                    {error || t("This course does not exist.")} <Link to="/courses">{t("Back to courses")}</Link>
                </EmptyState>
            </div>
        );
    }

    return (
        <>
            <PageHeader eyebrow={t("Course")} title={data.title} crumbs={[['/courses', t("Courses")], [null, data.title]]} />
            <section className="section">
                <div className="container detail-grid">
                    <div className="detail-main">
                        <CourseCover course={data} className="cover-wide" />

                        <article className="panel">
                            <h2>{t("About this course")}</h2>
                            <p className="lead">{data.summary || t("Course details will be published soon.")}</p>
                        </article>

                        {(data.teachers ?? []).length > 0 && (
                            <article className="panel">
                                <h2>{data.teachers.length > 1 ? t("Your teachers") : t("Your teacher")}</h2>
                                <div className="teacher-rows">
                                    {data.teachers.map((teacher) => (
                                        <Link key={teacher.id} className="teacher-row" to={`/teachers/${teacher.id}`}>
                                            <Avatar name={teacher.name} src={teacher.photo_url} size="lg" />
                                            <div>
                                                <strong>{teacher.name}</strong>
                                                <p className="muted clamp-2">{teacher.bio || t("Teacher profile coming soon.")}</p>
                                            </div>
                                        </Link>
                                    ))}
                                </div>
                            </article>
                        )}

                        {enrolled && <CourseNews courseId={data.id} />}

                        {enrolled && courseFiles.length > 0 && (
                            <article className="panel">
                                <h2>{t("Course files")}</h2>
                                <MaterialList items={courseFiles} />
                            </article>
                        )}

                        <article className="panel">
                            <h2>{t("Lecture schedule")}</h2>
                            {enrolled ? (
                                (lectures ?? []).length === 0
                                    ? <EmptyState icon="calendar" title={t("No lectures yet")}>{t("Your teacher will publish lectures soon.")}</EmptyState>
                                    : <LectureTimeline lectures={lectures} courseId={data.id} materials={materials} openLectureId={Number(searchParams.get('lecture')) || null} />
                            ) : (
                                <div className="locked">
                                    <Icon name="lock" size={22} />
                                    <div>
                                        <strong>{t("{count} lectures in this course", { count: data.lectures_count ?? 0 })}</strong>
                                        <p className="muted">{t("Enroll in the course to see the full lecture schedule.")}</p>
                                    </div>
                                </div>
                            )}
                        </article>

                        {enrolled && (
                            <article className="panel">
                                <h2>{t("Quizzes")}</h2>
                                <CourseQuizzes courseId={data.id} />
                            </article>
                        )}

                        {enrolled && (
                            <article className="panel">
                                <h2>{t("Assignments")}</h2>
                                <CourseAssignments courseId={data.id} />
                            </article>
                        )}
                    </div>

                    <aside className="detail-side">
                        <div className="enroll-card">
                            <Status value={data.status} />
                            <div className="enroll-price">
                                <span>{t("Course fee")}</span>
                                <strong>{formatPrice(data.price)}</strong>
                            </div>
                            <ul className="enroll-facts">
                                <li><Icon name="book" size={18} /> {t("{count} lectures", { count: data.lectures_count ?? 0 })}</li>
                                <li><Icon name="users" size={18} /> {teacherCount(data.teachers ?? [])}</li>
                                <li><Icon name="shield" size={18} /> {t("Access from your student portal")}</li>
                            </ul>

                            {enrolled && <p className="enrolled-pill"><Icon name="check" size={18} /> {t("You are enrolled")}</p>}

                            {!enrolled && student && data.status === 'active' && Number(data.price) === 0 && (
                                <button className="btn btn-primary btn-block btn-lg" type="button" onClick={enroll} disabled={enrolling}>
                                    {enrolling ? t("Enrolling…") : t("Enroll now")}
                                </button>
                            )}

                            {!enrolled && student && data.status === 'active' && Number(data.price) > 0 && (
                                <PaidEnrollAction courseId={data.id} />
                            )}

                            {!enrolled && !student && data.status === 'active' && (
                                <>
                                    <Link className="btn btn-primary btn-block btn-lg" to="/login" state={{ from: `/courses/${id}` }}>{t("Sign in to enroll")}</Link>
                                    <p className="small muted center">{t("New student?")} <Link to="/register">{t("Create an account")}</Link></p>
                                </>
                            )}

                            {!enrolled && data.status !== 'active' && (
                                <p className="small muted">
                                    {data.status === 'soon'
                                        ? t("Enrollment opens when this course starts. Check back soon.")
                                        : t("This course is closed for enrollment.")}
                                </p>
                            )}

                            <Alert type={message.type}>{message.text}</Alert>
                        </div>
                    </aside>
                </div>
            </section>
        </>
    );
}

/** The latest news the teacher posted to this course. */
function CourseNews({ courseId }) {
    const { data } = useResource(`/api/student/courses/${courseId}/announcements`);
    const items = data ?? [];

    if (items.length === 0) return null;

    return (
        <article className="panel">
            <div className="section-head section-head-tight">
                <h2>{t("Course news")}</h2>
                <Link className="link-arrow" to="/announcements">{t("All news")} <Icon name="arrow" size={16} /></Link>
            </div>
            <ul className="course-news">
                {items.map((item) => (
                    <li key={item.id}>
                        <strong>{item.title}</strong>
                        <p>{item.body}</p>
                        <span className="muted small">
                            {item.author_name ? `${item.author_name} · ` : ''}{formatDateTime(item.created_at)?.full}
                        </span>
                    </li>
                ))}
            </ul>
        </article>
    );
}

function formatSize(bytes) {
    if (bytes >= 1024 * 1024) return `${(bytes / (1024 * 1024)).toFixed(1)} MB`;
    return `${Math.max(1, Math.round(bytes / 1024))} KB`;
}

/** Files to open or download: the course book, lecture slides, worksheets. */
function MaterialList({ items, compact = false }) {
    return (
        <ul className={`material-list${compact ? ' is-compact' : ''}`}>
            {items.map((item) => (
                <li key={item.id}>
                    <span className="material-type" aria-hidden="true">{(item.extension || 'file').slice(0, 4).toUpperCase()}</span>
                    <div className="material-text">
                        <a href={item.url} target="_blank" rel="noopener">{item.title}</a>
                        {!compact && item.description && <p className="muted small">{item.description}</p>}
                        <span className="muted small"><bdi dir="ltr">{item.file_name}</bdi> · {formatSize(item.size)}</span>
                    </div>
                    <a className="btn btn-sm btn-ghost" href={`${item.url}?download=1`} aria-label={t("Download {name}", { name: item.title })}>
                        <Icon name="download" size={16} /> <span className="hide-sm">{t("Download")}</span>
                    </a>
                </li>
            ))}
        </ul>
    );
}

function LectureTimeline({ lectures, courseId, materials = [], openLectureId }) {
    const [playing, setPlaying] = useState(() => (lectures.some((lecture) => lecture.id === openLectureId && lecture.has_video) ? openLectureId : null));
    const [state, setState] = useState(() => Object.fromEntries(lectures.map((lecture) => [lecture.id, {
        done: Boolean(lecture.completed),
        percent: lecture.watched_percent ?? 0,
        resumeAt: lecture.resume_at ?? 0,
    }])));
    const [saving, setSaving] = useState(null);
    const completedCount = Object.values(state).filter((entry) => entry.done).length;

    useEffect(() => {
        // Only when the page opens on a lecture (the "continue" link).
        if (playing) document.getElementById(`lecture-${playing}`)?.scrollIntoView({ behavior: 'smooth', block: 'start' });
        // eslint-disable-next-line react-hooks/exhaustive-deps
    }, []);

    function update(lectureId, changes) {
        setState((current) => ({ ...current, [lectureId]: { ...current[lectureId], ...changes } }));
    }

    async function toggleDone(lectureId) {
        setSaving(lectureId);
        try {
            await ensureCsrf();
            const response = await http.post(`/api/student/lectures/${lectureId}/progress`, { completed: !state[lectureId].done });
            update(lectureId, { done: response.data.data.completed });
        } finally {
            setSaving(null);
        }
    }

    function onReport(lectureId, report) {
        if (!report) return;
        update(lectureId, {
            percent: report.watched_percent,
            resumeAt: report.position_seconds,
            // Watching only ever completes a lecture.
            ...(report.completed ? { done: true } : {}),
        });
    }

    return (
        <>
        <ProgressBar done={completedCount} total={lectures.length} />
        <CourseCertificate courseId={courseId} />
        <ol className="timeline">
            {lectures.map((lecture, index) => {
                const when = formatDateTime(lecture.starts_at);
                const isPlaying = playing === lecture.id;
                const entry = state[lecture.id];
                return (
                    <li key={lecture.id} id={`lecture-${lecture.id}`} className={`timeline-item${entry.done ? " is-done" : ""}`}>
                        <div className="date-tile">
                            {when ? (<><strong>{when.day}</strong><span>{when.month}</span></>) : <strong>{index + 1}</strong>}
                        </div>
                        <div className="timeline-body">
                            <h3>{lecture.title} {entry.done && <span className="done-badge"><Icon name="check" size={14} /> {t("Completed")}</span>}</h3>
                            {lecture.summary && <p>{lecture.summary}</p>}
                            {when && <p className="muted small"><Icon name="clock" size={14} /> {when.weekday}, {when.time}</p>}
                            {lecture.has_video && entry.percent > 0 && (
                                <div className="watch-meter" aria-label={t("{percent}% of the video watched", { percent: entry.percent })}>
                                    <div className="progress-track"><div className="progress-fill" style={{ width: `${entry.percent}%` }} /></div>
                                    <span>{t("{percent}% watched", { percent: entry.percent })}</span>
                                </div>
                            )}
                            <div className="lecture-actions">
                            {lecture.has_video && (
                                <button
                                    type="button"
                                    className="btn btn-sm btn-primary lecture-watch"
                                    onClick={() => setPlaying(isPlaying ? null : lecture.id)}
                                    aria-expanded={isPlaying}
                                >
                                    {isPlaying
                                        ? t("Close video")
                                        : entry.resumeAt > 0
                                            ? t("Resume from {time}", { time: formatClock(entry.resumeAt) })
                                            : t("Watch lecture")}
                                </button>
                            )}
                            {!lecture.has_video && (
                                <button
                                    type="button"
                                    className="btn btn-sm btn-ghost lecture-watch"
                                    onClick={() => toggleDone(lecture.id)}
                                    disabled={saving === lecture.id}
                                    aria-pressed={entry.done}
                                >
                                    {entry.done ? t("Mark as not completed") : t("Mark as completed")}
                                </button>
                            )}
                            </div>
                            {materials.some((material) => material.lecture_id === lecture.id) && (
                                <MaterialList compact items={materials.filter((material) => material.lecture_id === lecture.id)} />
                            )}
                            {lecture.has_video && !entry.done && !isPlaying && (
                                <p className="muted small">{t("Watch at least 90% of the video to complete this lecture.")}</p>
                            )}
                            {isPlaying && <LecturePlayer lectureId={lecture.id} onReport={(report) => onReport(lecture.id, report)} />}
                        </div>
                    </li>
                );
            })}
        </ol>
        </>
    );
}

/** Shown only after the teacher has given the student a certificate. */
function CourseCertificate({ courseId }) {
    const { data } = useResource(`/api/student/courses/${courseId}/certificate`);

    if (!data) return null;

    return (
        <div className="certificate-cta">
            <Icon name="check" size={22} />
            <div>
                <strong>{t("Your teacher gave you a certificate")}</strong>
                <p className="muted small">{t("Your certificate of completion is ready. You can print it or save it as a PDF.")}</p>
            </div>
            <a className="btn btn-primary" href={data.url} target="_blank" rel="noopener">{t("Open certificate")}</a>
        </div>
    );
}

export function ProgressBar({ done, total }) {
    if (!total) return null;
    const percent = Math.round((done / total) * 100);
    return (
        <div className="progress" aria-label={t("{done} of {total} lectures completed", { done, total })}>
            <div className="progress-head"><span>{t("Your progress")}</span><strong>{t("{done} / {total} lectures · {percent}%", { done, total, percent })}</strong></div>
            <div className="progress-track"><div className="progress-fill" style={{ width: `${percent}%` }} /></div>
        </div>
    );
}

/**
 * Asks the API for fresh playback credentials every time it opens. The
 * server checks enrollment first, and a protected video gets a one-time OTP
 * that is watermarked with this student's name and email. While it plays,
 * the watched parts are reported (see watch.js), and it starts where the
 * student stopped last time.
 */
function LecturePlayer({ lectureId, onReport }) {
    const [state, setState] = useState({ loading: true, src: "", type: "", startAt: 0, error: "" });
    const frameRef = useRef(null);
    const reportRef = useRef(onReport);
    reportRef.current = onReport;

    useEffect(() => {
        let active = true;
        http.get(`/api/student/lectures/${lectureId}/playback`)
            .then((response) => {
                if (!active) return;
                const data = response.data.data;
                const startAt = data.resume_at ?? 0;
                const src = data.type === "vdocipher"
                    ? `https://player.vdocipher.com/v2/?otp=${encodeURIComponent(data.otp)}&playbackInfo=${encodeURIComponent(data.playback_info)}`
                    : playerSrc(data.type, data.embed_url, startAt);
                setState({ loading: false, src, type: data.type, startAt, error: "" });
            })
            .catch((error) => {
                if (active) setState({ loading: false, src: "", type: "", startAt: 0, error: errorText(error, t("This video cannot be played right now.")) });
            });

        return () => {
            active = false;
        };
    }, [lectureId]);

    useEffect(() => {
        if (!state.src || !frameRef.current) return undefined;
        return trackPlayer({
            iframe: frameRef.current,
            type: state.type,
            src: state.src,
            lectureId,
            startAt: state.startAt,
            onReport: (report) => reportRef.current?.(report),
        });
    }, [state.src, state.type, state.startAt, lectureId]);

    if (state.loading) return <Loader label={t("Loading video…")} />;
    if (state.error) return <Alert type="error">{state.error}</Alert>;

    return (
        <div className="lecture-player" onContextMenu={(event) => event.preventDefault()}>
            <div className="video-frame">
                <iframe
                    ref={frameRef}
                    src={state.src}
                    title={t("Lecture video")}
                    allow="encrypted-media; fullscreen; autoplay; picture-in-picture"
                    allowFullScreen
                    referrerPolicy="strict-origin-when-cross-origin"
                />
            </div>
            {state.startAt > 0 && (
                <p className="muted small"><Icon name="clock" size={14} /> {t("Continuing from {time}, where you stopped last time.", { time: formatClock(state.startAt) })}</p>
            )}
            {state.type === "vdocipher" && (
                <p className="muted small"><Icon name="shield" size={14} /> {t("This video is protected and watermarked with your account. Please do not record or share it.")}</p>
            )}
        </div>
    );
}
