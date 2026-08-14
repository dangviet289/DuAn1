<?php
// Localhost-only tool to fetch remote image URLs into local uploads and update DB
require_once __DIR__ . '/../commons/env.php';
require_once __DIR__ . '/../commons/function.php';

$remote = $_SERVER['REMOTE_ADDR'] ?? 'unknown';
if (!in_array($remote, ['127.0.0.1', '::1', 'localhost'], true)) {
    http_response_code(403);
    echo "Access denied. This tool can only be run from the local machine.";
    exit;
}

$apply = isset($_GET['apply']) && in_array($_GET['apply'], ['1', 'true', 'yes'], true);
$idFilter = isset($_GET['id']) ? (int) $_GET['id'] : null;

echo "<h2>Fetch remote product images</h2>";
echo "<p>Mode: <strong>" . ($apply ? 'APPLY (will update DB)' : 'DRY RUN') . "</strong></p>";

$conn = connectDB();

$sql = 'SELECT id, product_id, image_url FROM product_images WHERE image_url LIKE "http%"';
if ($idFilter !== null && $idFilter > 0) {
    $sql .= ' AND product_id = ' . (int) $idFilter;
}
 $sql .= ' ORDER BY product_id LIMIT 500';

$stmt = $conn->query($sql);
$rows = $stmt->fetchAll();

if (empty($rows)) {
    echo "<p>No remote image URLs found in product_images.</p>";
    exit;
}

echo "<table border=1 cellpadding=6 cellspacing=0><tr><th>id</th><th>product_id</th><th>orig_url</th><th>local_path</th><th>action</th></tr>";

