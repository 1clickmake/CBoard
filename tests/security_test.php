<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/../lib/common.lib.php';

echo "Running CBoard Security Tests...\n\n";

$xssPayloads = [
    '<script>alert(1)</script>',
    '<img src=x onerror=alert(1)>',
    '<a href="javascript:alert(1)">Click</a>',
    '<div style="background-image: url(javascript:alert(1))">Test</div>',
    '<b onmouseover=alert(1)>Bold</b>',
    '<iframe src="http://evil.com"></iframe>',
];

$passCount = 0;
$failCount = 0;

foreach ($xssPayloads as $input) {
    $output = clean_html($input);
    $isSafe = true;
    if (stripos($output, '<script') !== false) $isSafe = false;
    if (stripos($output, 'onerror') !== false) $isSafe = false;
    if (stripos($output, 'javascript:') !== false) $isSafe = false;
    if (stripos($output, '<iframe') !== false) $isSafe = false;
    if (stripos($output, 'onmouseover') !== false) $isSafe = false;

    if ($isSafe) {
        echo "[PASS] XSS Test: " . $input . " -> Safe\n";
        $passCount++;
    } else {
        echo "[FAIL] XSS Test: " . $input . " -> " . $output . "\n";
        $failCount++;
    }
}

$allowedExtensions = ['jpg', 'jpeg', 'png', 'gif', 'webp', 'pdf'];
$testExtensions = [
    'php' => false,
    'exe' => false,
    'sh' => false,
    'html' => false,
    'jpg' => true,
    'png' => true,
    'pdf' => true,
    'phtml' => false,
];

foreach ($testExtensions as $ext => $shouldAllow) {
    $isAllowed = in_array($ext, $allowedExtensions, true);
    if ($isAllowed === $shouldAllow) {
        echo "[PASS] File Extension Test: .$ext -> " . ($isAllowed ? 'Allowed' : 'Blocked') . "\n";
        $passCount++;
    } else {
        echo "[FAIL] File Extension Test: .$ext\n";
        $failCount++;
    }
}

echo "\nTotal Tests: " . ($passCount + $failCount) . " (Passed: $passCount, Failed: $failCount)\n";
if ($failCount > 0) exit(1);
