<link href="https://cdn.jsdelivr.net/npm/summernote@0.9.0/dist/summernote-lite.min.css" rel="stylesheet">
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/summernote@0.9.0/dist/summernote-lite.min.js"></script>

<style>
    .note-editor.note-frame {
        border: 1px solid #e2e8f0 !important;
        border-radius: 1rem !important;
        overflow: hidden;
        background: #ffffff;
    }
    .note-editor .note-toolbar {
        background: #f8fafc !important;
        border-bottom: 1px solid #e2e8f0 !important;
        padding: 8px 10px !important;
    }
    .note-editor .note-editable {
        font-family: 'Merriweather', Georgia, serif;
        font-size: 14px;
        line-height: 1.75;
        padding: 18px 22px !important;
        color: #1e293b;
        background: #ffffff;
        min-height: 210px;
    }
    .note-editor .note-editable table {
        border-collapse: collapse;
        width: 100%;
        margin: 12px 0;
    }
    .note-editor .note-editable th,
    .note-editor .note-editable td {
        border: 1px solid #cbd5e1;
        padding: 6px 10px;
    }
    .note-editor .note-editable img {
        max-width: 100%;
        height: auto;
        border-radius: 8px;
        margin: 10px 0;
    }
</style>

<script>
document.addEventListener('DOMContentLoaded', function () {
    if (typeof jQuery === 'undefined' || !jQuery.fn.summernote) return;

    const uploadUrl = @json(route('omc.scientific.upload-image'));
    const csrfToken = @json(csrf_token());

    function uploadEditorImage($editor, file) {
        const formData = new FormData();
        formData.append('image', file);
        formData.append('_token', csrfToken);

        fetch(uploadUrl, {
            method: 'POST',
            body: formData,
            headers: { 'X-Requested-With': 'XMLHttpRequest' }
        })
        .then(res => res.json())
        .then(data => {
            if (data && data.url) {
                $editor.summernote('insertImage', data.url);
            }
        })
        .catch(() => {
            alert('Gagal mengunggah gambar. Pastikan ukuran gambar maksimal 4MB (JPG/PNG/WEBP).');
        });
    }

    jQuery('.yota-word-editor').each(function () {
        const $el = jQuery(this);
        $el.summernote({
            placeholder: $el.attr('placeholder') || 'Tulis atau paste langsung dari Microsoft Word (termasuk tabel & gambar)...',
            tabsize: 2,
            minHeight: 220,
            toolbar: [
                ['history', ['undo', 'redo']],
                ['style', ['style']],
                ['font', ['bold', 'italic', 'underline', 'strikethrough', 'superscript', 'subscript', 'clear']],
                ['fontsize', ['fontsize']],
                ['color', ['color']],
                ['para', ['ul', 'ol', 'paragraph']],
                ['table', ['table']],
                ['insert', ['link', 'picture', 'hr']],
                ['view', ['fullscreen', 'codeview']]
            ],
            popover: {
                image: [
                    ['image', ['resizeFull', 'resizeHalf', 'resizeQuarter', 'resizeNone']],
                    ['float', ['floatLeft', 'floatRight', 'floatNone']],
                    ['remove', ['removeMedia']]
                ]
            },
            styleTags: [
                'p',
                { title: 'Heading 2 (Sub-Bab)', tag: 'h2', className: '', value: 'h2' },
                { title: 'Heading 3', tag: 'h3', className: '', value: 'h3' },
                { title: 'Kutipan / Blockquote', tag: 'blockquote', className: '', value: 'blockquote' }
            ],
            callbacks: {
                onImageUpload: function (files) {
                    for (let i = 0; i < files.length; i++) {
                        uploadEditorImage($el, files[i]);
                    }
                },
                onChange: function (contents) {
                    $el.val(contents);
                }
            }
        });
    });
});
</script>
