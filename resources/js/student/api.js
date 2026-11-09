import axios from 'axios';

export const http = axios.create({
    withCredentials: true,
    headers: {
        Accept: 'application/json',
        'X-Requested-With': 'XMLHttpRequest',
    },
    xsrfCookieName: 'XSRF-TOKEN',
    xsrfHeaderName: 'X-XSRF-TOKEN',
});

export function ensureCsrf() {
    return http.get('/sanctum/csrf-cookie');
}

export function errorText(error, fallback = 'Something went wrong.') {
    const data = error?.response?.data;

    if (!data) {
        return fallback;
    }

    if (data.errors) {
        return Object.values(data.errors).flat().join(' ');
    }

    return data.message || fallback;
}
