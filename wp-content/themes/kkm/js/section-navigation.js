const siteHeader = document.querySelector('.site-header');

if (siteHeader) {
    function updateHeaderHeight() {
        document.documentElement.style.setProperty('--site-header-height', siteHeader.offsetHeight + 'px');
    }

    updateHeaderHeight();
    if (typeof ResizeObserver !== 'undefined') {
        new ResizeObserver(updateHeaderHeight).observe(siteHeader);
    }
}
