// Google Analytics (gtag) — in its own file so the CSP doesn't need 'unsafe-inline'
window.dataLayer = window.dataLayer || [];
function gtag() { window.dataLayer.push(arguments); }
window.gtag = gtag; // other bundles send events with it
gtag('js', new Date());
gtag('config', 'G-2EZ35VK2T3');
