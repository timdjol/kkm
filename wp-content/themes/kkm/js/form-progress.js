(() => {
    const active = new Map();

    const stop = (form) => {
        const state = active.get(form);
        if (!state) {
            return;
        }
        clearTimeout(state.timer);
        state.button.classList.remove('kkm-sending');
        state.button.disabled = false;
        state.button[state.property] = state.label;
        state.note.remove();
        active.delete(form);
    };

    const start = (form) => {
        const button = form.querySelector('button[type="submit"], input[type="submit"]');
        if (!button || active.has(form)) {
            return;
        }
        const property = button.tagName === 'INPUT' ? 'value' : 'textContent';
        const note = document.createElement('p');
        note.className = 'kkm-sending-note';
        note.setAttribute('role', 'status');
        active.set(form, {
            button,
            property,
            note,
            label: button[property],
            // Give the button back if the server never answers.
            timer: setTimeout(() => stop(form), 60000),
        });
        button[property] = 'Отправляем…';
        button.classList.add('kkm-sending');
        button.disabled = true;
        button.after(note);
        note.textContent = 'Это займёт 10–15 секунд. Не закрывайте страницу.';
    };

    document.addEventListener('submit', (event) => {
        if (event.target.matches('.kkm-offer-dialog__form')) {
            start(event.target);
        }
    });

    document.addEventListener('wpcf7statuschanged', (event) => {
        if (event.detail.status === 'submitting') {
            start(event.target);
        } else {
            stop(event.target);
        }
    });

    // Returning with the Back button can restore the page in its sending state.
    window.addEventListener('pageshow', (event) => {
        if (event.persisted) {
            [...active.keys()].forEach(stop);
        }
    });
})();
