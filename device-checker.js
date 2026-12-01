function checkDevice() {
    const isMobile =
        window.matchMedia("(max-width: 767px)").matches ||
        /Android|iPhone|iPod|Mobile/i.test(
            navigator.userAgent
        );

    if (isMobile) {
        window.location.replace(
            "/mobile-blocker.html"
        );
    }
}

checkDevice();