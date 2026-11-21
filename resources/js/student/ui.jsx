import { useEffect, useState } from 'react';
import { Link } from 'react-router-dom';
import { locale, t } from './i18n';

/* ------------------------------------------------------------------ */
/* School details shown across the site. Change them here in one place. */
/* ------------------------------------------------------------------ */

export const SCHOOL = {
    name: t("Northline School"),
    shortName: t("Northline"),
    tagline: t("Learning with clarity since 1998"),
    phone: '+1 (555) 010-0100',
    email: 'info@northline.school',
    address: t("12 College Road, Main Campus"),
    hours: t("Sun – Thu, 8:00 – 16:00"),
};

/** Currency symbol used for course fees. */
export const CURRENCY = '$';

export function formatPrice(value) {
    const amount = Number(value ?? 0);
    return amount === 0 ? t("Free") : `${CURRENCY}${amount.toLocaleString('en')}`;
}

export function formatDateTime(value) {
    if (!value) return null;
    const date = new Date(value);
    return {
        day: date.toLocaleDateString(locale, { day: '2-digit' }),
        month: date.toLocaleDateString(locale, { month: 'short' }),
        weekday: date.toLocaleDateString(locale, { weekday: 'long' }),
        time: date.toLocaleTimeString(locale, { hour: '2-digit', minute: '2-digit' }),
        full: date.toLocaleString(locale, { dateStyle: 'medium', timeStyle: 'short' }),
    };
}

/* ------------------------------------------------------------------ */
/* Icons (inline SVG, inherit currentColor)                            */
/* ------------------------------------------------------------------ */

const paths = {
    book: 'M4 19.5A2.5 2.5 0 0 1 6.5 17H20M4 19.5A2.5 2.5 0 0 0 6.5 22H20V2H6.5A2.5 2.5 0 0 0 4 4.5v15Z',
    users: 'M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2M9 11a4 4 0 1 0 0-8 4 4 0 0 0 0 8Zm14 10v-2a4 4 0 0 0-3-3.87M16 3.13a4 4 0 0 1 0 7.75',
    clock: 'M12 22a10 10 0 1 0 0-20 10 10 0 0 0 0 20Zm0-14v4l3 2',
    calendar: 'M8 2v4M16 2v4M3 10h18M5 4h14a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2Z',
    mail: 'M4 4h16a2 2 0 0 1 2 2v12a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2Zm18 2-10 7L2 6',
    phone: 'M22 16.92v3a2 2 0 0 1-2.18 2 19.8 19.8 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6A19.8 19.8 0 0 1 2.12 4.18 2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72c.13.96.36 1.9.7 2.81a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45c.9.34 1.85.57 2.81.7A2 2 0 0 1 22 16.92Z',
    pin: 'M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Zm-8 3a3 3 0 1 0 0-6 3 3 0 0 0 0 6Z',
    shield: 'M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10Zm-3-10 2 2 4-4',
    arrow: 'M5 12h14M12 5l7 7-7 7',
    search: 'M11 19a8 8 0 1 0 0-16 8 8 0 0 0 0 16Zm10 2-4.35-4.35',
    menu: 'M3 6h18M3 12h18M3 18h18',
    close: 'M18 6 6 18M6 6l12 12',
    cap: 'M22 10 12 5 2 10l10 5 10-5Zm-16 2v5c3 2 9 2 12 0v-5',
    check: 'M20 6 9 17l-5-5',
    lock: 'M5 11h14v10H5V11Zm3 0V7a4 4 0 0 1 8 0v4',
    user: 'M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2m8-10a4 4 0 1 0 0-8 4 4 0 0 0 0 8Z',
    logout: 'M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4M16 17l5-5-5-5M21 12H9',
    chart: 'M3 3v18h18M7 15l4-4 3 3 5-6',
    chat: 'M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2v10Z',
    send: 'M22 2 11 13M22 2l-7 20-4-9-9-4 20-7Z',
    'wifi-off': 'M2 2l20 20M8.5 16.5a5 5 0 0 1 7 0M2 8.82a15 15 0 0 1 4.17-2.65M10.66 5c4.01-.36 8.14.9 11.34 3.76M16.85 11.25a10 10 0 0 1 2.22 1.68M5 13a10 10 0 0 1 5.24-2.76M12 20h.01',
    globe: 'M12 22a10 10 0 1 0 0-20 10 10 0 0 0 0 20ZM2 12h20M12 2a15 15 0 0 1 0 20M12 2a15 15 0 0 0 0 20',
    chevron: 'm6 9 6 6 6-6',
    download: 'M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4M7 10l5 5 5-5M12 15V3',
};

export function Icon({ name, size = 20, className = '' }) {
    return (
        <svg
            className={`icon icon-${name} ${className}`}
            width={size}
            height={size}
            viewBox="0 0 24 24"
            fill="none"
            stroke="currentColor"
            strokeWidth="1.8"
            strokeLinecap="round"
            strokeLinejoin="round"
            aria-hidden="true"
        >
            <path d={paths[name]} />
        </svg>
    );
}

/** School crest used as the logo. */
export function Crest({ size = 44 }) {
    return (
        <svg className="crest" width={size} height={size} viewBox="0 0 48 48" aria-hidden="true">
            <path d='M24 3 6 9v14c0 11 8 19 18 22 10-3 18-11 18-22V9L24 3Z' fill="var(--navy)" stroke="var(--gold)" strokeWidth="2" />
            <path d='M14 19 24 14l10 5-10 5-10-5Z' fill="var(--gold)" />
            <path d='M18 22v5c3 2.5 9 2.5 12 0v-5' fill="none" stroke="var(--gold)" strokeWidth="2" strokeLinecap="round" />
            <path d='M34 19v7' stroke="var(--gold)" strokeWidth="2" strokeLinecap="round" />
        </svg>
    );
}

