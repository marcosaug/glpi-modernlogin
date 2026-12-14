<?php

include("../../../inc/includes.php");

Session::checkLoginUser();

if (!isset($_GET['resource']) || !is_string($_GET['resource'])) {
    http_response_code(400);
    exit;
}

$resourceName = $_GET['resource'];
$resources = \GlpiPlugin\Mod\BrandManager::IMAGE_RESOURCES;

if (!isset($resources[$resourceName]['current'])) {
    http_response_code(404);
    exit;
}

$filePath = $resources[$resourceName]['current'];
if (!file_exists($filePath) || !is_file($filePath)) {
    http_response_code(404);
    exit;
}

$finfo = new \finfo(FILEINFO_MIME_TYPE);
$mime = (string)$finfo->file($filePath);

header('Content-Type: ' . $mime);
header('Content-Length: ' . filesize($filePath));
header('Cache-Control: private, max-age=3600');
header('X-Content-Type-Options: nosniff');

readfile($filePath);
exit;

