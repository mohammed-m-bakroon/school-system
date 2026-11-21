import { useEffect, useLayoutEffect, useRef, useState } from 'react';
import { lang, setLang, t } from './i18n';
import { Link, NavLink, Outlet, useLocation, useNavigate, useSearchParams } from 'react-router-dom';
import { ensureCsrf, errorText, http } from './api';
import { useAuth } from './auth';
import { Alert, Avatar, Crest, Icon, SCHOOL, formatDateTime } from './ui';
import { scrollToTop, useSectionReveal, useSmoothScroll } from './motion';
import { useUnreadMessages } from './unread';
import { showNewerData, startNewPage, useConnection } from './offline';

export { Status } from './ui';

/**
 * Shown while there is no connection, while the page shows an older saved
 * copy because the server was too slow, or when newer data has arrived
 * while the student was typing.
 */
function OfflineBanner() {
    const { offline, savedAt, updateReady } = useConnection();

    if (updateReady) {
        return (
            <div className="container verify-banner">
                <p className="alert alert-info verify-banner-row" role="status">
                    <span>{t("Newer information has arrived.")}</span>
                    <button className="btn btn-ghost-dark btn-sm" type="button" onClick={showNewerData}>{t("Show it")}</button>
                </p>
            </div>
        );
    }

    if (!offline && !savedAt) return null;

    const saved = formatDateTime(savedAt);
    let text;
    if (offline) {
        text = saved
            ? t("No internet connection. Showing what was saved on {day} {month} at {time}.", saved)
            : t("No internet connection. Showing the last saved copy where there is one.");
    } else {
        text = t("The connection is slow. Showing what was saved on {day} {month} at {time}; this page updates by itself when the newer information arrives.", saved);
    }

    return (
        <div className="container verify-banner">
            <p className="alert alert-offline" role="status">
                <Icon name="wifi-off" size={16} />
                {text}
            </p>
        </div>
    );
}

/**
 * Asks signed-in students with an unverified email to verify it (needed to
 * enroll), and reports the result when they come back from the email link
 * (/my-courses?verified=1 or ?verified=invalid).
 */
function VerifyEmailBanner() {
    const { student, setStudent } = useAuth();
    const [params, setParams] = useSearchParams();
    const [note, setNote] = useState({ type: 'info', text: '' });
    const [sending, setSending] = useState(false);
    const verified = params.get('verified');

    useEffect(() => {
        if (!verified) {
            return;
        }

        if (verified === '1') {
            setNote({ type: 'success', text: t("Thank you, your email address is verified.") });
            http.get('/api/student/me').then((response) => setStudent(response.data.data)).catch(() => {});
        } else {
            setNote({ type: 'error', text: t("That verification link is invalid or has expired. Sign in and send yourself a new one.") });
        }

        const next = new URLSearchParams(params);
        next.delete('verified');
        setParams(next, { replace: true });
    }, [verified]);

    async function resend() {
        setSending(true);
        try {
            await ensureCsrf();
            const response = await http.post('/api/student/email/verification-notification');
            setNote({ type: 'success', text: response.data.message });
        } catch (error) {
            setNote({ type: 'error', text: errorText(error, t("Could not send the link. Please try again shortly.")) });
        } finally {
            setSending(false);
        }
    }

    const needsVerification = student && !student.email_verified;

    if (!needsVerification && !note.text) {
        return null;
    }

    return (
        <div className="container verify-banner">
            {needsVerification && (
                <p className="alert alert-info verify-banner-row" role="status">
                    <span>{t("Please verify your email address")} (<strong dir="ltr">{student.email}</strong>) {t("to enroll in courses. Check your inbox for the link.")}</span>
                    <button className="btn btn-ghost-dark" type="button" onClick={resend} disabled={sending}>
                        {sending ? t("Sending…") : t("Resend link")}
                    </button>
                </p>
            )}
            <Alert type={note.type}>{note.text}</Alert>
        </div>
    );
}

/**
 * The signed-in student's menu: avatar and first name, opening a list of
 * their pages. A dot on the avatar means unread news or messages.
 */
