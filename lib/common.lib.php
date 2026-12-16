<?php
/**
 * Global Utility Functions
 */

// Global User Variables removed. Please use \App\Services\AuthService

/**
 * Clean strings for safe output
 */
function get_text($str) {
    return htmlspecialchars((string)($str ?? ''), ENT_QUOTES, 'UTF-8');
}

/**
 * Alert and redirect
 */
function alert($msg, $url = '') {
    echo "<script>alert(" . json_encode((string)$msg, JSON_UNESCAPED_UNICODE) . ");";
    if ($url) {
        echo "location.replace(" . json_encode((string)$url) . ");";
    } else {
        echo "history.back();";
    }
    echo "</script>";
    exit;
}


/**
 * Check if the current request is from a mobile device
 */
function is_mobile() {
    $user_agent = $_SERVER['HTTP_USER_AGENT'] ?? '';
    $mobile_agents = array(
        'iPhone', 'iPad', 'Android', 'Pocket PC', 'Mobile', 'Minimo', 'AvantGo', 
        'Opera Mobi', 'Opera Mini', 'Palm', 'Blazer', 'BlackBerry', 'Windows CE', 
        'IEMobile', 'Kindle', 'NetFront', 'Silk/', 'hpwOS', 'webOS', 
        'Fennec', 'bada', 'Tizen', 'SymbianOS', 'Brew'
    );

    foreach ($mobile_agents as $agent) {
        if (stripos($user_agent, $agent) !== false) {
            return true;
        }
    }

    return false;
}

/**
 * Log visitor information
 */
