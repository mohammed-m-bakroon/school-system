import { useEffect, useMemo, useRef, useState } from 'react';
import { t } from './i18n';
import { Link, useLocation, useNavigate, useParams, useSearchParams } from 'react-router-dom';
import { errorText, ensureCsrf, http } from './api';
import { useAuth } from './auth';
import { CourseQuizzes } from './quiz';
import { CourseAssignments } from './assignments';
import { PaidEnrollAction } from './enroll';
import { PhotoCropper } from './photo-crop';
import { formatClock, playerSrc, trackPlayer } from './watch';
import BlurText from './bits/BlurText';
import CountUp from './bits/CountUp';
import {
    Alert,
    Avatar,
    Crest,
    CourseCover,
    CourseGrid,
    EmptyState,
    Icon,
    Loader,
    PageHeader,
    SCHOOL,
    Status,
    formatDateTime,
    formatPrice,
} from './ui';

function useResource(url) {
    const [state, setState] = useState({ loading: true, data: null, error: '' });

    useEffect(() => {
        let active = true;
        setState({ loading: true, data: null, error: '' });
        http.get(url)
            .then((response) => {
                if (active) {
                    setState({ loading: false, data: response.data.data, error: '' });
                }
            })
            .catch((error) => {
                if (active) {
                    setState({ loading: false, data: null, error: errorText(error) });
                }
            });

        return () => {
            active = false;
        };
    }, [url]);

    return state;
}

function teacherCount(teachers) {
    if (teachers.length === 0) return t("No teachers");
    if (teachers.length === 1) return t("1 teacher");
    return t("{count} teachers", { count: teachers.length });
}

/* ================================================================== */
/* Home                                                                */
/* ================================================================== */

const features = [
    ['cap', t("Qualified teachers"), t("Every course is led by a dedicated teacher who plans each lecture and follows student progress.")],
    ['calendar', t("Clear schedule"), t("Lecture dates and topics are published in advance, so you always know what comes next.")],
    ['shield', t("Private student portal"), t("Your courses, lectures and profile live in your own secure account.")],
];

export function HomePage() {
    const courses = useResource('/api/courses');
    const teachers = useResource('/api/teachers');
    const courseList = courses.data ?? [];
    const teacherList = teachers.data ?? [];

    const stats = useMemo(() => ([
        [courseList.length, t("Courses")],
        [courseList.filter((course) => course.status === 'active').length, t("Enrolling now")],
        [teacherList.length, t("Teachers")],
        [courseList.reduce((sum, course) => sum + (course.lectures_count ?? 0), 0), t("Lectures")],
    ]), [courseList, teacherList]);

    const featured = [...courseList]
        .sort((a, b) => (a.status === 'active' ? -1 : 0) - (b.status === 'active' ? -1 : 0))
        .slice(0, 3);

    return (
        <>
            <section className="hero">
                <div className="container hero-inner">
                    <div className="hero-copy">
                        <p className="eyebrow eyebrow-light">{t("Admissions open for the current term")}</p>
                        <BlurText
                            as="h1"
                            parts={[
                                { text: `${t("Build a strong future with")} ` },
                                { text: SCHOOL.shortName, className: 'text-gold' },
                                { text: '.' },
                            ]}
                        />
                        <p className="hero-lead">
                            {t("Explore our courses, meet our teachers, and follow every lecture from your own student portal.")}
                        </p>
                        <div className="hero-actions">
                            <Link className="btn btn-gold btn-lg" to="/courses">{t("Browse courses")} <Icon name="arrow" size={18} /></Link>
                            <Link className="btn btn-outline-light btn-lg" to="/register">{t("Apply now")}</Link>
                        </div>
                    </div>

                    <aside className="hero-card" aria-label={t("School at a glance")}>
                        <div className="hero-card-head">
                            <Crest size={40} />
                            <div>
                                <strong>{SCHOOL.name}</strong>
                                <span>{t("At a glance")}</span>
                            </div>
                        </div>
                        <dl className="stat-grid">
                            {stats.map(([value, label]) => (
                                <div key={label}>
                                    <dt>{label}</dt>
                                    <dd>{courses.loading ? '–' : <CountUp to={value} />}</dd>
                                </div>
                            ))}
                        </dl>
                    </aside>
                </div>
            </section>

            <section className="section">
                <div className="container">
                    <div className="feature-grid">
                        {features.map(([, title, text], index) => (
                            <article className="feature" key={title}>
                                <span className="feature-num" aria-hidden="true">{String(index + 1).padStart(2, '0')}</span>
                                <h3>{title}</h3>
                                <p>{text}</p>
                            </article>
                        ))}
                    </div>
                </div>
            </section>

            <section className="section section-tint">
                <div className="container">
                    <div className="section-head">
                        <div>
                            <p className="eyebrow">{t("Our programs")}</p>
                            <h2>{t("Featured courses")}</h2>
                        </div>
                        <Link className="link-arrow" to="/courses">{t("View all courses")} <Icon name="arrow" size={16} /></Link>
                    </div>
                    {courses.loading ? <Loader label={t("Loading courses…")} /> : <CourseGrid courses={featured} />}
                </div>
            </section>

            {teacherList.length > 0 && (
                <section className="section">
                    <div className="container">
                        <div className="section-head">
                            <div>
                                <p className="eyebrow">{t("Faculty")}</p>
                                <h2>{t("Meet our teachers")}</h2>
                            </div>
                            <Link className="link-arrow" to="/teachers">{t("All teachers")} <Icon name="arrow" size={16} /></Link>
                        </div>
                        <div className="teacher-grid">
                            {teacherList.slice(0, 4).map((teacher) => <TeacherCard key={teacher.id} teacher={teacher} />)}
                        </div>
                    </div>
                </section>
            )}

            <section className="cta-band">
                <div className="container cta-inner">
                    <div>
                        <h2>{t("Ready to start learning?")}</h2>
                        <p>{t("Create your free student account and enroll in an open course today.")}</p>
                    </div>
                    <div className="hero-actions">
                        <Link className="btn btn-gold btn-lg" to="/register">{t("Create account")}</Link>
                        <Link className="btn btn-outline-light btn-lg" to="/contact">{t("Talk to us")}</Link>
                    </div>
                </div>
            </section>
        </>
    );
}

