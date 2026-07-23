<!--
    Reusable Image Upload Component
    Params: $field_name, $field_value, $folder, $label
-->
<?php
$_iu_name   = $field_name  ?? 'image_url';
$_iu_val    = $field_value ?? '';
$_iu_folder = $folder      ?? 'general';
$_iu_label  = $label       ?? 'Foto';
$_iu_uid    = 'iu_' . substr(md5($_iu_name . microtime()), 0, 8);
?>
<div class="space-y-2">
    <label class="block text-sm font-semibold text-gray-600"><?= htmlspecialchars($_iu_label) ?></label>

    <!-- Preview -->
    <div id="<?= $_iu_uid ?>_preview" class="<?= $_iu_val ? '' : 'hidden' ?> mb-2">
        <div class="relative inline-block">
            <img id="<?= $_iu_uid ?>_img" src="<?= htmlspecialchars($_iu_val) ?>"
                 class="h-32 w-auto rounded-lg border border-gray-200 object-cover shadow-sm"
                 onerror="this.parentElement.parentElement.classList.add('hidden')">
            <button type="button" onclick="clearImg('<?= $_iu_uid ?>')"
                class="absolute -top-2 -right-2 w-6 h-6 bg-red-500 text-white rounded-full text-xs flex items-center justify-center hover:bg-red-600 shadow">✕</button>
        </div>
    </div>

    <!-- URL input -->
    <div class="flex gap-2">
        <input type="text"
               id="<?= $_iu_uid ?>_url"
               name="<?= htmlspecialchars($_iu_name) ?>"
               value="<?= htmlspecialchars($_iu_val) ?>"
               placeholder="Paste URL gambar atau upload file..."
               oninput="onUrlChange('<?= $_iu_uid ?>')"
               class="flex-1 border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-gray-800">
    </div>

    <!-- Upload area -->
    <div class="border-2 border-dashed border-gray-300 rounded-lg p-4 text-center hover:border-gray-500 transition cursor-pointer"
         onclick="document.getElementById('<?= $_iu_uid ?>_file').click()"
         ondragover="event.preventDefault();this.classList.add('border-blue-500','bg-blue-50')"
         ondragleave="this.classList.remove('border-blue-500','bg-blue-50')"
         ondrop="event.preventDefault();this.classList.remove('border-blue-500','bg-blue-50');handleDrop(event,'<?= $_iu_uid ?>','<?= $_iu_folder ?>')">

        <input type="file" id="<?= $_iu_uid ?>_file" accept="image/jpeg,image/png,image/webp,image/gif"
               class="hidden" onchange="startUpload(this,'<?= $_iu_uid ?>','<?= $_iu_folder ?>')">

        <div id="<?= $_iu_uid ?>_progress" class="hidden">
            <div class="inline-block w-6 h-6 border-2 border-gray-500 border-t-transparent rounded-full animate-spin mb-1"></div>
            <p class="text-sm text-gray-500">Mengupload...</p>
        </div>
        <div id="<?= $_iu_uid ?>_idle">
            <p class="text-3xl mb-1">🖼️</p>
            <p class="text-sm text-gray-500">Klik atau drag & drop foto di sini</p>
            <p class="text-xs text-gray-400 mt-1">JPG, PNG, WebP, GIF · Maks 5MB</p>
        </div>
    </div>

    <div id="<?= $_iu_uid ?>_error" class="hidden text-red-600 text-sm font-medium"></div>
</div>

<script>
(function() {
    // Gunakan IIFE agar tidak polusi global scope
    window.clearImg = window.clearImg || function(uid) {
        document.getElementById(uid + '_url').value = '';
        document.getElementById(uid + '_preview').classList.add('hidden');
    };
    window.onUrlChange = window.onUrlChange || function(uid) {
        const url = document.getElementById(uid + '_url').value.trim();
        const preview = document.getElementById(uid + '_preview');
        const img = document.getElementById(uid + '_img');
        if (url) { img.src = url; preview.classList.remove('hidden'); }
        else { preview.classList.add('hidden'); }
    };
    window.handleDrop = window.handleDrop || function(e, uid, folder) {
        const f = e.dataTransfer.files[0];
        if (f && f.type.startsWith('image/')) doUpload(f, uid, folder);
    };
    window.startUpload = window.startUpload || function(input, uid, folder) {
        if (input.files && input.files[0]) doUpload(input.files[0], uid, folder);
    };
})();

function doUpload(file, uid, folder) {
    const progress = document.getElementById(uid + '_progress');
    const idle     = document.getElementById(uid + '_idle');
    const errEl    = document.getElementById(uid + '_error');

    progress.classList.remove('hidden');
    idle.classList.add('hidden');
    errEl.classList.add('hidden');

    const fd = new FormData();
    fd.append('file', file);
    fd.append('folder', folder);
    fd.append('_token', 'bl_upload_2024');

    fetch('../api/upload.php', { method: 'POST', body: fd })
        .then(r => r.text())
        .then(text => {
            progress.classList.add('hidden');
            idle.classList.remove('hidden');
            try {
                const data = JSON.parse(text);
                if (data.error) {
                    errEl.textContent = '⚠ ' + data.error;
                    errEl.classList.remove('hidden');
                } else if (data.url) {
                    document.getElementById(uid + '_url').value = data.url;
                    document.getElementById(uid + '_img').src = data.url;
                    document.getElementById(uid + '_preview').classList.remove('hidden');
                }
            } catch(e) {
                errEl.textContent = '⚠ Response error: ' + text.substring(0, 100);
                errEl.classList.remove('hidden');
            }
        })
        .catch(err => {
            progress.classList.add('hidden');
            idle.classList.remove('hidden');
            errEl.textContent = '⚠ Upload gagal: ' + err.message;
            errEl.classList.remove('hidden');
        });
}
</script>
