<?php

/**
 * CEditor Plugin Hooks
 */

const CEDITOR_ASSET_V = '1.0.2';

add_action('board_editor_head', function() {
?>
<link href="/ceditor/asset/css?v=<?= CEDITOR_ASSET_V ?>" rel="stylesheet">
<?php
});

add_action('board_editor', function($initialHtml = '') {
?>
<div id="ceditor-container"><?= $initialHtml ?></div>
<?php
});

add_action('board_editor_scripts', function($csrf_token = '', $boardSlug = '', $options = []) {
    $formId = $options['formId'] ?? 'writeForm';
    $contentId = $options['contentId'] ?? 'content';
    $htmlId = $options['htmlId'] ?? 'html_content';
    $uploadUrl = $options['uploadUrl'] ?? ('/board/upload-image/' . $boardSlug);
    $fileUploadUrl = $options['fileUploadUrl'] ?? ($boardSlug !== '' ? ('/board/upload-file/' . $boardSlug) : '');
    $height = $options['height'] ?? '400px';
    $exposeAs = $options['exposeAs'] ?? null;
?>
<script src="/ceditor/asset/js?v=<?= CEDITOR_ASSET_V ?>"></script>
<script>
(function() {
    const CEDITOR_CSRF = <?= json_encode((string)$csrf_token) ?>;
    const CEDITOR_UPLOAD_URL = <?= json_encode((string)$uploadUrl) ?>;
    const CEDITOR_FILE_UPLOAD_URL = <?= json_encode((string)$fileUploadUrl) ?>;
    const FORM_ID = <?= json_encode((string)$formId) ?>;
    const CONTENT_ID = <?= json_encode((string)$contentId) ?>;
    const HTML_ID = <?= json_encode((string)$htmlId) ?>;
    const EXPOSE_AS = <?= json_encode($exposeAs) ?>;

    CEditor.prototype.uploadImageFile = async function(file) {
        const formData = new FormData();
        formData.append('image', file);
        formData.append('csrf_token', CEDITOR_CSRF);

        try {
            const response = await fetch(CEDITOR_UPLOAD_URL, {
                method: 'POST',
                body: formData
            });
            const result = await response.json();
            if (result.error) {
                alert('Image upload failed: ' + result.error);
                return;
            }
            if (result.url) {
                this.contentArea.focus();
                document.execCommand('insertImage', false, result.url);
            }
        } catch (error) {
            console.error('CEditor upload error:', error);
            alert('Image upload failed');
        }
    };

    window.ceditor = new CEditor('#ceditor-container', {
        placeholder: 'Write your content here...',
        height: <?= json_encode((string)$height) ?>,
        imageUploadUrl: CEDITOR_UPLOAD_URL,
        fileUploadUrl: CEDITOR_FILE_UPLOAD_URL,
        csrfToken: CEDITOR_CSRF
    });

    const editor = window.ceditor;

    if (EXPOSE_AS) {
        window[EXPOSE_AS] = {
            clipboard: {
                dangerouslyPasteHTML: function(html) { editor.setHTML(html); }
            }
        };
    }

    document.querySelectorAll('input[name="editor_mode"]').forEach(radio => {
        radio.addEventListener('change', function() {
            if (this.value === 'html') {
                document.getElementById(HTML_ID).value = editor.getHTML();
                document.getElementById('visual-editor-wrapper').style.display = 'none';
                document.getElementById('html-editor-wrapper').style.display = '';
            } else {
                editor.setHTML(document.getElementById(HTML_ID).value);
                document.getElementById('html-editor-wrapper').style.display = 'none';
                document.getElementById('visual-editor-wrapper').style.display = '';
            }
        });
    });

    const form = document.getElementById(FORM_ID);
    if (form) {
        form.addEventListener('submit', function() {
            const modeRadio = document.querySelector('input[name="editor_mode"]:checked');
            const isHtml = modeRadio && modeRadio.value === 'html';
            const htmlVal = isHtml
                ? document.getElementById(HTML_ID).value
                : editor.getHTML();
            document.getElementById(CONTENT_ID).value = htmlVal;
        });
    }
})();
</script>
<?php
});
