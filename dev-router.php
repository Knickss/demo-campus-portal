<?php

declare(strict_types=1);

// The local server exposes the portal pages and their assets.
$path = rawurldecode(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) ?: '/');

if ($path === '/') {
    header('Location: /LoginPage/login.php');
    return true;
}

$portalPage = preg_match('~^/(LoginPage|AdminView|ProfView|StudentView)/[a-z0-9_]+\.php$~iD', $path);
$stylesheet = preg_match('~^/(LoginPage/format|(AdminView|ProfView|StudentView)/CSS)/[a-z0-9_]+\.css$~iD', $path);
$upload = preg_match('~^/uploads/[a-z0-9_-]+\.(png|jpe?g|gif|webp)$~iD', $path);
$asset = in_array($path, ['/assets/demo-campus.png', '/assets/blank-avatar.png'], true);

if ($portalPage || $stylesheet || $upload || $asset || $path === '/logout.php') {
    return false;
}

http_response_code(404);
echo 'Page not found.';
return true;
