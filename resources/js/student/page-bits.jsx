import { useEffect, useState } from 'react';
import { t } from './i18n';
import { errorText, http } from './api';

// Shared by the pages that are loaded separately (pages.jsx, course-page.jsx,
// profile-page.jsx).
export function useResource(url) {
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

export function teacherCount(teachers) {
    if (teachers.length === 0) return t("No teachers");
    if (teachers.length === 1) return t("1 teacher");
    return t("{count} teachers", { count: teachers.length });
}

export function Field({ label, hint, children }) {
    return (
        <label className="field">
            <span className="field-label">{label}</span>
            {children}
            {hint && <span className="field-hint">{hint}</span>}
        </label>
    );
}