/* ================================================================== */
/* About                                                               */
/* ================================================================== */

export function AboutPage() {
    return (
        <>
            <PageHeader
                eyebrow={t("About us")}
                title={t("A school built around clarity")}
                intro={t("We keep learning simple: clear courses, dedicated teachers, and one place for every student to follow their studies.")}
                crumbs={[[null, t("About")]]}
            />
            <section className="section">
                <div className="container about-grid">
                    <article className="prose">
                        <h2>{t("How our school works")}</h2>
                        <p>
                            {t("Our administration team manages courses, teachers and students. Each teacher leads one course, plans its lectures and follows the students enrolled in it.")}
                        </p>
                        <p>
                            {t("Students create their own account, enroll in courses while enrollment is open, and then see the full lecture schedule for every course they joined.")}
                        </p>
                        <h2>{t("Our commitment")}</h2>
                        <ul className="check-list">
                            <li><Icon name="check" size={18} /> {t("Published lecture schedules for every course")}</li>
                            <li><Icon name="check" size={18} /> {t("Teachers who know every student in their course")}</li>
                            <li><Icon name="check" size={18} /> {t("Secure, private accounts for students and staff")}</li>
                            <li><Icon name="check" size={18} /> {t("Quick answers to every message we receive")}</li>
                        </ul>
                    </article>
                    <aside className="info-panel">
                        <h3>{t("Visit or contact us")}</h3>
                        <ul className="contact-list">
                            <li><Icon name="pin" /> <span>{SCHOOL.address}</span></li>
                            <li><Icon name="phone" /> <bdi dir="ltr">{SCHOOL.phone}</bdi></li>
                            <li><Icon name="mail" /> <bdi dir="ltr">{SCHOOL.email}</bdi></li>
                            <li><Icon name="clock" /> <span>{SCHOOL.hours}</span></li>
                        </ul>
                        <Link className="btn btn-primary btn-block" to="/contact">{t("Send us a message")}</Link>
                    </aside>
                </div>
            </section>
        </>
    );
}

/* ================================================================== */
/* Courses                                                             */
/* ================================================================== */

const statusFilters = [
    ['all', t("All courses")],
    ['active', t("Enrolling now")],
    ['soon', t("Starting soon")],
    ['expired', t("Closed")],
];

