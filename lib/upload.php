<?php
// lib/upload.php — save an uploaded photo safely

function savePhoto(array $file): string
{
    if ($file['error'] !== UPLOAD_ERR_OK) {
        json_out(['ok' => false, 'error' => 'Photo upload failed. Use an image under 5 MB.'], 400);
    }
    if ($file['size'] > 5 * 1024 * 1024) {
        json_out(['ok' => false, 'error' => 'Photo must be under 5 MB.'], 400);
    }

    // check the real file content, not the name the user gave it
    $mime    = (new finfo(FILEINFO_MIME_TYPE))->file($file['tmp_name']);
    $allowed = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'];
    if (!isset($allowed[$mime])) {
        json_out(['ok' => false, 'error' => 'Only JPG, PNG or WEBP photos are allowed.'], 400);
    }

    // random file name, so nobody can guess or overwrite files
    $name = bin2hex(random_bytes(16)) . '.' . $allowed[$mime];
    if (!move_uploaded_file($file['tmp_name'], __DIR__ . '/../uploads/' . $name)) {
        throw new RuntimeException('Could not save the uploaded photo (check uploads/ folder permissions).');
    }
    return 'uploads/' . $name;
}
