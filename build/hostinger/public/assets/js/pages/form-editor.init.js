/*
Template Name: Shreyu - Responsive Bootstrap 5 Admin Dashboard
Author: CoderThemes
Website: https://coderthemes.com/
Contact: support@coderthemes.com
File: Form Edior init js
*/


// This shared asset is included by several pages. Initialise only the editors
// present on the current page; otherwise Quill throws and stops all following
// page scripts (including project management controls).
document.addEventListener('DOMContentLoaded', function () {
    if (typeof Quill === 'undefined') return;

    const editor = document.querySelector('#snow-editor, #projectForm #proj-description');
    const projectDescription = document.querySelector('#proj-description');
    const hiddenInput = document.getElementById('description');

    let quill = null;
    if (editor) {
        quill = new Quill(editor, {
            theme: 'snow',
            // A real placeholder: shown while empty, gone on the first
            // keystroke, never part of the content. The page used to seed
            // "Add details here..." as an actual heading instead.
            placeholder: editor.dataset.placeholder || '',
            modules: {
                toolbar: [[{ font: [] }, { size: [] }], ['bold', 'italic', 'underline', 'strike'], [{ color: [] }, { background: [] }], [{ script: 'super' }, { script: 'sub' }], [{ header: [false, 1, 2, 3, 4, 5, 6] }, 'blockquote', 'code-block'], [{ list: 'ordered' }, { list: 'bullet' }, { indent: '-1' }, { indent: '+1' }], ['direction', { align: [] }], ['clean']]
            }
        });
    }

    if (projectDescription && projectDescription !== editor) {
        new Quill(projectDescription, { theme: 'snow', readOnly: true });
    }

    const form = editor && hiddenInput ? editor.closest('form') : null;
    if (form && quill) {
        form.addEventListener('submit', function () {
            // An untouched editor reports "<p><br></p>", which is not a
            // description. Save empty as empty.
            hiddenInput.value = quill.getText().trim() === '' ? '' : quill.root.innerHTML;
        });
    }
});
// // Bubble theme
// var quill = new Quill('#bubble-editor', {
//     theme: 'bubble'
// });