export function CoursesPage() {
    const { data, loading, error } = useResource('/api/courses');
    const [filter, setFilter] = useState('all');
    const [query, setQuery] = useState('');

    const courses = (data ?? []).filter((course) => {
        const matchesStatus = filter === 'all' || course.status === filter;
        const text = `${course.title} ${course.summary ?? ''}`.toLowerCase();
        return matchesStatus && text.includes(query.trim().toLowerCase());
    });

    return (
        <>
            <PageHeader
                eyebrow={t("Academics")}
                title={t("Our courses")}
                intro={t("Find the right course for you. Enrollment is open for courses marked “Enrolling now”.")}
                crumbs={[[null, t("Courses")]]}
            />
            <section className="section">
                <div className="container">
                    <div className="toolbar">
                        <div className="tabs" role="tablist" aria-label={t("Filter by status")}>
                            {statusFilters.map(([value, label]) => (
                                <button
                                    key={value}
                                    type="button"
                                    role="tab"
                                    aria-selected={filter === value}
                                    className={`tab ${filter === value ? 'is-active' : ''}`}
                                    onClick={() => setFilter(value)}
                                >
                                    {label}
                                </button>
                            ))}
                        </div>
                        <label className="search">
                            <Icon name="search" size={18} />
                            <span className="sr-only">{t("Search courses")}</span>
                            <input type="search" placeholder={t("Search courses…")} value={query} onChange={(event) => setQuery(event.target.value)} />
                        </label>
                    </div>

                    <Alert type="error">{error}</Alert>
                    {loading ? <Loader label={t("Loading courses…")} /> : (
                        <CourseGrid
                            courses={courses}
                            empty={<EmptyState icon="search" title={t("No matching courses")}>{t("Try another filter or search term.")}</EmptyState>}
                        />
                    )}
                </div>
            </section>
        </>
    );
}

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

/* ================================================================== */
/* Teachers                                                            */
/* ================================================================== */

function TeacherCard({ teacher }) {
    return (
        <Link className="teacher-card" to={`/teachers/${teacher.id}`}>
            <Avatar name={teacher.name} src={teacher.photo_url} size="xl" />
            <h3>{teacher.name}</h3>
            <p className="teacher-subject">
                {(teacher.courses ?? []).length > 0 ? teacher.courses.map((course) => course.title).join('، ') : t("Course not assigned")}
            </p>
            {teacher.bio && <p className="muted small clamp-3">{teacher.bio}</p>}
        </Link>
    );
}

export function TeachersPage() {
    const { data, loading, error } = useResource('/api/teachers');

    return (
        <>
            <PageHeader
                eyebrow={t("Faculty")}
                title={t("Our teachers")}
                intro={t("Meet the people who plan every lecture and guide every student in their course.")}
                crumbs={[[null, t("Teachers")]]}
            />
            <section className="section">
                <div className="container">
                    <Alert type="error">{error}</Alert>
                    {loading ? <Loader label={t("Loading teachers…")} /> : (
                        (data ?? []).length === 0
                            ? <EmptyState icon="users" title={t("No teachers listed yet")} />
                            : <div className="teacher-grid">{data.map((teacher) => <TeacherCard key={teacher.id} teacher={teacher} />)}</div>
                    )}
                </div>
            </section>
        </>
    );
}

export function TeacherPage() {
    const { id } = useParams();
    const { data, loading, error } = useResource(`/api/teachers/${id}`);
    const courses = data?.courses ?? [];

    if (loading) {
        return <div className="container section"><Loader label={t("Loading teacher…")} /></div>;
    }

    if (error || !data) {
        return (
            <div className="container section">
                <EmptyState icon="users" title={t("Teacher not found")}>
                    {error || t("This teacher does not exist.")} <Link to="/teachers">{t("Back to teachers")}</Link>
                </EmptyState>
            </div>
        );
    }

    return (
        <>
            <PageHeader eyebrow={t("Faculty")} title={data.name} crumbs={[['/teachers', t("Teachers")], [null, data.name]]} />
            <section className="section">
                <div className="container detail-grid">
                    <div className="detail-main">
                        <article className="panel profile-head">
                            <Avatar name={data.name} src={data.photo_url} size="xxl" />
                            <div>
                                <h2>{data.name}</h2>
                                <p className="teacher-subject">
                                    {courses.length === 1 ? t("{title} teacher", { title: courses[0].title }) : t("Teacher")}
                                </p>
                            </div>
                        </article>
                        <article className="panel">
                            <h2>{t("Biography")}</h2>
                            <p className="lead">{data.bio || t("Biography coming soon.")}</p>
                        </article>
                    </div>
                    {courses.length > 0 && (
                        <aside className="detail-side">
                            <p className="eyebrow">{t("Teaches")}</p>
                            {courses.map((course) => (
                                <div className="enroll-card teaches-card" key={course.id}>
                                    <h3>{course.title}</h3>
                                    <Status value={course.status} />
                                    {course.summary && <p className="muted clamp-3">{course.summary}</p>}
                                    <Link className="btn btn-primary btn-block" to={`/courses/${course.id}`}>{t("View course")}</Link>
                                </div>
                            ))}
                        </aside>
                    )}
                </div>
            </section>
        </>
    );
}