/* ------------------------------------------------------------------ */
/* Small building blocks                                               */
/* ------------------------------------------------------------------ */

const statusText = { active: t("Enrolling now"), soon: t("Starting soon"), expired: t("Closed") };

/** Course status badge. Uses one wording everywhere (matches the course filter tabs). */
export function Status({ value }) {
    const text = statusText[value] || value;
    return <span className={`badge badge-${value}`}>{text}</span>;
}

export function Avatar({ name = '', src, size = 'md' }) {
    // If the photo cannot load (deleted file, broken link), show initials instead.
    const [failed, setFailed] = useState(false);
    useEffect(() => setFailed(false), [src]);

    const initials = name
        .split(' ')
        .filter(Boolean)
        .slice(0, 2)
        .map((part) => part[0]?.toUpperCase())
        .join('');

    return src && !failed
        ? <img className={`avatar avatar-${size}`} src={src} alt="" loading="lazy" decoding="async" onError={() => setFailed(true)} />
        : <span className={`avatar avatar-${size}`} aria-hidden="true">{initials || '?'}</span>;
}

export function PageHeader({ eyebrow, title, intro, crumbs = [] }) {
    return (
        <section className="page-header">
            <div className="container">
                <nav className="crumbs" aria-label={t("Breadcrumb")}>
                    <Link to="/">{t("Home")}</Link>
                    {crumbs.map(([to, label]) => (
                        <span key={label}>
                            <span className="crumb-sep">/</span>
                            {to ? <Link to={to}>{label}</Link> : <span aria-current="page">{label}</span>}
                        </span>
                    ))}
                </nav>
                {eyebrow && <p className="eyebrow eyebrow-light">{eyebrow}</p>}
                <h1>{title}</h1>
                {intro && <p className="page-intro">{intro}</p>}
            </div>
        </section>
    );
}

export function Loader({ label = t("Loading…") }) {
    return (
        <div className="loader" role="status">
            <span className="spinner" aria-hidden="true" />
            <span>{label}</span>
        </div>
    );
}

export function EmptyState({ icon = 'book', title, children }) {
    return (
        <div className="empty">
            <span className="empty-icon"><Icon name={icon} size={28} /></span>
            <h3>{title}</h3>
            {children && <div className="muted">{children}</div>}
        </div>
    );
}

export function Alert({ type = 'info', children }) {
    if (!children) return null;
    return <p className={`alert alert-${type}`} role={type === 'error' ? 'alert' : 'status'}>{children}</p>;
}

/* ------------------------------------------------------------------ */
/* Course card                                                          */
/* ------------------------------------------------------------------ */

const coverTones = ['tone-navy', 'tone-teal', 'tone-plum', 'tone-amber'];

export function CourseCover({ course, className = '' }) {
    if (course.photo_url) {
        return <img className={`cover ${className}`} src={course.photo_url} alt="" loading="lazy" decoding="async" />;
    }

    return (
        <div className={`cover cover-placeholder ${coverTones[course.id % coverTones.length]} ${className}`} aria-hidden="true">
            <span>{course.title?.[0] ?? '?'}</span>
        </div>
    );
}

export function CourseCard({ course }) {
    const teacher = course.teachers?.[0];

    return (
        <Link className="course-card" to={`/courses/${course.id}`}>
            <div className="course-card-media">
                <CourseCover course={course} />
                <Status value={course.status} />
            </div>
            <div className="course-card-body">
                <h3>{course.title}</h3>
                <p className="clamp-2">{course.summary || t("Course details will be published soon.")}</p>
                <div className="course-card-meta">
                    <span><Icon name="book" size={16} /> {t("{count} lectures", { count: course.lectures_count ?? 0 })}</span>
                    <strong className="price">{formatPrice(course.price)}</strong>
                </div>
                {course.completed_lectures_count !== undefined && course.lectures_count > 0 && (
                    <div className="progress progress-sm" aria-label={t("{done} of {total} lectures completed", { done: course.completed_lectures_count, total: course.lectures_count })}>
                        <div className="progress-head">
                            <span>{t("Progress")}</span>
                            <strong>{Math.round((course.completed_lectures_count / course.lectures_count) * 100)}%</strong>
                        </div>
                        <div className="progress-track">
                            <div className="progress-fill" style={{ width: `${Math.round((course.completed_lectures_count / course.lectures_count) * 100)}%` }} />
                        </div>
                    </div>
                )}
            </div>
            <div className="course-card-foot">
                {teacher ? (
                    <span className="teacher-chip">
                        <Avatar name={teacher.name} src={teacher.photo_url} size="sm" />
                        {teacher.name}
                    </span>
                ) : (
                    <span className="muted small">{t("Teacher to be announced")}</span>
                )}
                <span className="link-arrow">{t("Details")} <Icon name="arrow" size={16} /></span>
            </div>
        </Link>
    );
}

export function CourseGrid({ courses, empty }) {
    if (courses.length === 0) {
        return empty ?? <EmptyState title={t("No courses yet")}>{t("New courses will appear here as soon as they are published.")}</EmptyState>;
    }

    return (
        <div className="card-grid">
            {courses.map((course) => <CourseCard key={course.id} course={course} />)}
        </div>
    );
}
