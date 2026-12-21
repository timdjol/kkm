window.acf.addFilter('wysiwyg_tinymce_settings', (settings, id, field) => {
    if (!field || field.get('key') !== 'field_kkm_repair_column_content') {
        return settings;
    }

    const originalSetup = settings.setup;
    settings.toolbar1 += ',kkm_repair_table';
    settings.setup = (editor) => {
        if (originalSetup) {
            originalSetup(editor);
        }
        editor.addButton('kkm_repair_table', {
            text: 'Вставить таблицу',
            onclick: () => editor.windowManager.open({
                title: 'Новая таблица',
                body: [
                    { type: 'textbox', name: 'rows', label: 'Строки', value: '3' },
                    { type: 'textbox', name: 'columns', label: 'Столбцы', value: '2' },
                ],
                onsubmit: ({ data }) => {
                    const rows = Math.min(25, Math.max(1, parseInt(data.rows, 10) || 3));
                    const columns = Math.min(10, Math.max(1, parseInt(data.columns, 10) || 2));
                    const heading = '<tr>' + '<th scope="col">Заголовок</th>'.repeat(columns) + '</tr>';
                    const row = '<tr>' + '<td>Текст</td>'.repeat(columns) + '</tr>';
                    editor.insertContent('<table><thead>' + heading + '</thead><tbody>' + row.repeat(rows - 1) + '</tbody></table><p></p>');
                },
            }),
        });
    };

    return settings;
});