/* ================================================================== */
/* Contact                                                             */
/* ================================================================== */

export function ContactPage() {
    const { data } = useResource('/api/courses');
    const [message, setMessage] = useState({ type: 'info', text: '' });
    const [sending, setSending] = useState(false);
    const [form, setForm] = useState({ name: '', email: '', course_id: '', message: '' });

    function update(event) {
        setForm((current) => ({ ...current, [event.target.name]: event.target.value }));
    }

    async function submit(event) {
        event.preventDefault();
        setMessage({ type: 'info', text: '' });
        setSending(true);
        try {
            await ensureCsrf();
            await http.post('/api/contact', {
                ...form,
                course_id: form.course_id || null,
            });
            setMessage({ type: 'success', text: t("Thank you! Your message has been received. Our team will get back to you soon.") });
            setForm({ name: '', email: '', course_id: '', message: '' });
        } catch (error) {
            setMessage({ type: 'error', text: errorText(error) });
        } finally {
            setSending(false);
        }
    }

    return (
        <>
            <PageHeader
                eyebrow={t("Get in touch")}
                title={t("Contact us")}
                intro={t("Questions about a course, enrollment or fees? Send us a message and our team will reply.")}
                crumbs={[[null, t("Contact")]]}
            />
            <section className="section">
                <div className="container contact-grid">
                    <aside className="contact-cards">
                        {[
                            ['pin', t("Visit us"), SCHOOL.address],
                            ['phone', t("Call us"), SCHOOL.phone],
                            ['mail', t("Email us"), SCHOOL.email],
                            ['clock', t("Office hours"), SCHOOL.hours],
                        ].map(([icon, title, text]) => (
                            <div className="contact-card" key={title}>
                                <span className="feature-icon"><Icon name={icon} /></span>
                                <div>
                                    <strong>{title}</strong>
                                    <bdi>{text}</bdi>
                                </div>
                            </div>
                        ))}
                    </aside>

                    <div className="panel">
                        <h2>{t("Send a message")}</h2>
                        <form className="form" onSubmit={submit}>
                            <div className="form-row">
                                <Field label={t("Full name")}><input name="name" value={form.name} onChange={update} autoComplete="name" required /></Field>
                                <Field label={t("Email address")}><input name="email" type="email" value={form.email} onChange={update} autoComplete="email" required /></Field>
                            </div>
                            <Field label={t("Subject")}>
                                <select name="course_id" value={form.course_id} onChange={update}>
                                    <option value="">{t("General question")}</option>
                                    {(data ?? []).map((course) => <option key={course.id} value={course.id}>{course.title}</option>)}
                                </select>
                            </Field>
                            <Field label={t("Message")} hint={t("At least 10 characters.")}>
                                <textarea name="message" minLength={10} value={form.message} onChange={update} required />
                            </Field>
                            <button className="btn btn-primary btn-lg" type="submit" disabled={sending}>
                                {sending ? t("Sending…") : t("Send message")}
                            </button>
                        </form>
                        <Alert type={message.type}>{message.text}</Alert>
                    </div>
                </div>
            </section>
        </>
    );
}

/* ================================================================== */
/* Authentication                                                      */
/* ================================================================== */

function Field({ label, hint, children }) {
    return (
        <label className="field">
            <span className="field-label">{label}</span>
            {children}
            {hint && <span className="field-hint">{hint}</span>}
        </label>
    );
}

function AuthLayout({ title, subtitle, children, footer }) {
    return (
        <section className="auth">
            <div className="auth-card">
                <aside className="auth-aside">
                    <Crest size={56} />
                    <h2>{SCHOOL.name}</h2>
                    <p>{t("Your student portal: enroll in courses, follow your lecture schedule and manage your profile.")}</p>
                    <ul className="check-list check-list-light">
                        <li><Icon name="check" size={18} /> {t("Enroll in open courses")}</li>
                        <li><Icon name="check" size={18} /> {t("See every lecture date")}</li>
                        <li><Icon name="check" size={18} /> {t("Secure private account")}</li>
                    </ul>
                </aside>
                <div className="auth-body">
                    <h1>{title}</h1>
                    {subtitle && <p className="muted">{subtitle}</p>}
                    {children}
                    {footer && <div className="auth-footer">{footer}</div>}
                </div>
            </div>
        </section>
    );
}

