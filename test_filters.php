<?php
$ch = curl_init();

// Login first
curl_setopt_array($ch, [
    CURLOPT_URL => 'http://localhost/Projects/zend/prl/public/login',
    CURLOPT_POST => true,
    CURLOPT_POSTFIELDS => http_build_query(['identity' => 'admin@parlour.com', 'password' => 'admin123', 'remember_me' => '0']),
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_HEADER => true,
    CURLOPT_FOLLOWLOCATION => false,
]);
$res = curl_exec($ch);
$code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
preg_match_all('/Set-Cookie:\s*([^;]+)/', $res, $m);
$cookie = implode('; ', $m[1]);
echo 'Login: ' . $code . ' Cookie: ' . ($cookie ?: 'NONE') . PHP_EOL;

// If 200, login form was returned - try to get CSRF token first
if ($code === 200) {
    // Get login page first for session cookie
    curl_setopt_array($ch, [
        CURLOPT_URL => 'http://localhost/Projects/zend/prl/public/login',
        CURLOPT_HTTPGET => true,
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_HEADER => true,
        CURLOPT_FOLLOWLOCATION => false,
        CURLOPT_COOKIEJAR => '/tmp/prl_cookies.txt',
        CURLOPT_COOKIEFILE => '/tmp/prl_cookies.txt',
    ]);
    $loginPage = curl_exec($ch);

    // Now POST login with cookie jar
    curl_setopt_array($ch, [
        CURLOPT_URL => 'http://localhost/Projects/zend/prl/public/login',
        CURLOPT_POST => true,
        CURLOPT_POSTFIELDS => http_build_query(['identity' => 'admin@parlour.com', 'password' => 'admin123', 'remember_me' => '0']),
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_HEADER => true,
        CURLOPT_FOLLOWLOCATION => false,
        CURLOPT_COOKIEJAR => '/tmp/prl_cookies.txt',
        CURLOPT_COOKIEFILE => '/tmp/prl_cookies.txt',
    ]);
    $res = curl_exec($ch);
    $code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    echo 'Login attempt 2: ' . $code . PHP_EOL;
}

$urls = [
    'Gallery no filter' => 'http://localhost/Projects/zend/prl/public/admin/gallery',
    'Gallery cat=hair' => 'http://localhost/Projects/zend/prl/public/admin/gallery?category=hair',
    'Gallery status=active' => 'http://localhost/Projects/zend/prl/public/admin/gallery?status=active',
    'Gallery search=bridal' => 'http://localhost/Projects/zend/prl/public/admin/gallery?search=bridal',
    'Testimonials no filter' => 'http://localhost/Projects/zend/prl/public/admin/testimonials',
    'Testimonials status=approved' => 'http://localhost/Projects/zend/prl/public/admin/testimonials?status=approved',
    'Testimonials rating=5' => 'http://localhost/Projects/zend/prl/public/admin/testimonials?rating=5',
    'Customers no filter' => 'http://localhost/Projects/zend/prl/public/admin/customers',
    'Customers status=active' => 'http://localhost/Projects/zend/prl/public/admin/customers?status=active',
    'Customers sort=name' => 'http://localhost/Projects/zend/prl/public/admin/customers?sort=name',
    'Services no filter' => 'http://localhost/Projects/zend/prl/public/admin/services',
    'Services cat=1' => 'http://localhost/Projects/zend/prl/public/admin/services?category=1',
];

foreach ($urls as $label => $url) {
    curl_setopt_array($ch, [
        CURLOPT_URL => $url,
        CURLOPT_POST => false,
        CURLOPT_POSTFIELDS => null,
        CURLOPT_HTTPGET => true,
        CURLOPT_COOKIEJAR => '/tmp/prl_cookies.txt',
        CURLOPT_COOKIEFILE => '/tmp/prl_cookies.txt',
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_HEADER => false,
        CURLOPT_FOLLOWLOCATION => true,
    ]);
    $body = curl_exec($ch);
    $code = curl_getinfo($ch, CURLINFO_HTTP_CODE);

    // Count table rows
    preg_match_all('/<tr[^>]*>/', $body, $rows);
    $rowCount = max(0, count($rows[0]) - 1);

    // Check for error
    $hasError = (stripos($body, 'Exception') !== false || stripos($body, 'Fatal error') !== false);
    $isLogin = (stripos($body, 'Sign In') !== false || stripos($body, 'login') !== false);
    $status = $hasError ? 'ERROR' : ($isLogin ? 'LOGIN-PAGE' : 'OK');

    echo sprintf("%-35s HTTP %d  rows=%-3d %s\n", $label, $code, $rowCount, $status);
}
curl_close($ch);
