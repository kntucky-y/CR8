<?php
// Used by every endpoint that takes an image: orders.php, add_product.php and update_product.php.

// Returns a new file name for an uploaded image, or null when the file is not a JPG, PNG or GIF.
// The type is read from the file's contents and the extension comes from the list below. The browser's
// file name is never used, because a name like a.php or a.php.gif can make the server run the file.
function newImageName($tmp_path) {
    $extensions = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/gif' => 'gif'];

    // getimagesize is always part of PHP; the @ hides its notice about files too short to read.
    $image_info = @getimagesize($tmp_path);
    $extension = $extensions[$image_info['mime'] ?? ''] ?? null;

    if ($extension === null) {
        return null;
    }
    return time() . '_' . bin2hex(random_bytes(8)) . '.' . $extension;
}