export function LoginPage() {
    const { login } = useAuth();
    const navigate = useNavigate();
    const location = useLocation();
    const [error, setError] = useState('');
    const [busy, setBusy] = useState(false);

    async function submit(event) {
        event.preventDefault();
        const form = new FormData(event.currentTarget);
        setError('');
        setBusy(true);
        try {
            await login(form.get('email'), form.get('password'));
            navigate(location.state?.from || '/my-courses');
        } catch (requestError) {
            setError(errorText(requestError, t("Sign in failed.")));
        } finally {
            setBusy(false);
        }
    }

    return (
        <AuthLayout
            title={t("Welcome back")}
            subtitle={t("Sign in to your student account.")}
            footer={<>{t("New student?")} <Link to="/register">{t("Create an account")}</Link></>}
        >
            <form className="form" onSubmit={submit}>
                <Field label={t("Email address")}><input name="email" type="email" autoComplete="email" required /></Field>
                <Field label={t("Password")}><input name="password" type="password" autoComplete="current-password" required /></Field>
                <div className="form-inline-end"><Link to="/forgot-password">{t("Forgot your password?")}</Link></div>
                <button className="btn btn-primary btn-block btn-lg" type="submit" disabled={busy}>{busy ? t("Signing in…") : t("Sign in")}</button>
            </form>
            <Alert type="error">{error}</Alert>
        </AuthLayout>
    );
}

export function RegisterPage() {
    const { register } = useAuth();
    const navigate = useNavigate();
    const [error, setError] = useState('');
    const [busy, setBusy] = useState(false);

    async function submit(event) {
        event.preventDefault();
        const form = new FormData(event.currentTarget);
        setError('');
        setBusy(true);
        try {
            await register({
                name: form.get('name'),
                email: form.get('email'),
                password: form.get('password'),
                password_confirmation: form.get('password_confirmation'),
            });
            navigate('/my-courses');
        } catch (requestError) {
            setError(errorText(requestError, t("Registration failed.")));
        } finally {
            setBusy(false);
        }
    }

    return (
        <AuthLayout
            title={t("Create your student account")}
            subtitle={t("It only takes a minute.")}
            footer={<>{t("Already have an account?")} <Link to="/login">{t("Sign in")}</Link></>}
        >
            <form className="form" onSubmit={submit}>
                <Field label={t("Full name")}><input name="name" autoComplete="name" required /></Field>
                <Field label={t("Email address")}><input name="email" type="email" autoComplete="email" required /></Field>
                <div className="form-row">
                    <Field label={t("Password")} hint={t("8+ characters with upper & lower case letters and a number.")}>
                        <input name="password" type="password" autoComplete="new-password" required />
                    </Field>
                    <Field label={t("Confirm password")}><input name="password_confirmation" type="password" autoComplete="new-password" required /></Field>
                </div>
                <button className="btn btn-primary btn-block btn-lg" type="submit" disabled={busy}>{busy ? t("Creating account…") : t("Create account")}</button>
            </form>
            <Alert type="error">{error}</Alert>
        </AuthLayout>
    );
}

export function ForgotPasswordPage() {
    const [message, setMessage] = useState('');
    const [error, setError] = useState('');
    const [sending, setSending] = useState(false);

    async function submit(event) {
        event.preventDefault();
        const form = new FormData(event.currentTarget);
        setMessage('');
        setError('');
        setSending(true);
        try {
            await ensureCsrf();
            const response = await http.post('/api/student/forgot-password', { email: form.get('email') });
            setMessage(response.data.message);
        } catch (requestError) {
            setError(errorText(requestError, t("Could not send the reset link.")));
        } finally {
            setSending(false);
        }
    }

    return (
        <AuthLayout
            title={t("Reset your password")}
            subtitle={t("Enter your account email and we will send you a reset link.")}
            footer={<Link to="/login">{t("Back to sign in")}</Link>}
        >
            <form className="form" onSubmit={submit}>
                <Field label={t("Email address")}><input name="email" type="email" autoComplete="email" required /></Field>
                <button className="btn btn-primary btn-block btn-lg" type="submit" disabled={sending}>{sending ? t("Sending…") : t("Send reset link")}</button>
            </form>
            <Alert type="success">{message}</Alert>
            <Alert type="error">{error}</Alert>
        </AuthLayout>
    );
}