function UserMenu({ student, onSignOut }) {
    const [open, setOpen] = useState(false);
    const ref = useRef(null);
    const location = useLocation();
    const unread = (student.unread_announcements ?? 0) + (student.unread_messages ?? 0);
    const firstName = student.name?.split(' ')[0] ?? '';

    useEffect(() => setOpen(false), [location.pathname]);

    useEffect(() => {
        if (!open) return undefined;
        const close = (event) => {
            if (event.type === 'keydown' ? event.key === 'Escape' : !ref.current?.contains(event.target)) setOpen(false);
        };
        document.addEventListener('mousedown', close);
        document.addEventListener('keydown', close);
        return () => {
            document.removeEventListener('mousedown', close);
            document.removeEventListener('keydown', close);
        };
    }, [open]);

    const badge = (count) => count > 0 && (
        <span className="nav-badge" aria-label={t("{count} unread", { count })}>{count > 9 ? '9+' : count}</span>
    );

    return (
        <div className={`user-menu${open ? ' is-open' : ''}`} ref={ref}>
            <button
                type="button"
                className="user-menu-toggle"
                aria-haspopup="true"
                aria-expanded={open}
                onClick={() => setOpen((value) => !value)}
            >
                <span className="user-menu-avatar">
                    <Avatar name={student.name} src={student.photo_url} size="sm" />
                    {unread > 0 && <span className="user-menu-dot" aria-label={t("{count} unread", { count: unread })} />}
                </span>
                <span>{firstName}</span>
                <Icon name="chevron" size={16} className="user-menu-chevron" />
            </button>

            <div className="user-menu-list">
                <div className="user-menu-head">
                    <strong>{student.name}</strong>
                    <bdi dir="ltr">{student.email}</bdi>
                </div>
                <NavLink to="/my-courses"><Icon name="book" size={16} /> {t("My courses")}</NavLink>
                <NavLink to="/grades"><Icon name="chart" size={16} /> {t("My grades")}</NavLink>
                <NavLink to="/announcements"><Icon name="mail" size={16} /> {t("News")} {badge(student.unread_announcements ?? 0)}</NavLink>
                <NavLink to="/messages"><Icon name="chat" size={16} /> {t("Messages")} {badge(student.unread_messages ?? 0)}</NavLink>
                <NavLink to="/profile"><Icon name="user" size={16} /> {t("Profile")}</NavLink>
                <button type="button" className="user-menu-signout" onClick={onSignOut}>
                    <Icon name="logout" size={16} /> {t("Sign out")}
                </button>
            </div>
        </div>
    );
}

const links = [
    ['/', t("Home")],
    ['/courses', t("Courses")],
    ['/teachers', t("Teachers")],
    ['/about', t("About")],
    ['/contact', t("Contact")],
];

