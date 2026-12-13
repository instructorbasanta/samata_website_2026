document.addEventListener('DOMContentLoaded', function () {
    if (typeof ClassicEditor === 'undefined') {
        console.warn('CKEditor failed to load.');
        return;
    }

    // Taller editing area
    var style = document.createElement('style');
    style.textContent =
        '.ck-editor__editable_inline{min-height:220px;max-height:520px}' +
        '.ck-editor__editable_inline p{margin-bottom:.75rem}';
    document.head.appendChild(style);

    document.querySelectorAll('textarea:not(.no-editor)').forEach(function (el) {
        if (el.dataset.ckInit) return;
        el.dataset.ckInit = '1';

        // A hidden required textarea blocks form submit in the browser
        // ("invalid form control is not focusable"). The FormRequest still
        // enforces required on the server.
        el.removeAttribute('required');

        ClassicEditor.create(el, {
            toolbar: [
                'heading', '|',
                'bold', 'italic', 'underline'.replace('underline', 'link'), '|',
                'bulletedList', 'numberedList', 'blockQuote', '|',
                'insertTable', '|',
                'undo', 'redo'
            ],
            placeholder: el.getAttribute('placeholder') || ''
        }).catch(function (error) {
            console.error(error);
        });
    });
});
