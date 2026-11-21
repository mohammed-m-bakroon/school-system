import { StrictMode } from 'react';
import { createRoot } from 'react-dom/client';
// Fonts come from our own server, not Google: one less outside connection
// to wait on, and the files are kept on the phone with the rest of the site.
// Each weight lists its scripts separately, so the browser only downloads
// the Arabic or Latin letters a page actually uses.
import '@fontsource/ibm-plex-sans-arabic/400.css';
import '@fontsource/ibm-plex-sans-arabic/500.css';
import '@fontsource/ibm-plex-sans-arabic/600.css';
import '@fontsource/ibm-plex-sans-arabic/700.css';
import '@fontsource/plus-jakarta-sans/400.css';
import '@fontsource/plus-jakarta-sans/500.css';
import '@fontsource/plus-jakarta-sans/600.css';
import '@fontsource/plus-jakarta-sans/700.css';
import '@fontsource/plus-jakarta-sans/800.css';
import App from './App';
import { registerServiceWorker } from './offline';

createRoot(document.getElementById('root')).render(
    <StrictMode>
        <App />
    </StrictMode>,
);

registerServiceWorker();