function log_visitor() {
    // Skip logging for admin or specific AJAX requests if needed
    // But usually we log everyone once a day
    
    $today = date('Y-m-d');
    $ip = $_SERVER['REMOTE_ADDR'] ?? '';
    $now = time();

    // To prevent heavy DB writes, update last_active_at only once every 60 seconds per session
    if (isset($_SESSION['last_activity_time']) && ($now - $_SESSION['last_activity_time'] < 60)) {
        // But we still need to check if the date changed
        // But we still need to check if the date changed
        if (isset($_SESSION['last_visit_date']) && $_SESSION['last_visit_date'] === $today) {
            return;
        }
    }

    // Removed global variables

    $db = \App\Core\Database::getInstance();
    if (!$db) return;

    // Check if record for today already exists
    $stmt = $db->prepare("SELECT id FROM visitor_logs WHERE ip_address = ? AND visit_date = ? LIMIT 1");
    $stmt->execute([$ip, $today]);
    $row = $stmt->fetch();

    if ($row) {
        // Update last active time
        $stmt = $db->prepare("UPDATE visitor_logs SET last_active_at = CURRENT_TIMESTAMP WHERE id = ?");
        $stmt->execute([$row['id']]);
    } else {
        // New visitor for today
        $userAgent = $_SERVER['HTTP_USER_AGENT'] ?? '';
        $referer = $_SERVER['HTTP_REFERER'] ?? '';
        $country = 'Unknown';

        if (!isset($_SESSION['visitor_country'])) {
            try {
                $ctx = stream_context_create(['http' => ['timeout' => 1]]);
                $json = @file_get_contents("http://ip-api.com/json/{$ip}?fields=countryCode", false, $ctx);
                if ($json) {
                    $data = json_decode($json, true);
                    $country = $data['countryCode'] ?? 'Unknown';
                }
            } catch (Exception $e) {
                $country = 'Unknown';
            }
            $_SESSION['visitor_country'] = $country;
        } else {
            $country = $_SESSION['visitor_country'];
        }

        $stmt = $db->prepare("INSERT INTO visitor_logs (ip_address, country, user_agent, referer, visit_date, visit_time) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->execute([ $ip, $country, $userAgent, $referer, $today, date('H:i:s') ]);
    }

    $_SESSION['last_visit_date'] = $today;
    $_SESSION['last_activity_time'] = $now;
}

/**
 * Add or subtract user points
 */
function add_point($user_id, $point, $rel_msg = '') {
    if (!$user_id || $point == 0) return false;
    
    $db = \App\Core\Database::getInstance();
    if (!$db) return false;

    try {
        $db->beginTransaction();
        // Update user point
        $stmt = $db->prepare("UPDATE users SET point = point + :point WHERE user_id = :user_id");
        $stmt->execute(['point' => $point, 'user_id' => $user_id]);

        // Record point log
        $stmt = $db->prepare("INSERT INTO point_log (user_id, point, rel_msg) VALUES (:user_id, :point, :rel_msg)");
        $stmt->execute(['user_id' => $user_id, 'point' => $point, 'rel_msg' => $rel_msg]);
        $db->commit();
    } catch (\Throwable $e) {
        if ($db->inTransaction()) $db->rollBack();
        error_log('add_point failed: ' . $e->getMessage());
        return false;
    }

    // Update level based on new points (simple rule: level = floor(points / 1000) + 1)
    update_level($user_id);

    return true;
}

/**
 * Check if the current user has the required level
 * Admin always returns true
 */
function check_level($required_level) {
    // If Admin, always pass
    if (\App\Services\AuthService::isAdmin()) return true;
    
    // Default level for guest is 1
    $user = \App\Services\AuthService::user();
    $user_level = \App\Services\AuthService::isMember() ? (int)$user['level'] : 1;
    
    return $user_level >= (int)$required_level;
}

/**
 * Update user level based on points
 */
function update_level($user_id) {
    if (!$user_id) return false;

    $db = \App\Core\Database::getInstance();
    if (!$db) return false;

    $stmt = $db->prepare("SELECT point, level, role FROM users WHERE user_id = :user_id");
    $stmt->execute(['user_id' => $user_id]);
    $user = $stmt->fetch();

    if (!$user) return false;

    // level calculation logic (e.g., Level up every 500 points)
    // Cap at 4 for non-admins: level 5+ must only come from role='admin' (see AuthService::isAdmin)
    $new_level = floor($user['point'] / 500) + 1;
    if ($new_level < 1) $new_level = 1;
    $is_admin_role = (isset($user['role']) && $user['role'] === 'admin');
    if (!$is_admin_role && $new_level > 4) $new_level = 4;

    if ($new_level != $user['level']) {
        $stmt = $db->prepare("UPDATE users SET level = :level WHERE user_id = :user_id");
        $stmt->execute(['level' => $new_level, 'user_id' => $user_id]);
        return true;
    }

    return false;
}

/**
 * Generate pagination HTML
 */
/**
 * Generate pagination HTML
 */
function get_pagination($page, $totalPages, $extraQuery = '', $pageLimit = 5) {
    if ($totalPages <= 1) return '';

    // Use .pagination-container class instead of inline styles
    $html = '<div class="pagination-container">';
    
    $startPage = max(1, $page - floor($pageLimit / 2));
    $endPage = min($totalPages, $startPage + $pageLimit - 1);
    
    if ($endPage - $startPage + 1 < $pageLimit) {
        $startPage = max(1, $endPage - $pageLimit + 1);
    }
    
    $queryStr = '';
    if ($extraQuery) {
        // If it looks like a full query part (contains =), use it directly, otherwise prefix with search=
        if (strpos($extraQuery, '=') !== false) {
            $queryStr = '&' . $extraQuery;
        } else {
            $queryStr = '&search=' . urlencode($extraQuery);
        }
    }

    // First & Prev
    if ($page > 1) {
        $html .= '<a href="?page=1' . $queryStr . '" class="btn btn-page" title="First"><i class="fa-solid fa-angles-left"></i></a>';
        $html .= '<a href="?page=' . ($page - 1) . $queryStr . '" class="btn btn-page" title="Prev"><i class="fa-solid fa-angle-left"></i></a>';
    }

    // Page Numbers
    for ($i = $startPage; $i <= $endPage; $i++) {
        $activeClass = ($i == $page) ? 'btn-page-active' : 'btn-page';
        $html .= "<a href=\"?page={$i}{$queryStr}\" class=\"btn {$activeClass}\">{$i}</a>";
    }

    // Next & Last
    if ($page < $totalPages) {
        $html .= '<a href="?page=' . ($page + 1) . $queryStr . '" class="btn btn-page" title="Next"><i class="fa-solid fa-angle-right"></i></a>';
        $html .= '<a href="?page=' . $totalPages . $queryStr . '" class="btn btn-page" title="Last"><i class="fa-solid fa-angles-right"></i></a>';
    }

    $html .= '</div>';
    return $html;
}

/**
 * Enhanced Security Helper Functions
 */

/**
 * Escape HTML with default settings (alias for get_text)
 * Use this for all user-generated content output
 */
function e($str) {
    return htmlspecialchars($str ?? '', ENT_QUOTES, 'UTF-8');
}

/**
 * Sanitize URL for safe output in href attributes
 * Prevents javascript: and data: URI schemes
 */
function sanitize_url($url) {
    $url = trim($url);
    
    // Block dangerous protocols
    $dangerous_protocols = ['javascript:', 'data:', 'vbscript:', 'file:'];
    foreach ($dangerous_protocols as $protocol) {
        if (stripos($url, $protocol) === 0) {
            return '#';
        }
    }
    
    // Only allow http, https, mailto, tel, or relative URLs
    if (!preg_match('/^(https?:\/\/|mailto:|tel:|\/|#)/', $url)) {
        return '#';
    }
    
    return htmlspecialchars($url, ENT_QUOTES, 'UTF-8');
}

/**
 * Safe array access with default value
 * Prevents undefined index warnings
 */
function array_get($array, $key, $default = null) {
    return $array[$key] ?? $default;
}

/**
 * Clean text from user input (removes tags, trims)
 */
function clean_input($str) {
    return trim(strip_tags($str ?? ''));
}

/**
 * Validate email format
 */
function is_valid_email($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
}

/**
 * Generate a secure random token
 */
function generate_token($length = 32) {
    return bin2hex(random_bytes($length));
}

/**
 * Check if request is AJAX
 */
function is_ajax_request() {
    return isset($_SERVER['HTTP_X_REQUESTED_WITH']) && 
           strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest';
}

/**
 * Rate limiting helper (simple session-based)
 * Returns true if action is allowed, false if rate limit exceeded
 */
/**
 * Hook System Helpers
 */
function add_action($hookName, $callback, $priority = 10) {
    \App\Core\HookManager::getInstance()->addAction($hookName, $callback, $priority);
}

function do_action($hookName, ...$params) {
    \App\Core\HookManager::getInstance()->doAction($hookName, ...$params);
}

function check_rate_limit($action, $max_attempts = 5, $time_window = 60) {
    $key = 'rate_limit_' . $action;
    
    if (!isset($_SESSION[$key])) {
        $_SESSION[$key] = ['count' => 0, 'first_attempt' => time()];
    }
    
    $data = $_SESSION[$key];
    
    // Reset if time window has passed
    if (time() - $data['first_attempt'] > $time_window) {
        $_SESSION[$key] = ['count' => 1, 'first_attempt' => time()];
        return true;
    }
    
    // Check if limit exceeded
    if ($data['count'] >= $max_attempts) {
        return false;
    }
    
    // Increment counter
    $_SESSION[$key]['count']++;
    return true;
}

/**
 * Get thumbnail from post data or content
 */
function get_thumbnail($post, $default = null) {
    if (!$post) return $default;
    
    // 1. Check for attached file (first_file)
    $thumbnail = $post['first_file'] ?? null;
    
    // 2. If no attachment, extract from content
    if (!$thumbnail && !empty($post['content'])) {
        $content = htmlspecialchars_decode($post['content']);
        preg_match('/<img[^>]+src="([^">]+)"/i', $content, $matches);
        if (!empty($matches[1])) {
            $thumbnail = $matches[1];
        }
    }
    
    return $thumbnail ?: $default;
}

/**
 * Supported languages for CMAKE v1
 */
function cm_supported_langs() {
    return [
        'ko' => '한국어',
        'en' => 'English',
        'ja' => '日本語',
        'zh' => '中文',
    ];
}

/**
 * Resolve active language for 'site' or 'admin'
 */
function cm_current_lang($scope = null, $siteConfig = null) {
    $supported = cm_supported_langs();
    if ($scope === null) {
        $uri = $_SERVER['REQUEST_URI'] ?? '';
        $scope = (strpos($uri, '/admin') === 0) ? 'admin' : 'site';
    }
    $sessionKey = ($scope === 'admin') ? 'admin_lang' : 'site_lang';
    if (!empty($_SESSION[$sessionKey]) && isset($supported[$_SESSION[$sessionKey]])) {
        return $_SESSION[$sessionKey];
    }
    if (is_array($siteConfig) && !empty($siteConfig[$sessionKey]) && isset($supported[$siteConfig[$sessionKey]])) {
        return $siteConfig[$sessionKey];
    }
    static $dbConfig = null;
    if ($dbConfig === null) {
        try {
            $db = \App\Core\Database::getInstance();
            $dbConfig = $db ? ($db->query("SELECT * FROM config WHERE id = 1")->fetch() ?: []) : [];
        } catch (\Throwable $e) {
            $dbConfig = [];
        }
    }
    if (!empty($dbConfig[$sessionKey]) && isset($supported[$dbConfig[$sessionKey]])) {
        return $dbConfig[$sessionKey];
    }
    return 'ko';
}

/**
 * Load translation dictionary with static cache
 */
function cm_load_lang($lang) {
    static $cache = [];
    $supported = cm_supported_langs();
    if (!isset($supported[$lang])) $lang = 'ko';
    if (isset($cache[$lang])) return $cache[$lang];

    $file = dirname(__DIR__) . "/lang/{$lang}.php";
    if (file_exists($file)) {
        $data = require $file;
        $cache[$lang] = is_array($data) ? $data : [];
    } else {
        $cache[$lang] = [];
    }
    return $cache[$lang];
}

/**
 * Translate key with optional placeholders and scope ('site' | 'admin')
 */
function t($key, $params = [], $scope = null) {
    $lang = cm_current_lang($scope);
    $dict = cm_load_lang($lang);
    $text = $dict[$key] ?? null;
    if ($text === null && $lang !== 'ko') {
        $koDict = cm_load_lang('ko');
        $text = $koDict[$key] ?? null;
    }
    if ($text === null) {
        $text = $key;
    }
    if (!empty($params) && is_array($params)) {
        foreach ($params as $k => $v) {
            $text = str_replace('{' . $k . '}', (string)$v, $text);
        }
    }
    return $text;
}

function t_admin($key, $params = []) {
    return t($key, $params, 'admin');
}

/**
 * Sanitize HTML to prevent XSS while allowing safe tags
 */
function clean_html($html) {
    if (empty($html) || !is_string($html)) return '';

    if (!class_exists('DOMDocument')) {
        return strip_tags($html);
    }

    $dom = new DOMDocument();
    libxml_use_internal_errors(true);
    $encoded = function_exists('mb_encode_numericentity')
        ? mb_encode_numericentity($html, [0x80, 0x10FFFF, 0, 0x1FFFFF], 'UTF-8')
        : $html;
    $dom->loadHTML($encoded, LIBXML_HTML_NOIMPLIED | LIBXML_HTML_NODEFDTD);
    libxml_clear_errors();

    $allowedTags = ['p', 'br', 'b', 'strong', 'i', 'em', 'u', 's', 'strike', 'ul', 'ol', 'li', 'blockquote', 'h1', 'h2', 'h3', 'h4', 'h5', 'h6', 'img', 'a', 'span', 'div', 'table', 'thead', 'tbody', 'tr', 'th', 'td', 'pre', 'code', 'font'];
    $allowedAttributes = ['href', 'src', 'alt', 'title', 'class', 'style', 'target', 'width', 'height', 'align', 'valign', 'colspan', 'rowspan', 'border', 'cellpadding', 'cellspacing', 'color', 'size', 'face'];
    $dangerousTags = ['script', 'iframe', 'object', 'embed', 'applet', 'meta', 'link', 'style', 'form', 'input', 'button', 'select', 'textarea', 'head', 'body', 'html'];

    $xpath = new DOMXPath($dom);
    $elements = [];
    foreach ($xpath->query('//*') as $node) {
        $elements[] = $node;
    }

    foreach ($elements as $node) {
        if (!$node->parentNode) {
            continue;
        }
        if (!in_array($node->nodeName, $allowedTags, true)) {
            if (in_array($node->nodeName, $dangerousTags, true)) {
                $node->parentNode->removeChild($node);
            } else {
                $fragment = $dom->createDocumentFragment();
                while ($node->childNodes->length > 0) {
                    $fragment->appendChild($node->childNodes->item(0));
                }
                $node->parentNode->replaceChild($fragment, $node);
            }
            continue;
        }

        if ($node->hasAttributes()) {
            $attributesToRemove = [];
            foreach ($node->attributes as $attr) {
                $attrName = strtolower($attr->name);
                if (!in_array($attrName, $allowedAttributes, true)) {
                    $attributesToRemove[] = $attr->name;
                } else {
                    $attrValue = strtolower(trim($attr->value));
                    $decodedValue = html_entity_decode($attrValue, ENT_QUOTES, 'UTF-8');
                    $decodedValue = preg_replace('/[\x00-\x1F\x7F]/', '', $decodedValue);

                    if (stripos($decodedValue, 'javascript:') !== false ||
                        stripos($decodedValue, 'vbscript:') !== false ||
                        stripos($decodedValue, 'file:') !== false) {
                        $attributesToRemove[] = $attr->name;
                    }
                    if (stripos($decodedValue, 'data:') !== false && stripos($decodedValue, 'data:image') !== 0) {
                        $attributesToRemove[] = $attr->name;
                    }
                }
            }
            foreach ($attributesToRemove as $attrName) {
                $node->removeAttribute($attrName);
            }
        }
    }

    return $dom->saveHTML();
}
