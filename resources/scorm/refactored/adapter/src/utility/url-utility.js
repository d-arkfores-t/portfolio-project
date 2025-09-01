export const formatUrl = (url) => {
    if (!url) {
        return '';
    }

    const formattedUrl = url.toString().split('+').join('%20');

    const decodedUrl = decodeURIComponent(formattedUrl);

    return decodedUrl;
};

export const hasQueryParameter = (name) => {
    const urlParams = new URLSearchParams(window.location.search);
    return urlParams.has(name);
};

export const getQueryParameter = (name) => {
    const urlParams = new URLSearchParams(window.location.search);
    return urlParams.get(name) || null;
};

export function getHostForUrl(url) {
    if (url) {
        const anchor = document.createElement('a');
        anchor.href = url;
        return anchor.hostname;
    }
    return '';
}

export function getDynamicUrl(url) {
    if (url) {
        const urlObject = new URL(url);
        return `//${urlObject.host}${urlObject.pathname}${urlObject.search}${urlObject.hash}`;
    }
    return '';
}

