import { AR } from './lang/ar';

/**
 * Site language. Arabic is the default; a student can switch to English.
 * The choice is remembered in this browser, and switching reloads the page
 * so every text (including constants built at load time) is in one language.
 */
const STORAGE_KEY = 'site-lang';

function initialLang() {
    try {
        const saved = localStorage.getItem(STORAGE_KEY);
        if (saved === 'ar' || saved === 'en') return saved;
    } catch {
        // Storage blocked (private mode): fall through to the default.
    }
    return 'ar';
}

export const lang = initialLang();
export const isRtl = lang === 'ar';

/** Locale for dates and numbers: Arabic text with Latin digits, as used in Palestine. */
export const locale = lang === 'ar' ? 'ar-u-nu-latn' : 'en';

document.documentElement.lang = lang;
document.documentElement.dir = isRtl ? 'rtl' : 'ltr';

/**
 * Translates an English UI text. `{name}` placeholders are filled from vars.
 * Unknown texts are shown as they are (in English), never as a blank.
 */
export function t(text, vars) {
    let out = lang === 'ar' ? (AR[text] ?? text) : text;
    if (vars) {
        for (const [key, value] of Object.entries(vars)) {
            out = out.split(`{${key}}`).join(String(value));
        }
    }
    return out;
}

export function setLang(next) {
    try {
        localStorage.setItem(STORAGE_KEY, next);
    } catch {
        // ignore
    }
    window.location.reload();
}
