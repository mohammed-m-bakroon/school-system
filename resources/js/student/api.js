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

/** True when the request got no answer at all (connection dropped, timed out, offline). */
export function isNetworkError(error) {
    return Boolean(error) && !error.response && error.code !== 'ERR_CANCELED';
}

http.interceptors.response.use(
    (response) => {
        reportResponse(response);
        return response;
    },
    (error) => {
        if (isNetworkError(error)) reportNetworkError();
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
