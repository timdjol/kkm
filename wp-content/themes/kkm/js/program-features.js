document.querySelectorAll('.kkm-program-detail__feature').forEach((card) => {
    const content = card.querySelector('.kkm-program-detail__feature-text');
    const copy = card.querySelector('.kkm-program-detail__feature-copy');
    const button = card.querySelector('.kkm-program-detail__feature-toggle');
    let expanded = false;

    const update = () => {
        const previewHeight = 6 * parseFloat(getComputedStyle(content).lineHeight);
        const overflows = copy.getBoundingClientRect().height > previewHeight + 0.5;

        content.classList.toggle('is-collapsed', overflows && !expanded);
        button.hidden = !overflows;
        button.setAttribute('aria-expanded', String(overflows && expanded));
        button.textContent = expanded ? 'Свернуть' : 'Показать больше';
    };

    button.addEventListener('click', () => {
        expanded = !expanded;
        update();
    });

    content.addEventListener('focusin', (event) => {
        if (content.classList.contains('is-collapsed')
            && event.target.getBoundingClientRect().bottom > content.getBoundingClientRect().bottom) {
            expanded = true;
            update();
        }
    });

    update();
    new ResizeObserver(update).observe(copy);
});