export function Shell() {
    const { student, logout } = useAuth();
    const { refreshKey } = useConnection();
    const location = useLocation();
    const navigate = useNavigate();
    const [menuOpen, setMenuOpen] = useState(false);

    useSmoothScroll();
    useUnreadMessages();

    // Go back to the top whenever the page changes, before the new page's
    // scroll animations measure where they start.
    useLayoutEffect(() => {
        scrollToTop();
        startNewPage();
    }, [location.pathname]);
    useSectionReveal(location.pathname);

    // Close the mobile menu whenever the page changes.
    useEffect(() => {
        setMenuOpen(false);
    }, [location.pathname]);

    const [signOutError, setSignOutError] = useState('');

    async function signOut() {
        setSignOutError('');
        try {
            await logout();
            navigate('/');
        } catch (error) {
            setSignOutError(errorText(error, t("Could not sign out. Please try again.")));
        }
    }

    return (
        <div className="site">
            <a className="skip-link" href="#content">{t("Skip to content")}</a>

            <header className="site-header">
                <div className="container header-inner">
                    <Link className="brand" to="/" aria-label={t("{name} home", { name: SCHOOL.name })}>
                        <Crest />
                        <span className="brand-text">
                            <strong>{SCHOOL.shortName}</strong>
                            <small>{t("School")}</small>
                        </span>
                    </Link>

                    <button
                        className="menu-toggle"
                        type="button"
                        aria-expanded={menuOpen}
                        aria-controls="main-nav"
                        onClick={() => setMenuOpen((open) => !open)}
                    >
                        <Icon name={menuOpen ? 'close' : 'menu'} size={24} />
                        <span className="sr-only">{t("Menu")}</span>
                    </button>

                    <nav id="main-nav" className={`main-nav ${menuOpen ? 'is-open' : ''}`} aria-label={t("Main")}>
                        <ul className="nav-links">
                            {links.map(([to, label]) => (
                                <li key={to}><NavLink to={to} end={to === '/'}>{label}</NavLink></li>
                            ))}
                        </ul>

                        <div className="nav-actions">
                            <button
                                type="button"
                                className="btn btn-ghost btn-sm lang-switch"
                                lang={lang === 'ar' ? 'en' : 'ar'}
                                onClick={() => setLang(lang === 'ar' ? 'en' : 'ar')}
                            >
                                <Icon name="globe" size={16} /> {lang === 'ar' ? 'English' : 'العربية'}
                            </button>
                            {student ? (
                                <UserMenu student={student} onSignOut={signOut} />
                            ) : (
                                <>
                                    <NavLink className="btn btn-ghost btn-sm" to="/login">{t("Sign in")}</NavLink>
                                    <NavLink className="btn btn-gold btn-sm" to="/register">{t("Apply now")}</NavLink>
                                </>
                            )}
                        </div>
                    </nav>
                </div>
            </header>

            <main id="content" className="site-main">
                <OfflineBanner />
                {signOutError && <div className="container verify-banner"><Alert type="error">{signOutError}</Alert></div>}
                <VerifyEmailBanner />
                {/* A new key reloads the page's data when newer data arrived late. */}
                <Outlet key={refreshKey} />
            </main>

            <footer className="site-footer">
                <div className="container footer-grid">
                    <div className="footer-brand">
                        <Link className="brand brand-light" to="/">
                            <Crest size={40} />
                            <span className="brand-text">
                                <strong>{SCHOOL.shortName}</strong>
                                <small>{t("School")}</small>
                            </span>
                        </Link>
                        <p>{t("{tagline}. Clear courses, dedicated teachers, and a student portal that keeps every lecture in one place.", { tagline: SCHOOL.tagline })}</p>
                    </div>

                    <div>
                        <h4>{t("Explore")}</h4>
                        <ul>
                            {links.map(([to, label]) => <li key={to}><Link to={to}>{label}</Link></li>)}
                        </ul>
                    </div>

                    <div>
                        <h4>{t("Student portal")}</h4>
                        <ul>
                            {student ? (
                                <>
                                    <li><Link to="/my-courses">{t("My courses")}</Link></li>
                                    <li><Link to="/grades">{t("My grades")}</Link></li>
                                    <li><Link to="/messages">{t("Messages")}</Link></li>
                                    <li><Link to="/profile">{t("Profile")}</Link></li>
                                </>
                            ) : (
                                <>
                                    <li><Link to="/login">{t("Sign in")}</Link></li>
                                    <li><Link to="/register">{t("Create an account")}</Link></li>
                                </>
                            )}
                        </ul>
                    </div>

                    <div>
                        <h4>{t("Contact")}</h4>
                        <ul className="footer-contact">
                            <li><Icon name="pin" size={16} /> {SCHOOL.address}</li>
                            <li><Icon name="phone" size={16} /> <bdi dir="ltr">{SCHOOL.phone}</bdi></li>
                            <li><Icon name="mail" size={16} /> <bdi dir="ltr">{SCHOOL.email}</bdi></li>
                            <li><Icon name="clock" size={16} /> {SCHOOL.hours}</li>
                        </ul>
                    </div>
                </div>
                <div className="footer-bottom">
                    <div className="container footer-bottom-inner">
                        <span>{t("© {year} {name}. All rights reserved.", { year: new Date().getFullYear(), name: SCHOOL.name })}</span>
                        <span>{t("Student data is protected and only visible to you and your school.")}</span>
                    </div>
                </div>
            </footer>
        </div>
    );
}
