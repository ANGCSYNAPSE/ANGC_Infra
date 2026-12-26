<?php
$uploadBytes = static function (string $value): int {
    $value = trim($value);
    $number = (float) $value;
    $unit = strtolower(substr($value, -1));
    return (int) ($number * (['g' => 1073741824, 'm' => 1048576, 'k' => 1024][$unit] ?? 1));
};
?>
<script src="<?= base_url('assets/js/admin-user-upload.js') ?>"></script>
<script>
window.adminUserUploadLimits = <?= json_encode(['file' => $uploadBytes(ini_get('upload_max_filesize')), 'post' => $uploadBytes(ini_get('post_max_size'))]) ?>;
</script>
