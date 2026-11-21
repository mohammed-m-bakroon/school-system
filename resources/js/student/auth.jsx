import { createContext, useContext, useEffect, useMemo, useState } from 'react';
import { ensureCsrf, http, isNetworkError } from './api';
import { clearSavedData, savedProfile, saveProfile } from './offline';

const AuthContext = createContext(null);

// A phone on Wi-Fi with no internet can hang for a long time; after this the
// site opens with the saved profile instead of waiting.
const ME_TIMEOUT_MS = 8000;

export function AuthProvider({ children }) {
    const [student, setStudent] = useState(null);
    const [ready, setReady] = useState(false);

    useEffect(() => {
        http.get('/api/student/me', { timeout: ME_TIMEOUT_MS, retry: false })
            .then((response) => setStudent(response.data.data))
            .catch((error) => {
                if (isNetworkError(error)) {
                    // No connection: still signed in as far as we know.
                    setStudent(savedProfile());
                } else {
                    // The server says not signed in (or the session ended).
                    setStudent(null);
                    if (savedProfile()) clearSavedData();
                }
            })
            .finally(() => setReady(true));
    }, []);

    // Keep the saved copy in step (name, photo, unread counts).
    useEffect(() => {
        if (ready && student) saveProfile(student);
    }, [ready, student]);

    const value = useMemo(() => ({
        student,
        ready,
        setStudent,
        async login(email, password) {
            await ensureCsrf();
            const response = await http.post('/api/student/login', { email, password });
            // Another student may have used this phone: drop what they left.
            await clearSavedData();
            setStudent(response.data.data);
            return response.data.data;
        },
        async register(payload) {
            await ensureCsrf();
            const response = await http.post('/api/student/register', payload);
            await clearSavedData();
            setStudent(response.data.data);
            return response.data.data;
        },
        /** Throws without a connection: the server must end the session, or the student would still be signed in. */
        async logout() {
            await ensureCsrf();
            await http.post('/api/student/logout');
            await clearSavedData();
            setStudent(null);
        },
    }), [student, ready]);

    return <AuthContext.Provider value={value}>{children}</AuthContext.Provider>;
}

export function useAuth() {
    return useContext(AuthContext);
}
