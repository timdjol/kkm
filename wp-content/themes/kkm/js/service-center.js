document.querySelectorAll('.kkm-repair-form').forEach((form) => {
    const typeSelect = form.elements.equipment_type;
    const modelSelect = form.elements.equipment_model;
    const emptyModel = modelSelect.options[0].cloneNode(true);
    const modelsByType = new Map(Array.from(modelSelect.querySelectorAll('optgroup'), (group) => [
        group.label,
        Array.from(group.querySelectorAll('option'), (option) => option.cloneNode(true)),
    ]));

    const updateModels = () => {
        const models = modelsByType.get(typeSelect.value) || [];
        modelSelect.replaceChildren(emptyModel.cloneNode(true), ...models);
        modelSelect.disabled = models.length === 0;
    };

    typeSelect.addEventListener('change', updateModels);
    updateModels();
});
