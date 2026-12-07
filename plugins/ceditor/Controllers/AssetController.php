<?php

namespace Plugins\ceditor\Controllers;

class AssetController {
    public function serve($vars) {
        $fileKey = $vars['file'] ?? '';
        $map = [
            'js' => ['ceditor.js', 'application/javascript'],
            'css' => ['ceditor.css', 'text/css'],
        ];

        if (!isset($map[$fileKey])) {
            http_response_code(404);
            exit('Not Found');
        }

        [$filename, $mime] = $map[$fileKey];
        $path = __DIR__ . '/../assets/' . $filename;
        if (!file_exists($path)) {
            http_response_code(404);
            exit('Not Found');
        }

        header('Content-Type: ' . $mime . '; charset=utf-8');
        header('Cache-Control: public, max-age=86400');
        readfile($path);
        exit;
    }
}
