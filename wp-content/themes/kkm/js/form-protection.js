(() => {
    let active = false;
    const events = ['pointerdown', 'touchstart', 'keydown', 'input', 'click'];

    events.forEach((name) => {
        document.addEventListener(name, (event) => {
            active = active || event.isTrusted;
        }, {capture: true, passive: true});
    });

    // Capture runs before Contact Form 7 collects the form data.
    document.addEventListener('submit', (event) => {
        const token = event.target.querySelector('[name="_kkm_token"]');
        const proof = event.target.querySelector('[name="_kkm_proof"]');
        if (active && token && proof) {
            proof.value = [...token.value.split('.').pop()].reverse().join('');
        }
    }, true);
})();
