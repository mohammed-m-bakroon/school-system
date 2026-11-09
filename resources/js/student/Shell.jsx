import { Link, NavLink, Outlet } from 'react-router-dom';
import { useAuth } from './auth';

const links = [
    ['/', 'Home'],
    ['/courses', 'Courses'],
    ['/teachers', 'Teachers'],
    ['/about', 'About'],
    ['/contact', 'Contact'],
];

export function Shell() {
    const { student, logout } = useAuth();

    return (
        <div className="page">
            <header className="topbar">
                <Link className="brand" to="/">
                    <span>Northline</span>
                    <small>School</small>
                </Link>
                <nav>
                    {links.map(([to, label]) => (
                        <NavLink key={to} to={to} end={to === '/'}>{label}</NavLink>
                    ))}
                    {student ? (
                        <>
                            <NavLink to="/my-courses">My courses</NavLink>
                            <NavLink to="/profile">Profile</NavLink>
                            <button type="button" onClick={logout}>Sign out</button>
                        </>
                    ) : (
                        <NavLink to="/login">Sign in</NavLink>
                    )}
                </nav>
            </header>
            <main>
                <Outlet />
            </main>
            <footer>
                <p>Northline School</p>
                <p>
                    <a href="/admin">Admin</a>
                    <a href="/teacher">Teacher</a>
                </p>
            </footer>
        </div>
    );
}

export function Status({ value }) {
    return <span className={`status status-${value}`}>{value}</span>;
}
