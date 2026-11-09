import { Navigate, useLocation } from 'react-router-dom';
import { useAuth } from './auth';

export function RequireAuth({ children }) {
    const { student, ready } = useAuth();
    const location = useLocation();

    if (!ready) {
        return <p className="muted">Checking your session…</p>;
    }

    if (!student) {
        return <Navigate to="/login" replace state={{ from: location.pathname }} />;
    }

    return children;
}
