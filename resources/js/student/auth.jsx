import { createContext, useContext, useEffect, useMemo, useState } from 'react';
import { ensureCsrf, http } from './api';

const AuthContext = createContext(null);

export function AuthProvider({ children }) {
    const [student, setStudent] = useState(null);
    const [ready, setReady] = useState(false);

    useEffect(() => {
        http.get('/api/student/me')
            .then((response) => setStudent(response.data.data))
            .catch(() => setStudent(null))
            .finally(() => setReady(true));
    }, []);

    const value = useMemo(() => ({
        student,
        ready,
        setStudent,
        async login(email, password) {
            await ensureCsrf();
            const response = await http.post('/api/student/login', { email, password });
            setStudent(response.data.data);
            return response.data.data;
        },
        async register(payload) {
            await ensureCsrf();
            const response = await http.post('/api/student/register', payload);
            setStudent(response.data.data);
            return response.data.data;
        },
        async logout() {
            await ensureCsrf();
            await http.post('/api/student/logout');
            setStudent(null);
        },
    }), [student, ready]);

    return <AuthContext.Provider value={value}>{children}</AuthContext.Provider>;
}

export function useAuth() {
    return useContext(AuthContext);
}
