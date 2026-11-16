import { useEffect, useLayoutEffect, useState } from 'react';
import { lang, setLang, t } from './i18n';
import { Link, NavLink, Outlet, useLocation, useNavigate, useSearchParams } from 'react-router-dom';
import { ensureCsrf, errorText, http } from './api';
import { useAuth } from './auth';
import { Alert, Avatar, Crest, Icon, SCHOOL } from './ui';
import { scrollToTop, useSectionReveal, useSmoothScroll } from './motion';
import { useUnreadMessages } from './chat';

export { Status } from './ui';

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

const links = [
    ['/', t("Home")],
    ['/courses', t("Courses")],
    ['/teachers', t("Teachers")],
    ['/about', t("About")],
    ['/contact', t("Contact")],
];

export function Shell() {
    const { student, logout } = useAuth();
    const location = useLocation();
    const navigate = useNavigate();
    const [menuOpen, setMenuOpen] = useState(false);

    useSmoothScroll();
    useUnreadMessages();

    // Go back to the top whenever the page changes, before the new page's
    // scroll animations measure where they start.
    useLayoutEffect(() => {
        scrollToTop();
    }, [location.pathname]);
    useSectionReveal(location.pathname);

    // Close the mobile menu whenever the page changes.
    useEffect(() => {
        setMenuOpen(false);
    }, [location.pathname]);

    async function signOut() {
        await logout();
        navigate('/');
    }

    return (
        <div className="site">
            <a className="skip-link" href="#content">{t("Skip to content")}</a>

            <div className="utility-bar">
                <div className="container utility-inner">
                    <div className="utility-contact">
                        <span><Icon name="phone" size={14} /> <bdi dir="ltr">{SCHOOL.phone}</bdi></span>
                        <span className="hide-sm"><Icon name="mail" size={14} /> <bdi dir="ltr">{SCHOOL.email}</bdi></span>
                        <span className="hide-sm"><Icon name="clock" size={14} /> {SCHOOL.hours}</span>
                    </div>
                    <div className="utility-links">
                        <button
                            type="button"
                            className="lang-switch"
                            lang={lang === 'ar' ? 'en' : 'ar'}
                            onClick={() => setLang(lang === 'ar' ? 'en' : 'ar')}
                        >
                            {lang === 'ar' ? 'English' : 'العربية'}
                        </button>
                        <span className="hide-sm">{t("Staff:")}</span>
                        <a href="/teacher">{t("Teacher portal")}</a>
                        <a href="/admin">{t("Administration")}</a>
                    </div>
                </div>
            </div>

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
                            {student ? (
                                <>
                                    <NavLink className="nav-student" to="/my-courses">
                                        <Avatar name={student.name} src={student.photo_url} size="sm" />
                                        <span>{t("My courses")}</span>
                                    </NavLink>
                                    <NavLink className="btn btn-ghost btn-sm nav-news" to="/announcements">
                                        <Icon name="mail" size={16} /> {t("News")}
                                        {student.unread_announcements > 0 && (
                                            <span className="nav-badge" aria-label={t("{count} unread", { count: student.unread_announcements })}>
                                                {student.unread_announcements > 9 ? '9+' : student.unread_announcements}
                                            </span>
                                        )}
                                    </NavLink>
                                    <NavLink className="btn btn-ghost btn-sm nav-news" to="/messages">
                                        <Icon name="chat" size={16} /> {t("Messages")}
                                        {student.unread_messages > 0 && (
                                            <span className="nav-badge" aria-label={t("{count} unread", { count: student.unread_messages })}>
                                                {student.unread_messages > 9 ? '9+' : student.unread_messages}
                                            </span>
                                        )}
                                    </NavLink>
                                    <NavLink className="btn btn-ghost btn-sm" to="/profile">
                                        <Icon name="user" size={16} /> {t("Profile")}
                                    </NavLink>
                                    <button className="btn btn-ghost btn-sm" type="button" onClick={signOut}>
                                        <Icon name="logout" size={16} /> {t("Sign out")}
                                    </button>
                                </>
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
                <VerifyEmailBanner />
                <Outlet />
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
                        <h4>{t("Portals")}</h4>
                        <ul>
                            <li><Link to={student ? '/my-courses' : '/login'}>{t("Student portal")}</Link></li>
                            <li><a href="/teacher">{t("Teacher portal")}</a></li>
                            <li><a href="/admin">{t("Administration")}</a></li>
                            {!student && <li><Link to="/register">{t("Create an account")}</Link></li>}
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
