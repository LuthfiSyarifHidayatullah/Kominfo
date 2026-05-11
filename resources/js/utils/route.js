import { usePage } from '@inertiajs/vue3';

/**
 * Get a URL from a named route shared via Inertia (no Ziggy required).
 * Supports simple param replacement: route('berita.show', { berita: 'slug' })
 * Falls back to string passed as-is when name is not found.
 */
export function route(name, params = {}) {
    const page = usePage();
    const routes = page.props.routes || {};
    let url = routes[name] ?? name;

    // Append query/path params
    if (params && typeof params === 'object') {
        const query = [];
        for (const [key, value] of Object.entries(params)) {
            if (value === null || value === undefined || value === '') continue;
            // If url already has /{placeholder}, skip; else treat as query string
            if (url.includes(`{${key}}`)) {
                url = url.replace(`{${key}}`, encodeURIComponent(value));
            } else if (key === 'slug' || key === 'berita' || key === 'kategori') {
                // Heuristic: append slug to base url for show pages
                url = url.replace(/\/$/, '') + '/' + encodeURIComponent(value);
            } else {
                query.push(`${encodeURIComponent(key)}=${encodeURIComponent(value)}`);
            }
        }
        if (query.length) {
            url += (url.includes('?') ? '&' : '?') + query.join('&');
        }
    }

    return url;
}

/** Build URL for a berita detail given a slug. */
export function beritaUrl(slug) {
    return `/berita/${encodeURIComponent(slug)}`;
}

/** Build URL for a kategori detail given a slug. */
export function kategoriUrl(slug) {
    return `/kategori/${encodeURIComponent(slug)}`;
}

/** Format date in Indonesian locale. */
export function formatTanggal(date, opts = { day: 'numeric', month: 'long', year: 'numeric' }) {
    if (!date) return '';
    try {
        return new Intl.DateTimeFormat('id-ID', opts).format(new Date(date));
    } catch (e) {
        return date;
    }
}

/** Format relative time (e.g. "2 jam yang lalu") in Indonesian. */
export function formatRelatif(date) {
    if (!date) return '';
    const diffMs = Date.now() - new Date(date).getTime();
    const diffMin = Math.floor(diffMs / 60000);
    if (diffMin < 1) return 'baru saja';
    if (diffMin < 60) return `${diffMin} menit yang lalu`;
    const diffJam = Math.floor(diffMin / 60);
    if (diffJam < 24) return `${diffJam} jam yang lalu`;
    const diffHari = Math.floor(diffJam / 24);
    if (diffHari < 7) return `${diffHari} hari yang lalu`;
    return formatTanggal(date);
}

/** Format number with thousand separator (id-ID). */
export function formatAngka(n) {
    if (n === null || n === undefined) return '0';
    return new Intl.NumberFormat('id-ID').format(n);
}
