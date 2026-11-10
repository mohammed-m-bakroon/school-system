import { Navigate, useLocation } from 'react-router-dom';
import { useAuth } from './auth';
import { Loader } from './ui';

export function RequireAuth({ children }) {
    const { student, ready } = useAuth();
    const location = useLocation();

    if (!ready) {
        return <div className="container section"><Loader label="Checking your session…" /></div>;
    }

    if (!student) {
        return <Navigate to="/login" replace state={{ from: location.pathname }} />;
    }

    return children;
}