export function ResetPasswordPage() {
    const [params] = useSearchParams();
    const [message, setMessage] = useState('');
    const [error, setError] = useState('');
    const token = params.get('token') || '';
    const email = params.get('email') || '';

    async function submit(event) {
        event.preventDefault();
        const form = new FormData(event.currentTarget);
        setMessage('');
        setError('');
        try {
            await ensureCsrf();
            const response = await http.post('/api/student/reset-password', {
                token,
                email: form.get('email'),
                password: form.get('password'),
                password_confirmation: form.get('password_confirmation'),
            });
            setMessage(response.data.message);
        } catch (requestError) {
            setError(errorText(requestError, t("Could not reset the password.")));
        }
    }

    if (!token) {
        return (
            <AuthLayout title={t("Reset your password")} footer={<Link to="/forgot-password">{t("Request a new link")}</Link>}>
                <Alert type="error">{t("This reset link is incomplete. Please request a new one.")}</Alert>
            </AuthLayout>
        );
    }

    return (
        <AuthLayout title={t("Choose a new password")} footer={<Link to="/login">{t("Back to sign in")}</Link>}>
            {message ? (
                <>
                    <Alert type="success">{message}</Alert>
                    <Link className="btn btn-primary btn-block btn-lg" to="/login">{t("Sign in")}</Link>
                </>
            ) : (
                <form className="form" onSubmit={submit}>
                    <Field label={t("Email address")}><input name="email" type="email" defaultValue={email} required /></Field>
                    <Field label={t("New password")} hint={t("8+ characters with upper & lower case letters and a number.")}>
                        <input name="password" type="password" autoComplete="new-password" required />
                    </Field>
                    <Field label={t("Confirm new password")}><input name="password_confirmation" type="password" autoComplete="new-password" required /></Field>
                    <button className="btn btn-primary btn-block btn-lg" type="submit">{t("Reset password")}</button>
                </form>
            )}
            <Alert type="error">{error}</Alert>
        </AuthLayout>
    );
}

/* ================================================================== */
/* Student area                                                        */
/* ================================================================== */

export function MyCoursesPage() {
    const { student } = useAuth();
    const { data, loading, error } = useResource('/api/student/courses');
    const courses = data ?? [];
    const lectureTotal = courses.reduce((sum, course) => sum + (course.lectures_count ?? 0), 0);
    const firstName = student?.name?.split(' ')[0] ?? t("Student");

    return (
        <>
            <section className="dash-header">
                <div className="container dash-header-inner">
                    <div className="dash-welcome">
                        <Avatar name={student?.name} src={student?.photo_url} size="xl" />
                        <div>
                            <p className="eyebrow eyebrow-light">{t("Student portal")}</p>
                            <h1>{t("Welcome back, {name}", { name: firstName })}</h1>
                            <p className="page-intro">{t("Here is everything you are enrolled in this term.")}</p>
                        </div>
                    </div>
                    <dl className="dash-stats">
                        <div><dt>{t("Enrolled courses")}</dt><dd>{loading ? '–' : courses.length}</dd></div>
                        <div><dt>{t("Total lectures")}</dt><dd>{loading ? '–' : lectureTotal}</dd></div>
                        <div><dt>{t("Lectures completed")}</dt><dd>{loading ? '–' : courses.reduce((sum, course) => sum + (course.completed_lectures_count ?? 0), 0)}</dd></div>
                    </dl>
                </div>
            </section>

            <section className="section">
                <div className="container">
                    <ContinueWatching />
                    <div className="section-head">
                        <h2>{t("My courses")}</h2>
                        <Link className="link-arrow" to="/courses">{t("Find more courses")} <Icon name="arrow" size={16} /></Link>
                    </div>
                    <Alert type="error">{error}</Alert>
                    {loading ? <Loader label={t("Loading your courses…")} /> : (
                        <CourseGrid
                            courses={courses}
                            empty={(
                                <EmptyState title={t("You are not enrolled in a course yet")}>
                                    <p>{t("Browse the catalog and enroll in a course that is open for enrollment.")}</p>
                                    <Link className="btn btn-primary" to="/courses">{t("Browse courses")}</Link>
                                </EmptyState>
                            )}
                        />
                    )}
                    <MyCertificates courses={courses} />
                </div>
            </section>
        </>
    );
}

