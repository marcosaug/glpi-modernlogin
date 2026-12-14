<?php

/**
 * -------------------------------------------------------------------------
 * UI Branding plugin for GLPI
 * -------------------------------------------------------------------------
 * @copyright Copyright (C) 2025 by i-Vertix/PGUM.
 * @license   GPLv3 https://gnu.org
 * @link      https://github.com
 * -------------------------------------------------------------------------
 */

use Glpi\Plugin\Hooks;
use GlpiPlugin\Mod\BrandManager;

const PLUGIN_MOD_VERSION = "11.0.1";

function plugin_init_mod()
{
    global $PLUGIN_HOOKS, $CFG_GLPI;

    $PLUGIN_HOOKS['config_page']['mod'] = './front/uibranding.php';
    if (Plugin::isPluginActive("mod")) {
        $CFG_GLPI["app_name"] = BrandManager::getCurrentTitle();

        if (BrandManager::isLoginPageModified() || BrandManager::isModernUIEnabled()) {
            \Glpi\Http\Firewall::addPluginStrategyForLegacyScripts("mod", '/^\/background.php$/', \Glpi\Http\Firewall::STRATEGY_NO_CHECK);
            \Glpi\Http\Firewall::addPluginStrategyForLegacyScripts("mod", '/^\/dynamic.css.php$/', \Glpi\Http\Firewall::STRATEGY_NO_CHECK);

            $PLUGIN_HOOKS[Hooks::ADD_CSS_ANONYMOUS_PAGE]["mod"] = [
                "./public/css/mod_anonymous.css",
                "./public/css/mod_split_layouts.css",
                "./public/css/mod_layout_centered.css",
                "./public/css/mod_responsive.css",
                "./public/dynamic.css.php"
            ];

            $PLUGIN_HOOKS[Hooks::ADD_JAVASCRIPT_ANONYMOUS_PAGE]["mod"] = [
                "./public/js/mod_login.js"
            ];

            $PLUGIN_HOOKS[Hooks::DISPLAY_LOGIN]["mod"] = 'plugin_mod_display_login';
        }
    }
}
function plugin_version_mod()
{
    return [
        'name'         => __('Modern Login Designer', 'mod'),
        'version'      => PLUGIN_MOD_VERSION,
        'author'       => 'GLPI Community',
        'license'      => 'GPLv3',
        'homepage'     => 'https://github.com',
        'requirements' => [
            'glpi' => [
                'min' => "11.0",
                'max' => "12.0"
            ]
        ]
    ];
}

function plugin_mod_display_login()
{
    $bodyClasses    = BrandManager::generateBodyClasses();
    $cssVariables   = BrandManager::generateCSSVariables();
    $modernSettings = BrandManager::getModernUISettings();

    if (empty($bodyClasses) && empty($cssVariables)) {
        return;
    }

    if (!empty($cssVariables)) {
        echo "<style>\n" . $cssVariables . "</style>\n";
    }

    $payload = [
        'classes'           => $bodyClasses,
        'videoUrl'          => $modernSettings['video_background_url'] ?? '',
        'attribution'       => $modernSettings['attribution_text'] ?? '',
        'panelEnabled'      => $modernSettings['panel_enabled'] ?? '1',
        'panelImageUrl'     => $modernSettings['panel_image_url'] ?? '',
        'panelTitle'        => $modernSettings['panel_title'] ?? 'Bem-vindo!',
        'panelMessage'      => $modernSettings['panel_message'] ?? 'Configure mensagens, eventos e notificacoes no painel administrativo.',
        'showNotifications' => $modernSettings['panel_show_notifications'] ?? '1',
        'showEvents'        => $modernSettings['panel_show_events'] ?? '1',
        'showCountdown'     => $modernSettings['panel_show_countdown'] ?? '0',
        'countdownDate'     => $modernSettings['panel_countdown_date'] ?? '',
        'countdownText'     => $modernSettings['panel_countdown_text'] ?? '',
        'notifications'     => $modernSettings['panel_notifications'] ?? '',
        'events'            => $modernSettings['panel_events'] ?? '',
    ];

    $safeJson = htmlspecialchars((string)json_encode($payload), ENT_QUOTES, 'UTF-8');
    echo '<div id="mod-login-config" data-config="' . $safeJson . '" style="display:none;"></div>' . "\n";
}

