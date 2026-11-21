import axios from 'axios';
import { lang, t } from './i18n';
import { reportNetworkError, reportResponse } from './offline';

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

/*
 * On a weak connection a request often fails once and works a moment
 * later. Reading (GET) is retried by itself, twice, after 1 s and 3 s.
 * Sending (POST and the rest) is never retried here, so nothing is ever
 * sent twice; those forms show a message and the student presses again.
 */
const RETRY_DELAYS_MS = [1000, 3000];

const wait = (ms) => new Promise((resolve) => setTimeout(resolve, ms));

/** True when the request got no answer at all (connection dropped, timed out, offline). */
export function isNetworkError(error) {
    return Boolean(error) && !error.response && error.code !== 'ERR_CANCELED';
}

http.interceptors.response.use(
    (response) => {
        reportResponse(response);
        return response;
    },
    async (error) => {
        const config = error.config;
        if (isNetworkError(error)) {
            const tries = config?.retries ?? 0;
            if (config && config.method === 'get' && config.retry !== false && tries < RETRY_DELAYS_MS.length && navigator.onLine) {
                await wait(RETRY_DELAYS_MS[tries]);
                return http({ ...config, retries: tries + 1 });
            }
            reportNetworkError();
        }
        return Promise.reject(error);
    },
);

export function ensureCsrf() {
    return http.get('/sanctum/csrf-cookie');
}

export function errorText(error, fallback = t('Something went wrong.')) {
    if (isNetworkError(error)) {
        return t("No internet connection. Check your connection and try again.");
    }

    const data = error?.response?.data;

    if (!data) {
        return fallback;
    }

    if (data.errors) {
        return Object.values(data.errors).flat().join(' ');
    }

    return data.message || fallback;
}
