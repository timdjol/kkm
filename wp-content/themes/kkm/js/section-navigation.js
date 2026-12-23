const siteHeader = document.querySelector('.site-header');
const siteHeaderTop = siteHeader?.querySelector('header');

if (siteHeaderTop) {
    function updateHeaderHeight() {
        const upperHeight = siteHeaderTop.offsetHeight;
        document.documentElement.style.setProperty('--site-header-top-height', upperHeight + 'px');
        document.documentElement.style.setProperty('--site-header-height', (siteHeader.offsetHeight - upperHeight) + 'px');
    }

    updateHeaderHeight();
    if (typeof ResizeObserver !== 'undefined') {
        const observer = new ResizeObserver(updateHeaderHeight);
        observer.observe(siteHeader);
        observer.observe(siteHeaderTop);
    }
}
