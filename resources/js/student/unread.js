import { useCallback } from 'react';
import { http } from './api';
import { useAuth } from './auth';
import { useVisiblePolling } from './offline';

/**
 * Unread chat messages, for the badge in the header. Kept apart from
 * chat.jsx so the header does not load the whole chat page.
 */
export function useUnreadMessages() {
    const { student, setStudent } = useAuth();
    const studentId = student?.id;

    const refresh = useCallback(() => {
        http.get('/api/student/chats/unread')
            .then((response) => {
                const unread = response.data.data.unread;
                setStudent((current) => (current && current.unread_messages !== unread ? { ...current, unread_messages: unread } : current));
            })
            .catch(() => {});
    }, [setStudent]);

    useVisiblePolling(refresh, 30000, Boolean(studentId));
}