/** The lecture the student was last watching, with a button back to the same second. */
function ContinueWatching() {
    const { data } = useResource('/api/student/continue-watching');

    if (!data) return null;

    return (
        <Link className="continue-card" to={`/courses/${data.course.id}?lecture=${data.lecture.id}`}>
            <span className="continue-icon" aria-hidden="true"><Icon name="clock" size={22} /></span>
            <div className="continue-body">
                <span className="eyebrow">{t("Continue where you left off")}</span>
                <strong>{data.lecture.title}</strong>
                <span className="muted small">{data.course.title}</span>
                <div className="progress-track"><div className="progress-fill" style={{ width: `${data.watched_percent}%` }} /></div>
            </div>
            <span className="btn btn-primary">
                {data.position_seconds > 0 ? t("Resume from {time}", { time: formatClock(data.position_seconds) }) : t("Watch lecture")}
            </span>
        </Link>
    );
}

function MyCertificates({ courses }) {
    const earned = courses.filter((course) => course.certificate_url);

    if (earned.length === 0) return null;

    return (
        <div className="certificates">
            <div className="section-head">
                <h2>{t("My certificates")}</h2>
            </div>
            <ul className="certificate-list">
                {earned.map((course) => (
                    <li key={course.id}>
                        <Icon name="check" size={18} />
                        <span>{course.title}</span>
                        <a className="btn btn-sm btn-ghost" href={course.certificate_url} target="_blank" rel="noopener">{t("Open certificate")}</a>
                    </li>
                ))}
            </ul>
        </div>
    );
}

