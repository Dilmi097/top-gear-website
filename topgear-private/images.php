<?php
// Saves an uploaded photo safely: checks it really is an image, turns it the right way up,
// shrinks it, strips its hidden data (such as GPS location) and stores it as WebP under a random name.

const TG_MAX_UPLOAD = 12 * 1024 * 1024;

/**
 * @param array  $file    one entry from $_FILES
 * @param string $folder  folder inside the website, such as 'uploads/work'
 * @return string the saved path inside the website, such as 'uploads/work/3f9c….webp'
 * @throws RuntimeException with a message that can be shown to the person uploading
 */
function tg_save_image(array $file, string $folder, int $maxWidth = 1200, int $quality = 80): string {
    $err = $file['error'] ?? UPLOAD_ERR_NO_FILE;
    if ($err === UPLOAD_ERR_INI_SIZE || $err === UPLOAD_ERR_FORM_SIZE) throw new RuntimeException('That photo is too large. Please use one under 12 MB.');
    if ($err !== UPLOAD_ERR_OK || !is_uploaded_file($file['tmp_name'] ?? '')) throw new RuntimeException('The photo did not upload. Please try again.');
    if (filesize($file['tmp_name']) > TG_MAX_UPLOAD) throw new RuntimeException('That photo is too large. Please use one under 12 MB.');

    $mime = (new finfo(FILEINFO_MIME_TYPE))->file($file['tmp_name']);
    $info = @getimagesize($file['tmp_name']);
    $types = ['image/jpeg' => IMAGETYPE_JPEG, 'image/png' => IMAGETYPE_PNG, 'image/webp' => IMAGETYPE_WEBP];
    if (!isset($types[$mime]) || !$info || $info[2] !== $types[$mime]) throw new RuntimeException('Please upload a JPG, PNG or WebP photo.');
    if ($info[0] * $info[1] > 40_000_000) throw new RuntimeException('That photo is too large to process. Please use a smaller one.');

    $src = match ($mime) {
        'image/jpeg' => @imagecreatefromjpeg($file['tmp_name']),
        'image/png' => @imagecreatefrompng($file['tmp_name']),
        'image/webp' => @imagecreatefromwebp($file['tmp_name']),
    };
    if (!$src) throw new RuntimeException('That photo could not be read. Please try another one.');

    // Phone photos are often stored sideways with a note saying which way is up.
    if ($mime === 'image/jpeg' && function_exists('exif_read_data')) {
        $o = (int) (@exif_read_data($file['tmp_name'])['Orientation'] ?? 1);
        $rot = [3 => 180, 6 => -90, 8 => 90][$o] ?? 0;
        if ($rot) { $r = imagerotate($src, $rot, 0); if ($r) { imagedestroy($src); $src = $r; } }
    }

    $w = imagesx($src); $h = imagesy($src);
    if ($w > $maxWidth) {
        $nh = (int) round($h * $maxWidth / $w);
        $dst = imagecreatetruecolor($maxWidth, $nh);
        imagealphablending($dst, false); imagesavealpha($dst, true);
        imagecopyresampled($dst, $src, 0, 0, 0, 0, $maxWidth, $nh, $w, $h);
        imagedestroy($src); $src = $dst;
    }

    $root = rtrim((string) tg_config('site_root', ''), '/\\');
    $dir = $root . '/' . trim($folder, '/');
    if (!is_dir($dir) && !mkdir($dir, 0755, true)) throw new RuntimeException('The upload folder could not be created.');
    $name = bin2hex(random_bytes(16)) . '.webp';
    if (!imagewebp($src, "$dir/$name", $quality)) throw new RuntimeException('The photo could not be saved.');
    imagedestroy($src);
    return trim($folder, '/') . '/' . $name;
}

// Deletes a file saved by tg_save_image. Only ever touches the uploads folder.
function tg_delete_upload(?string $path): void {
    if (!$path || !preg_match('#^uploads/[a-z]+/[a-f0-9]{32}\.webp$#', $path)) return;
    $file = rtrim((string) tg_config('site_root', ''), '/\\') . '/' . $path;
    if (is_file($file)) @unlink($file);
}
