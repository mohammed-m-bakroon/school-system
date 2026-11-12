import axios from 'axios';
import { lang, t } from './i18n';

export const http = axios.create({
    withCredentials: true,
    headers: {
        Accept: 'application/json',
        'X-Requested-With': 'XMLHttpRequest',
        // The API answers in the site language (validation and error messages).
        'Accept-Language': lang,
    },
    xsrfCookieName: 'XSRF-TOKEN',
    xsrfHeaderName: 'X-XSRF-TOKEN',
});

export function ensureCsrf() {
    return http.get('/sanctum/csrf-cookie');
}

export function errorText(error, fallback = t('Something went wrong.')) {
    const data = error?.response?.data;

    if (!data) {
        return fallback;
    }

    if (data.errors) {
        return Object.values(data.errors).flat().join(' ');
    }

    return data.message || fallback;
}