export function ProfilePage() {
    const { student, setStudent } = useAuth();
    const formRef = useRef(null);
    const fileRef = useRef(null);
    const [message, setMessage] = useState({ type: 'info', text: '' });
    const [saving, setSaving] = useState(false);
    const [rawPhoto, setRawPhoto] = useState(null); // chosen file, being cropped
    const [photo, setPhoto] = useState(null); // cropped file, sent on save
    const photoPreview = useMemo(() => (photo ? URL.createObjectURL(photo) : null), [photo]);

    useEffect(() => () => photoPreview && URL.revokeObjectURL(photoPreview), [photoPreview]);

    function choosePhoto(event) {
        const file = event.target.files?.[0];
        event.target.value = '';
        if (!file) return;
        if (!['image/jpeg', 'image/png', 'image/webp'].includes(file.type)) {
            setMessage({ type: 'error', text: t("Please choose a JPG, PNG or WebP image.") });
            return;
        }
        if (file.size > 15 * 1024 * 1024) {
            setMessage({ type: 'error', text: t("This image is too large. Please choose one under 15 MB.") });
            return;
        }
        setMessage({ type: 'info', text: '' });
        setRawPhoto(file);
    }

    async function submit(event) {
        event.preventDefault();
        const formElement = formRef.current;
        const form = new FormData(formElement);
        if (!form.get('password')) {
            form.delete('password');
            form.delete('password_confirmation');
        }
        if (!form.get('current_password')) {
            form.delete('current_password');
        }
        form.delete('photo');
        if (photo) {
            form.append('photo', photo);
        }
        setMessage({ type: 'info', text: '' });
        setSaving(true);
        try {
            await ensureCsrf();
            const response = await http.post('/api/student/me', form);
            const emailChanged = response.data.data.email !== student.email;
            setStudent(response.data.data);
            setMessage({
                type: 'success',
                text: emailChanged
                    ? t("Your profile has been saved. We sent a verification link to your new email address.")
                    : t("Your profile has been saved."),
            });
            formElement.current_password.value = '';
            formElement.password.value = '';
            formElement.password_confirmation.value = '';
            setPhoto(null);
        } catch (error) {
            setMessage({ type: 'error', text: errorText(error) });
        } finally {
            setSaving(false);
        }
    }

    if (!student) {
        return null;
    }

    return (
        <>
            <PageHeader eyebrow={t("Student portal")} title={t("My profile")} crumbs={[['/my-courses', t("My courses")], [null, t("Profile")]]} />
            <section className="section">
                <div className="container profile-grid">
                    <aside className="panel profile-card">
                        <Avatar name={student.name} src={photoPreview || student.photo_url} size="xxl" />
                        {photoPreview && <p className="small muted">{t("New photo — save changes to keep it.")}</p>}
                        <h2>{student.name}</h2>
                        <p className="muted">{student.email}</p>
                        <Link className="btn btn-ghost-dark btn-block" to="/my-courses">{t("My courses")}</Link>
                    </aside>

                    <form ref={formRef} className="panel form" onSubmit={submit}>
                        <h2>{t("Personal information")}</h2>
                        <div className="form-row">
                            <Field label={t("Full name")}><input name="name" defaultValue={student.name} autoComplete="name" required /></Field>
                            <Field label={t("Email address")}><input name="email" type="email" defaultValue={student.email} autoComplete="email" required /></Field>
                        </div>
                        <div className="form-row">
                            <Field label={t("Phone")}><input name="phone" defaultValue={student.phone || ''} autoComplete="tel" /></Field>
                            <Field label={t("Age")}><input name="age" type="number" min="5" max="100" defaultValue={student.age || ''} /></Field>
                        </div>
                        <div className="form-row">
                            <Field label={t("Address")}><input name="address" defaultValue={student.address || ''} autoComplete="street-address" /></Field>
                            <Field label={t("Gender")}>
                                <select name="gender" defaultValue={student.gender || ''}>
                                    <option value="">{t("Prefer not to say")}</option>
                                    <option value="male">{t("Male")}</option>
                                    <option value="female">{t("Female")}</option>
                                </select>
                            </Field>
                        </div>
                        <div className="field">
                            <span className="field-label">{t("Profile photo")}</span>
                            {rawPhoto ? (
                                <PhotoCropper
                                    file={rawPhoto}
                                    onCancel={() => setRawPhoto(null)}
                                    onDone={(cropped) => {
                                        setPhoto(cropped);
                                        setRawPhoto(null);
                                    }}
                                />
                            ) : (
                                <div className="photo-picker">
                                    <Avatar name={student.name} src={photoPreview || student.photo_url} size="xl" />
                                    <div className="photo-picker-actions">
                                        <button type="button" className="btn btn-ghost btn-sm" onClick={() => fileRef.current?.click()}>
                                            {photoPreview || student.photo_url ? t("Change photo") : t("Upload photo")}
                                        </button>
                                        {photo && (
                                            <>
                                                <button type="button" className="btn btn-ghost btn-sm" onClick={() => setRawPhoto(photo)}>{t("Adjust")}</button>
                                                <button type="button" className="btn btn-ghost btn-sm" onClick={() => setPhoto(null)}>{t("Cancel")}</button>
                                            </>
                                        )}
                                        <span className="field-hint">{t("JPG, PNG or WebP. You can move and zoom the photo before saving.")}</span>
                                    </div>
                                </div>
                            )}
                            <input ref={fileRef} type="file" accept="image/png,image/jpeg,image/webp" onChange={choosePhoto} hidden />
                        </div>

                        <h2 className="form-section-title">{t("Change password")}</h2>
                        <p className="muted small">{t("Leave the new password empty to keep your current one.")}</p>
                        <Field label={t("Current password")} hint={t("Required to change your email address or password.")}>
                            <input name="current_password" type="password" autoComplete="current-password" />
                        </Field>
                        <div className="form-row">
                            <Field label={t("New password")}><input name="password" type="password" autoComplete="new-password" /></Field>
                            <Field label={t("Confirm new password")}><input name="password_confirmation" type="password" autoComplete="new-password" /></Field>
                        </div>

                        <div className="form-actions">
                            <button className="btn btn-primary btn-lg" type="submit" disabled={saving}>{saving ? t("Saving…") : t("Save changes")}</button>
                        </div>
                        <Alert type={message.type}>{message.text}</Alert>
                    </form>
                </div>
            </section>
        </>
    );
}

/* ================================================================== */
/* 404                                                                  */
/* ================================================================== */

export function NotFoundPage() {
    return (
        <section className="section">
            <div className="container">
                <div className="not-found">
                    <p className="not-found-code">404</p>
                    <h1>{t("Page not found")}</h1>
                    <p className="muted">{t("The page you are looking for does not exist or has moved.")}</p>
                    <div className="hero-actions center">
                        <Link className="btn btn-primary btn-lg" to="/">{t("Go to home page")}</Link>
                        <Link className="btn btn-ghost-dark btn-lg" to="/courses">{t("Browse courses")}</Link>
                    </div>
                </div>
            </div>
        </section>
    );
}
