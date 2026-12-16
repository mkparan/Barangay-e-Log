<?php
// inc/functions.php
require_once __DIR__ . '/db.php';

/**
 * Build an application URL relative to APP_BASE_URL.
 */
function app_url(string $path = ''): string {
    $base = defined('APP_BASE_URL') ? APP_BASE_URL : '';
    $clean = ltrim($path, '/');
    return $clean === '' ? ($base === '' ? '/' : $base) : $base . '/' . $clean;
}

/**
 * Build a URL under /public.
 */
function public_url(string $path = ''): string {
    $clean = ltrim($path, '/');
    return app_url('public' . ($clean !== '' ? '/' . $clean : ''));
}

/**
 * Build a URL under /admin.
 */
function admin_url(string $path = ''): string {
    $clean = ltrim($path, '/');
    return app_url('admin' . ($clean !== '' ? '/' . $clean : ''));
}

/**
 * Write to audit log
 */
function audit_log($user_identifier, $user_id, $action, $entity = null, $entity_id = null) {
    $db = db_connect();
    $ip = $_SERVER['REMOTE_ADDR'] ?? 'unknown';

    $stmt = $db->prepare("
        INSERT INTO audit_logs (user_identifier, user_id, action, entity, entity_id, ip_address)
        VALUES (?, ?, ?, ?, ?, ?)
    ");

    if ($stmt) {
        $stmt->bind_param('sissis',
            $user_identifier,
            $user_id,
            $action,
            $entity,
            $entity_id,
            $ip
        );
        $stmt->execute();
        $stmt->close();
    }
}

/**
 * Escape HTML safely
 */
function esc($s) {
    return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8');
}

/**
 * Log database errors internally without exposing details to end users.
 */
function log_db_error(string $context, string $internalError): void {
    error_log("[Barangay e-Log] {$context}: {$internalError}");
}

/**
 * Validate and store an uploaded image securely.
 *
 * @return array{ok:bool, filename?:string, error?:string}
 */
function handle_image_upload(array $file, string $destDir, string $prefix, int $maxSizeBytes = 5242880): array {
    if (($file['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) {
        $errCode = $file['error'] ?? UPLOAD_ERR_NO_FILE;
        if ($errCode === UPLOAD_ERR_INI_SIZE || $errCode === UPLOAD_ERR_FORM_SIZE) {
            return ['ok' => false, 'error' => 'File size too large. Maximum size is 5MB.'];
        }
        return ['ok' => false, 'error' => 'File upload failed. Please try again.'];
    }

    if (!is_uploaded_file($file['tmp_name'] ?? '')) {
        return ['ok' => false, 'error' => 'Invalid upload request.'];
    }

    if (($file['size'] ?? 0) <= 0 || $file['size'] > $maxSizeBytes) {
        return ['ok' => false, 'error' => 'File size too large. Maximum size is 5MB.'];
    }

    $allowedMimeToExt = [
        'image/jpeg' => 'jpg',
        'image/png'  => 'png',
        'image/gif'  => 'gif',
        'image/webp' => 'webp',
    ];

    $mime = null;
    if (function_exists('finfo_open')) {
        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        if ($finfo) {
            $mime = finfo_file($finfo, $file['tmp_name']);
            finfo_close($finfo);
        }
    }
    if (!$mime && function_exists('getimagesize')) {
        $info = @getimagesize($file['tmp_name']);
        $mime = $info['mime'] ?? null;
    }

    if (!$mime || !isset($allowedMimeToExt[$mime])) {
        return ['ok' => false, 'error' => 'Invalid file type. Only JPEG, PNG, GIF, and WebP images are allowed.'];
    }

    // Verify image integrity
    if (function_exists('getimagesize') && @getimagesize($file['tmp_name']) === false) {
        return ['ok' => false, 'error' => 'Uploaded file is not a valid image.'];
    }

    $destDir = rtrim($destDir, '/\\') . DIRECTORY_SEPARATOR;
    if (!is_dir($destDir) && !mkdir($destDir, 0755, true)) {
        return ['ok' => false, 'error' => 'Upload directory is not available.'];
    }

    $safePrefix = preg_replace('/[^a-zA-Z0-9_-]/', '', $prefix);
    $ext = $allowedMimeToExt[$mime];
    $filename = $safePrefix . '_' . time() . '_' . bin2hex(random_bytes(6)) . '.' . $ext;
    $targetPath = $destDir . basename($filename);

    if (!move_uploaded_file($file['tmp_name'], $targetPath)) {
        return ['ok' => false, 'error' => 'Failed to save uploaded file.'];
    }

    @chmod($targetPath, 0644);
    return ['ok' => true, 'filename' => $filename];
}
