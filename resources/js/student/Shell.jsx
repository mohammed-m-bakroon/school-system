import { useEffect, useState } from 'react';
import { Link, NavLink, Outlet, useLocation, useNavigate, useSearchParams } from 'react-router-dom';
import { ensureCsrf, errorText, http } from './api';
import { useAuth } from './auth';
import { Alert, Avatar, Crest, Icon, SCHOOL } from './ui';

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
            setNote({ type: 'success', text: 'Thank you, your email address is verified.' });
            http.get('/api/student/me').then((response) => setStudent(response.data.data)).catch(() => {});
        } else {
            setNote({ type: 'error', text: 'That verification link is invalid or has expired. Sign in and send yourself a new one.' });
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
            setNote({ type: 'error', text: errorText(error, 'Could not send the link. Please try again shortly.') });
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
                    <span>Please verify your email address (<strong>{student.email}</strong>) to enroll in courses. Check your inbox for the link.</span>
                    <button className="btn btn-ghost-dark" type="button" onClick={resend} disabled={sending}>
                        {sending ? 'Sending…' : 'Resend link'}
                    </button>
                </p>
            )}
            <Alert type={note.type}>{note.text}</Alert>
        </div>
    );
}

const links = [
    ['/', 'Home'],
    ['/courses', 'Courses'],
    ['/teachers', 'Teachers'],
    ['/about', 'About'],
    ['/contact', 'Contact'],
];

export function Shell() {
    const { student, logout } = useAuth();
    const location = useLocation();
    const navigate = useNavigate();
    const [menuOpen, setMenuOpen] = useState(false);

    // Close the mobile menu and go back to the top whenever the page changes.
    useEffect(() => {
        setMenuOpen(false);
        window.scrollTo({ top: 0 });
    }, [location.pathname]);

    async function signOut() {
        await logout();
        navigate('/');
    }

    return (
        <div className="site">
            <a className="skip-link" href="#content">Skip to content</a>

            <div className="utility-bar">
                <div className="container utility-inner">
                    <div className="utility-contact">
                        <span><Icon name="phone" size={14} /> {SCHOOL.phone}</span>
                        <span className="hide-sm"><Icon name="mail" size={14} /> {SCHOOL.email}</span>
                        <span className="hide-sm"><Icon name="clock" size={14} /> {SCHOOL.hours}</span>
                    </div>
                    <div className="utility-links">
                        <span className="hide-sm">Staff:</span>
                        <a href="/teacher">Teacher portal</a>
                        <a href="/admin">Administration</a>
                    </div>
                </div>
            </div>

            <header className="site-header">
                <div className="container header-inner">
                    <Link className="brand" to="/" aria-label={`${SCHOOL.name} home`}>
                        <Crest />
                        <span className="brand-text">
                            <strong>{SCHOOL.shortName}</strong>
                            <small>School</small>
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
                        <span className="sr-only">Menu</span>
                    </button>

                    <nav id="main-nav" className={`main-nav ${menuOpen ? 'is-open' : ''}`} aria-label="Main">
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
                                        <span>My courses</span>
                                    </NavLink>
                                    <NavLink className="btn btn-ghost btn-sm nav-news" to="/announcements">
                                        <Icon name="mail" size={16} /> News
                                        {student.unread_announcements > 0 && (
                                            <span className="nav-badge" aria-label={`${student.unread_announcements} unread`}>
                                                {student.unread_announcements > 9 ? '9+' : student.unread_announcements}
                                            </span>
                                        )}
                                    </NavLink>
                                    <NavLink className="btn btn-ghost btn-sm" to="/profile">
                                        <Icon name="user" size={16} /> Profile
                                    </NavLink>
                                    <button className="btn btn-ghost btn-sm" type="button" onClick={signOut}>
                                        <Icon name="logout" size={16} /> Sign out
                                    </button>
                                </>
                            ) : (
                                <>
                                    <NavLink className="btn btn-ghost btn-sm" to="/login">Sign in</NavLink>
                                    <NavLink className="btn btn-gold btn-sm" to="/register">Apply now</NavLink>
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
                                <small>School</small>
                            </span>
                        </Link>
                        <p>{SCHOOL.tagline}. Clear courses, dedicated teachers, and a student portal that keeps every lecture in one place.</p>
                    </div>

                    <div>
                        <h4>Explore</h4>
                        <ul>
                            {links.map(([to, label]) => <li key={to}><Link to={to}>{label}</Link></li>)}
                        </ul>
                    </div>

                    <div>
                        <h4>Portals</h4>
                        <ul>
                            <li><Link to={student ? '/my-courses' : '/login'}>Student portal</Link></li>
                            <li><a href="/teacher">Teacher portal</a></li>
                            <li><a href="/admin">Administration</a></li>
                            {!student && <li><Link to="/register">Create an account</Link></li>}
                        </ul>
                    </div>

                    <div>
                        <h4>Contact</h4>
                        <ul className="footer-contact">
                            <li><Icon name="pin" size={16} /> {SCHOOL.address}</li>
                            <li><Icon name="phone" size={16} /> {SCHOOL.phone}</li>
                            <li><Icon name="mail" size={16} /> {SCHOOL.email}</li>
                            <li><Icon name="clock" size={16} /> {SCHOOL.hours}</li>
                        </ul>
                    </div>
                </div>
                <div className="footer-bottom">
                    <div className="container footer-bottom-inner">
                        <span>© {new Date().getFullYear()} {SCHOOL.name}. All rights reserved.</span>
                        <span>Student data is protected and only visible to you and your school.</span>
                    </div>
                </div>
            </footer>
        </div>
    );
}
