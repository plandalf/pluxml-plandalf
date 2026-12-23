(() => {
    const box = document.querySelector('#plx-plandalf');
    const area = document.querySelector('#id_content');
    const type = box.querySelector('[data-field=type]');
    const error = box.querySelector('[role=alert]');
    const refresh = () => {
        for (const row of box.querySelectorAll('[data-for]')) {
            row.hidden = !row.dataset.for.split(' ').includes(type.value);
            row.style.display = row.hidden ? 'none' : '';
        }
        error.hidden = true;
    };
    type.addEventListener('change', refresh);
    refresh();
    box.querySelector('button').addEventListener('click', () => {
        const args = {};
        for (const field of box.querySelectorAll('[data-field]')) {
            if (!field.parentElement.parentElement.hidden && field !== type) {
                args[field.dataset.field] = field.value.trim();
            }
        }
        let slug = args.link;
        if (/^https?:\/\//i.test(slug)) {
            try {
                const url = new URL(slug);
                slug = url.username || url.password ? '' : url.pathname.split('/').filter(Boolean).pop();
            } catch { slug = ''; }
        }
        const valid = value => !!value && /^[a-zA-Z0-9_-]+$/.test(value);
        if ((type.value !== 'timer' && !valid(slug)) || ((args.timer || type.value === 'timer') && !valid(args.timer))) {
            error.hidden = false;
            return;
        }
        error.hidden = true;
        const fields = Object.entries(args).map(([k,v]) => k + '="' + encodeURIComponent(v).replaceAll('-', '%2D') + '"');
        const tag = '<!-- [plandalf-' + type.value + ' ' + fields.join(' ') + '] -->';
        area.setRangeText('\n' + tag + '\n', area.selectionStart, area.selectionEnd, 'end');
        area.dispatchEvent(new Event('input', { bubbles: true }));
        area.focus();
    });
})();
