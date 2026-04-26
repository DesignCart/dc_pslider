<?php
/**
 * DC Filemanager API (list + upload).
 * Security:
 * - only logged-in back office employee
 * - valid AdminModules token required
 */
header('Content-Type: application/json; charset=utf-8');

if (!defined('_PS_VERSION_')) {
    $configPath = dirname(__DIR__, 3) . '/config/config.inc.php';
    if (!file_exists($configPath)) {
        http_response_code(403);
        echo json_encode(['ok' => false, 'error' => 'PrestaShop bootstrap error']);
        exit;
    }
    require_once $configPath;
}

function dcCmJsonOut($data, $statusCode = 200)
{
    http_response_code((int) $statusCode);
    echo json_encode($data, JSON_UNESCAPED_UNICODE);
}

function dcCmCheckAuth()
{
    $context = Context::getContext();
    if (!$context || !isset($context->employee) || !(int) $context->employee->id) {
        dcCmJsonOut(['ok' => false, 'error' => 'Unauthorized'], 403);
        exit;
    }
    if ((int) $context->employee->id_profile !== 1) {
        dcCmJsonOut(['ok' => false, 'error' => 'Admin only'], 403);
        exit;
    }

    $employeeId = (int) $context->employee->id;
    $fmToken = (string) Tools::getValue('fm_token');
    $expectedFmToken = hash_hmac('sha256', 'dc_pslider_filemanager|' . $employeeId, _COOKIE_KEY_);
    if ($fmToken !== '' && hash_equals($expectedFmToken, $fmToken)) {
        return;
    }

    // Fallback dla starszych linków opartych o token AdminModules.
    $token = (string) Tools::getValue('token');
    if ($token === '' || !hash_equals(Tools::getAdminTokenLite('AdminModules'), $token)) {
        dcCmJsonOut(['ok' => false, 'error' => 'Invalid token'], 403);
        exit;
    }
}

function dcCmSafePath($base, $sub)
{
    $sub = trim((string) $sub, '/');
    $sub = str_replace(['../', '..\\'], '', $sub);
    if ($sub !== '' && preg_match('#\.\.#', $sub)) {
        return null;
    }
    $path = $sub === '' ? $base : $base . '/' . $sub;
    $realBase = realpath($base);
    $realPath = realpath($path);
    if ($realPath === false) {
        $parent = $sub === '' ? $base : $base . '/' . implode('/', array_slice(explode('/', $sub), 0, -1));
        return realpath($parent) !== false ? rtrim($path, '/') : null;
    }

    return strpos($realPath, $realBase) === 0 ? $realPath : null;
}

dcCmCheckAuth();

$config = require __DIR__ . '/config.php';
$root = rtrim(str_replace('\\', '/', $config['root_dir']), '/');
$max = (int) $config['max_size'];
$allowed = $config['allowed'];
$mimes = $config['mimes'];

if (!is_dir($root)) {
    @mkdir($root, 0755, true);
}

$action = isset($_REQUEST['action']) ? trim((string) $_REQUEST['action']) : '';

if ($action === 'list') {
    $sub = isset($_REQUEST['path']) ? trim((string) $_REQUEST['path']) : '';
    $path = dcCmSafePath($root, $sub);
    if ($path === null || !is_dir($path)) {
        dcCmJsonOut(['ok' => false, 'error' => 'Invalid path'], 400);
        exit;
    }
    $folders = [];
    $images = [];
    $exts = array_map('strtolower', $config['allowed']);
    foreach (scandir($path) as $name) {
        if ($name === '.' || $name === '..') {
            continue;
        }
        $full = $path . '/' . $name;
        if (is_dir($full)) {
            $folders[] = ['name' => $name, 'path' => $sub === '' ? $name : $sub . '/' . $name];
        } elseif (is_file($full)) {
            $ext = strtolower(pathinfo($name, PATHINFO_EXTENSION));
            if (in_array($ext, $exts, true)) {
                $rel = ltrim(str_replace('\\', '/', substr($full, strlen($root))), '/');
                $images[] = [
                    'name' => $name,
                    'path' => $sub === '' ? $name : $sub . '/' . $name,
                    'rel' => $rel,
                ];
            }
        }
    }
    dcCmJsonOut(['ok' => true, 'folders' => $folders, 'images' => $images]);
    exit;
}

if ($action === 'upload') {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        dcCmJsonOut(['ok' => false, 'error' => 'Method not allowed'], 405);
        exit;
    }

    $sub = isset($_POST['path']) ? trim((string) $_POST['path']) : '';
    $path = dcCmSafePath($root, $sub);
    if ($path === null) {
        dcCmJsonOut(['ok' => false, 'error' => 'Invalid path'], 400);
        exit;
    }
    if (!is_dir($path) && !@mkdir($path, 0755, true)) {
        dcCmJsonOut(['ok' => false, 'error' => 'Cannot create directory'], 500);
        exit;
    }
    if (!isset($_FILES['file']) || $_FILES['file']['error'] !== UPLOAD_ERR_OK) {
        $err = isset($_FILES['file']['error']) ? (string) $_FILES['file']['error'] : 'no_file';
        dcCmJsonOut(['ok' => false, 'error' => 'Upload error: ' . $err], 400);
        exit;
    }
    $file = $_FILES['file'];
    if ($file['size'] > $max) {
        dcCmJsonOut(['ok' => false, 'error' => 'Max size 3 MB'], 400);
        exit;
    }
    $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    if (!in_array($ext, $allowed, true)) {
        dcCmJsonOut(['ok' => false, 'error' => 'Extension not allowed'], 400);
        exit;
    }
    if (isset($mimes[$ext])) {
        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        $mime = finfo_file($finfo, $file['tmp_name']);
        finfo_close($finfo);
        if (!in_array($mime, $mimes[$ext], true)) {
            dcCmJsonOut(['ok' => false, 'error' => 'Invalid file type'], 400);
            exit;
        }
    }
    $safeName = preg_replace('/[^a-zA-Z0-9._-]/', '_', $file['name']);
    if ($safeName === '') {
        $safeName = 'file.' . $ext;
    }
    $dest = $path . '/' . $safeName;
    if (file_exists($dest)) {
        $safeName = pathinfo($safeName, PATHINFO_FILENAME) . '_' . time() . '.' . $ext;
        $dest = $path . '/' . $safeName;
    }
    if (!move_uploaded_file($file['tmp_name'], $dest)) {
        dcCmJsonOut(['ok' => false, 'error' => 'Move failed'], 500);
        exit;
    }
    @chmod($dest, 0644);

    $rel = ltrim(str_replace('\\', '/', substr($dest, strlen($root))), '/');
    dcCmJsonOut([
        'ok' => true,
        'name' => $safeName,
        'path' => $sub === '' ? $safeName : $sub . '/' . $safeName,
        'rel' => $rel,
    ]);
    exit;
}

dcCmJsonOut(['ok' => false, 'error' => 'Unknown action'], 400);