foreach ($rows as $row) {
    $id = (int) $row['id'];
    $pid = (int) $row['product_id'];
    $url = trim((string) $row['image_url']);

    // Try resolve local path first
    $local = productImageUrlToLocalPath($url);
    $resolved = $local !== null && is_file($local);

    if ($resolved) {
        echo "<tr><td>{$id}</td><td>{$pid}</td><td>" . htmlentities($url) . "</td><td>" . htmlentities($local) . "</td><td>already local</td></tr>";
        continue;
    }

    // Attempt to download via multiple strategies (direct, with Referer, URL variants, proxy)
    $insecureMode = isset($_GET['insecure']) && in_array($_GET['insecure'], ['1', 'true', 'yes'], true);
    $attempts = [];

    // Primary URL as-is
    $attempts[] = ['url' => $url, 'referer' => null];

    // Try with common referer (useful for cdn.thegioididong)
    $parsedHost = parse_url($url, PHP_URL_HOST) ?: '';
    if (str_contains($parsedHost, 'tgdd') || str_contains($parsedHost, 'thegioididong')) {
        $attempts[] = ['url' => $url, 'referer' => 'https://www.thegioididong.com/'];
    }

    // Try stripping size suffix like "-600x600"
    if (preg_match('/-(\d+x\d+)(?=\.|$)/', $url)) {
        $attempts[] = ['url' => preg_replace('/-(\d+x\d+)(?=\.|$)/', '', $url), 'referer' => null];
    }

    // Try with http if https fails
    if (str_starts_with($url, 'https://')) {
        $attempts[] = ['url' => 'http://' . substr($url, 8), 'referer' => null];
    }

    // Try encoded path
    $pathOnly = parse_url($url, PHP_URL_PATH);
    if ($pathOnly) {
        $baseHost = parse_url($url, PHP_URL_SCHEME) . '://' . parse_url($url, PHP_URL_HOST);
        $encoded = $baseHost . rawurlencode(ltrim($pathOnly, '/'));
        $attempts[] = ['url' => $encoded, 'referer' => null];
    }

    // Proxy via images.weserv.nl (strip protocol)
    $hostPath = preg_replace('#^https?://#', '', $url);
    $attempts[] = ['url' => 'https://images.weserv.nl/?url=' . $hostPath, 'referer' => null];

    $temp = null;
    $usedUrl = null;
    $lastErr = null;

    foreach ($attempts as $a) {
        $tryUrl = $a['url'];
        $referer = $a['referer'];

        // Try file_get_contents if allowed
        if (ini_get('allow_url_fopen')) {
            $headers = "User-Agent: VietPhoneFetcher/1.0\r\n";
            if ($referer) {
                $headers .= "Referer: " . $referer . "\r\n";
            }
            $context = stream_context_create([
                'http' => ['method' => 'GET', 'timeout' => 12, 'header' => $headers],
                'ssl' => ['verify_peer' => !$insecureMode, 'verify_peer_name' => !$insecureMode],
            ]);
            $data = @file_get_contents($tryUrl, false, $context);
            $ok = false;
            if ($data !== false && $data !== null) {
                $h = @get_headers($tryUrl, 1, $context);
                $status = $h && isset($h[0]) ? (is_array($h[0]) ? end($h[0]) : $h[0]) : '';
                if (!preg_match('#HTTP/\d+\.\d+\s+4\d\d#', $status)) {
                    $temp = $data; $usedUrl = $tryUrl; $ok = true;
                } else {
                    $lastErr = "HTTP status in headers: " . htmlentities($status);
                }
            }
            if ($ok) break;
        }

        // Try cURL
        if (function_exists('curl_version')) {
            $ch = curl_init($tryUrl);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
            curl_setopt($ch, CURLOPT_TIMEOUT, 15);
            curl_setopt($ch, CURLOPT_USERAGENT, 'VietPhoneFetcher/1.0');
            if ($referer) curl_setopt($ch, CURLOPT_REFERER, $referer);

            // set CA if available
            $caCandidates = [];
            $cainfo = ini_get('curl.cainfo'); if ($cainfo) $caCandidates[] = $cainfo;
            $opensslCafile = ini_get('openssl.cafile'); if ($opensslCafile) $caCandidates[] = $opensslCafile;
            $caCandidates[] = 'C:\\laragon\\etc\\ssl\\cacert.pem';
            $caCandidates[] = PATH_ROOT . 'cacert.pem';
            foreach ($caCandidates as $cand) { if (!empty($cand) && is_file($cand)) { curl_setopt($ch, CURLOPT_CAINFO, $cand); break; } }
            if ($insecureMode) { curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false); curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false); }

            $data = curl_exec($ch);
            $curlErr = curl_error($ch);
            $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
            curl_close($ch);

            if ($data !== false && $data !== null && $httpCode >= 200 && $httpCode < 300) {
                $temp = $data; $usedUrl = $tryUrl; break;
            }
            $lastErr = trim($curlErr ?: "HTTP {$httpCode}");
        }
    }

    if ($temp === null) {
        echo "<tr><td>{$id}</td><td>{$pid}</td><td>" . htmlentities($url) . "</td><td colspan=2 style='color:red'>download failed: " . htmlentities($lastErr ?? 'no data') . "</td></tr>";
        continue;
    }

    // Determine mime / extension
    $finfo = finfo_open(FILEINFO_MIME_TYPE);
    $mime = finfo_buffer($finfo, $temp);
    finfo_close($finfo);

    $ext = match ($mime) {
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
        'image/gif' => 'gif',
        'image/webp' => 'webp',
        'image/svg+xml' => 'svg',
        default => null,
    };

    if ($ext === null) {
        // fallback from URL path
        $pathParts = pathinfo(parse_url($url, PHP_URL_PATH) ?: '');
        $ext = strtolower($pathParts['extension'] ?? '');
        if ($ext === '') {
            echo "<tr><td>{$id}</td><td>{$pid}</td><td>" . htmlentities($url) . "</td><td colspan=2 style='color:red'>unknown mime/extension</td></tr>";
            continue;
        }
    }

    $uploadDir = PATH_ROOT . 'uploads/products/';
    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0777, true);
    }

    $fileName = uniqid('fimg_', true) . '.' . $ext;
    $target = $uploadDir . $fileName;

    $w = @file_put_contents($target, $temp);
    if ($w === false) {
        echo "<tr><td>{$id}</td><td>{$pid}</td><td>" . htmlentities($url) . "</td><td colspan=2 style='color:red'>write failed</td></tr>";
        continue;
    }

    $newUrl = rtrim(BASE_URL, '/') . '/uploads/products/' . $fileName;

    if ($apply) {
        $ustmt = $conn->prepare('UPDATE product_images SET image_url = ? WHERE id = ?');
        $ustmt->execute([$newUrl, $id]);
        echo "<tr><td>{$id}</td><td>{$pid}</td><td>" . htmlentities($url) . "</td><td>" . htmlentities($target) . "</td><td style='color:green'>updated → " . htmlentities($newUrl) . "</td></tr>";
    } else {
        echo "<tr><td>{$id}</td><td>{$pid}</td><td>" . htmlentities($url) . "</td><td>" . htmlentities($target) . "</td><td>DRY RUN (would update to " . htmlentities($newUrl) . ")</td></tr>";
        // Clean up file in dry-run
        @unlink($target);
    }
}

echo "</table>";

echo "<p>Done.</p>";

echo "<p>To actually apply changes add <code>?apply=1</code> to URL. You can filter by product id via <code>?id=1</code>.</p>";
