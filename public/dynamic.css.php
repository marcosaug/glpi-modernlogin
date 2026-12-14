<?php

if (!defined('GLPI_ROOT')) {
    define('GLPI_ROOT', realpath(__DIR__ . '/../../..'));
}

require_once GLPI_ROOT . '/plugins/mod/src/BrandManager.php';

header('Content-Type: text/css; charset=UTF-8');
header('Cache-Control: no-cache, must-revalidate');
header('X-Content-Type-Options: nosniff');

echo \GlpiPlugin\Mod\BrandManager::generateCSSVariables();

