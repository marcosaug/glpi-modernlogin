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

namespace GlpiPlugin\Mod;

use Session;
use Toolbox;

if (!defined('GLPI_ROOT')) {
    die("Sorry. You can't access directly to this file");
}

class BrandManager
{
    public const FILES_DIR = GLPI_PLUGIN_DOC_DIR . "/mod";
    public const BACKUP_DIR = self::FILES_DIR . "/backups";
    public const IMAGES_DIR = self::FILES_DIR . "/images";
    public const RESOURCES_DIR = GLPI_ROOT . "/plugins/mod/resources";

    public const IMAGE_RESOURCES = [
        "background" => [
            "default" => self::RESOURCES_DIR . "/images/background.jpg",
            "current" => self::IMAGES_DIR . "/background.jpg",
            "accept"  => ["jpeg", "jpg"],
            "mimes"   => ["image/jpeg"]
        ],
        "favicon" => [
            "default" => self::RESOURCES_DIR . "/images/favicon.ico",
            "current" => self::IMAGES_DIR . "/favicon.ico",
            "active"  => GLPI_ROOT . "/public/pics/favicon.ico",
            "backup"  => self::BACKUP_DIR . "/favicon.ico",
            "accept"  => ["ico", "png"],
            "mimes"   => ["image/x-icon", "image/vnd.microsoft.icon", "image/png"]
        ],
        "logo_s" => [
            "default" => self::RESOURCES_DIR . "/images/logo-G-100.png",
            "current" => self::IMAGES_DIR . "/logo-G-100.png",
            "active"  => [
                GLPI_ROOT . "/public/pics/logos/logo-G-100-black.png",
                GLPI_ROOT . "/public/pics/logos/logo-G-100-grey.png",
                GLPI_ROOT . "/public/pics/logos/logo-G-100-white.png",
            ],
            "backup"  => [
                self::BACKUP_DIR . "/logo-G-100-black.png",
                self::BACKUP_DIR . "/logo-G-100-grey.png",
                self::BACKUP_DIR . "/logo-G-100-white.png",
            ],
            "accept"  => ["png"],
            "mimes"   => ["image/png"]
        ],
        "logo_m" => [
            "default" => self::RESOURCES_DIR . "/images/logo-GLPI-100.png",
            "current" => self::IMAGES_DIR . "/logo-GLPI-100.png",
            "active"  => [
                GLPI_ROOT . "/public/pics/logos/logo-GLPI-100-black.png",
                GLPI_ROOT . "/public/pics/logos/logo-GLPI-100-grey.png",
                GLPI_ROOT . "/public/pics/logos/logo-GLPI-100-white.png",
            ],
            "backup"  => [
                self::BACKUP_DIR . "/logo-GLPI-100-black.png",
                self::BACKUP_DIR . "/logo-GLPI-100-grey.png",
                self::BACKUP_DIR . "/logo-GLPI-100-white.png",
            ],
            "accept"  => ["png"],
            "mimes"   => ["image/png"]
        ],
        "logo_l" => [
            "default" => self::RESOURCES_DIR . "/images/logo-GLPI-250.png",
            "current" => self::IMAGES_DIR . "/logo-GLPI-250.png",
            "active"  => [
                GLPI_ROOT . "/public/pics/logos/logo-GLPI-250-black.png",
                GLPI_ROOT . "/public/pics/logos/logo-GLPI-250-grey.png",
                GLPI_ROOT . "/public/pics/logos/logo-GLPI-250-white.png",
            ],
            "backup"  => [
                self::BACKUP_DIR . "/logo-GLPI-250-black.png",
                self::BACKUP_DIR . "/logo-GLPI-250-grey.png",
                self::BACKUP_DIR . "/logo-GLPI-250-white.png",
            ],
            "accept"  => ["png"],
            "mimes"   => ["image/png"]
        ],
    ];
    private static function initModifiers(): bool
    {
        return copy(self::RESOURCES_DIR . "/modifiers.ini", self::FILES_DIR . "/modifiers.ini");
    }

    public function install(): void
    {
        if (!file_exists(self::FILES_DIR) && !mkdir(self::FILES_DIR, 0755, true) && !is_dir(self::FILES_DIR)) {
            die(sprintf('Unable to create plugin directory (%s)', self::FILES_DIR));
        }
        if (!file_exists(self::BACKUP_DIR) && !mkdir(self::BACKUP_DIR, 0755, true) && !is_dir(self::BACKUP_DIR)) {
            die(sprintf('Unable to create plugin directory (%s)', self::BACKUP_DIR));
        }
        if (!file_exists(self::IMAGES_DIR) && !mkdir(self::IMAGES_DIR, 0755, true) && !is_dir(self::IMAGES_DIR)) {
            die(sprintf('Unable to create plugin directory (%s)', self::IMAGES_DIR));
        }
        Session::addMessageAfterRedirect("Created plugin directories");

        foreach (self::IMAGE_RESOURCES as $imageResource => $paths) {
            if (!file_exists($paths["current"]) && !copy($paths["default"], $paths["current"])) {
                die("Unable to install $imageResource resource");
            }
            if (isset($paths["backup"], $paths["active"])) {
                if (is_array($paths["backup"])) {
                    foreach ($paths["backup"] as $backupIndex => $backupPath) {
                        if (!file_exists($backupPath) && file_exists($paths["active"][$backupIndex]) && !copy($paths["active"][$backupIndex], $backupPath)) {
                            die("Unable to backup $imageResource resource ($backupIndex)");
                        }
                    }
                } elseif (!file_exists($paths["backup"]) && file_exists($paths["active"]) && !copy($paths["active"], $paths["backup"])) {
                    die("Unable to backup $imageResource resource");
                }
            }
        }
        Session::addMessageAfterRedirect("Installed image resources and created backups");

        if (!file_exists(self::FILES_DIR . "/modifiers.ini") && !self::initModifiers()) {
            die("Unable to install modifiers");
        }
        Session::addMessageAfterRedirect("Installed modifiers");
    }

    public function uninstall(): void
    {
        foreach (array_keys(self::IMAGE_RESOURCES) as $resourceName) {
            $this->restoreResource($resourceName);
        }
        $this->disableLoginPageModifier();
        Session::addMessageAfterRedirect("Restored backups");
        Toolbox::deleteDir(self::FILES_DIR);
        Session::addMessageAfterRedirect("Removed resources and backups");
    }

    public static function resourceBackupExists(string $resourceName): bool
    {
        if (!isset(self::IMAGE_RESOURCES[$resourceName]["backup"])) {
            return false;
        }
        if (is_array(self::IMAGE_RESOURCES[$resourceName]["backup"])) {
            return file_exists(self::IMAGE_RESOURCES[$resourceName]["backup"][0]);
        }
        return file_exists(self::IMAGE_RESOURCES[$resourceName]["backup"]);
    }

    public static function isActiveResourceModified(string $resourceName): bool
    {
        if (!isset(self::IMAGE_RESOURCES[$resourceName]["active"], self::IMAGE_RESOURCES[$resourceName]["backup"])) {
            return false;
        }
        if (is_array(self::IMAGE_RESOURCES[$resourceName]["active"])) {
            for ($i = 0, $iMax = count(self::IMAGE_RESOURCES[$resourceName]["active"]); $i < $iMax; $i++) {
                if (!file_exists(self::IMAGE_RESOURCES[$resourceName]["active"][$i])) {
                    continue;
                }
                if (!file_exists(self::IMAGE_RESOURCES[$resourceName]["backup"][$i])) {
                    return true;
                }
                if (md5_file(self::IMAGE_RESOURCES[$resourceName]["active"][$i]) !== md5_file(self::IMAGE_RESOURCES[$resourceName]["backup"][$i])) {
                    return true;
                }
            }
            return false;
        }
        if (!file_exists(self::IMAGE_RESOURCES[$resourceName]["active"])) {
            return false;
        }
        if (!file_exists(self::IMAGE_RESOURCES[$resourceName]["backup"])) {
            return true;
        }
        return md5_file(self::IMAGE_RESOURCES[$resourceName]["active"]) !== md5_file(self::IMAGE_RESOURCES[$resourceName]["backup"]);
    }

    public function restoreResource(string $resourceName): void
    {
        if (!isset(self::IMAGE_RESOURCES[$resourceName]["active"])) {
            return;
        }
        if (isset(self::IMAGE_RESOURCES[$resourceName]["backup"])) {
            if (is_array(self::IMAGE_RESOURCES[$resourceName]["active"])) {
                for ($i = 0, $iMax = count(self::IMAGE_RESOURCES[$resourceName]["active"]); $i < $iMax; $i++) {
                    if (!file_exists(self::IMAGE_RESOURCES[$resourceName]["backup"][$i])) {
                        continue;
                    }
                    copy(self::IMAGE_RESOURCES[$resourceName]["backup"][$i], self::IMAGE_RESOURCES[$resourceName]["active"][$i]);
                }
            } else {
                if (!file_exists(self::IMAGE_RESOURCES[$resourceName]["backup"])) {
                    return;
                }
                copy(self::IMAGE_RESOURCES[$resourceName]["backup"], self::IMAGE_RESOURCES[$resourceName]["active"]);
            }
        } elseif (is_array(self::IMAGE_RESOURCES[$resourceName]["active"])) {
            foreach (self::IMAGE_RESOURCES[$resourceName]["active"] as $activeFile) {
                if (file_exists($activeFile)) {
                    unlink($activeFile);
                }
            }
        } elseif (file_exists(self::IMAGE_RESOURCES[$resourceName]["active"])) {
            unlink(self::IMAGE_RESOURCES[$resourceName]["active"]);
        }
    }

    public function applyResource(string $resourceName): void
    {
        if (!isset(self::IMAGE_RESOURCES[$resourceName]["active"])) {
            return;
        }
        if (is_array(self::IMAGE_RESOURCES[$resourceName]["active"])) {
            foreach (self::IMAGE_RESOURCES[$resourceName]["active"] as $activeFile) {
                copy(self::IMAGE_RESOURCES[$resourceName]["current"], $activeFile);
            }
        } else {
            copy(self::IMAGE_RESOURCES[$resourceName]["current"], self::IMAGE_RESOURCES[$resourceName]["active"]);
        }
    }
    public function uploadResource(string $resourceName, array $file): bool
    {
        if (!isset(self::IMAGE_RESOURCES[$resourceName]) || !isset($file["tmp_name"])) {
            return false;
        }
        $safeName = htmlspecialchars((string)($file["name"] ?? ''), ENT_QUOTES, 'UTF-8');
        if (isset($file["error"]) && $file["error"] !== UPLOAD_ERR_OK) {
            Session::addMessageAfterRedirect(sprintf("Upload of file %s failed (file invalid)", $safeName));
            return false;
        }

        $extension = strtolower((string)pathinfo((string)$file["name"], PATHINFO_EXTENSION));
        if (!in_array($extension, self::IMAGE_RESOURCES[$resourceName]["accept"], true)) {
            Session::addMessageAfterRedirect(sprintf("Uploaded file %s is invalid (only %s accepted)", $safeName, implode(", ", self::IMAGE_RESOURCES[$resourceName]["accept"])));
            return false;
        }

        $finfo = new \finfo(FILEINFO_MIME_TYPE);
        $realMime = (string)$finfo->file($file["tmp_name"]);
        if (!in_array($realMime, self::IMAGE_RESOURCES[$resourceName]["mimes"], true)) {
            Session::addMessageAfterRedirect(sprintf("Invalid file content type (%s) for %s", htmlspecialchars($realMime, ENT_QUOTES, 'UTF-8'), $safeName));
            return false;
        }

        if (in_array($extension, ['jpg', 'jpeg', 'png'], true) && @getimagesize($file["tmp_name"]) === false) {
            Session::addMessageAfterRedirect(sprintf("Corrupted image file: %s", $safeName));
            return false;
        }

        if (!move_uploaded_file($file["tmp_name"], self::IMAGE_RESOURCES[$resourceName]["current"])) {
            Session::addMessageAfterRedirect(sprintf("Upload of file %s failed", $safeName));
            return false;
        }
        return true;
    }

    public function changeTitle(string $title): void
    {
        if (!file_exists(self::FILES_DIR . "/modifiers.ini") && !self::initModifiers()) {
            return;
        }
        $ini = self::readIniFile();
        if (empty($ini)) {
            $ini = ["title" => "GLPI", "login" => "0"];
        }
        $ini["title"] = htmlescape($title);
        self::writeIniFile($ini);
    }

    public static function getCurrentTitle(): string
    {
        if (!file_exists(self::FILES_DIR . "/modifiers.ini") && !self::initModifiers()) {
            return "GLPI";
        }
        $ini = self::readIniFile();
        if (empty($ini) || !isset($ini["title"])) {
            return "GLPI";
        }
        return $ini["title"];
    }

    public static function isLoginPageModified(): bool
    {
        if (!file_exists(self::FILES_DIR . "/modifiers.ini") && !self::initModifiers()) {
            return false;
        }
        $ini = self::readIniFile();
        return isset($ini["login"]) && $ini["login"] === "1";
    }

    public function applyLoginPageModifier(): void
    {
        if (!file_exists(self::FILES_DIR . "/modifiers.ini") && !self::initModifiers()) {
            return;
        }
        $ini = self::readIniFile();
        if (empty($ini)) {
            $ini = ["title" => "GLPI", "login" => "1"];
        }
        $ini["login"] = "1";
        self::writeIniFile($ini);
    }

    public function disableLoginPageModifier(): void
    {
        if (!file_exists(self::FILES_DIR . "/modifiers.ini") && !self::initModifiers()) {
            return;
        }
        $ini = self::readIniFile();
        if (empty($ini)) {
            $ini = ["title" => "GLPI", "login" => "0"];
        }
        $ini["login"] = "0";
        self::writeIniFile($ini);
    }

    public const AVAILABLE_THEMES = [
        'default'  => 'Default Theme',
        'glass'    => 'Glassmorphism',
        'dark'     => 'Dark Elegant',
        'gradient' => 'Gradient Modern',
        'neon'     => 'Neon Cyber',
    ];

    public const AVAILABLE_LAYOUTS = [
        'default'     => 'Default Layout',
        'centered'    => 'Centered Card (Clean)',
        'split-left'  => 'Split Screen - Form on Left',
        'split-right' => 'Split Screen - Form on Right',
    ];

    public const AVAILABLE_ANIMATIONS = [
        'none'  => 'No Animation',
        'fade'  => 'Fade In',
        'slide' => 'Slide Up',
        'scale' => 'Scale In',
    ];

    private static function sanitizeHexColor(string $color, string $fallback): string
    {
        return preg_match('/^#[0-9a-fA-F]{6}$/', $color) ? strtolower($color) : $fallback;
    }

    public static function getDefaultModernUISettings(): array
    {
        return [
            'theme'                    => 'default',
            'layout'                   => 'default',
            'animation'                => 'fade',
            'enable_modern_inputs'     => '0',
            'enable_floating_labels'   => '0',
            'enable_modern_buttons'    => '0',
            'enable_logo_effects'      => '0',
            'enable_particles'         => '0',
            'primary_color'            => '#2563eb',
            'secondary_color'          => '#1e40af',
            'accent_color'             => '#3b82f6',
            'border_radius'            => '16',
            'blur_intensity'           => '20',
            'video_background_url'     => '',
            'attribution_text'         => '',
            'panel_enabled'            => '1',
            'panel_image_url'          => '',
            'panel_title'              => 'Bem-vindo!',
            'panel_message'            => 'Configure mensagens, eventos e notificacoes no painel administrativo.',
            'panel_show_notifications' => '1',
            'panel_show_events'        => '1',
            'panel_show_countdown'     => '0',
            'panel_countdown_date'     => '',
            'panel_countdown_text'     => '',
            'panel_notifications'      => '',
            'panel_events'             => '',
        ];
    }

    public function saveModernUISettings(array $settings): void
    {
        if (!file_exists(self::FILES_DIR . "/modifiers.ini") && !self::initModifiers()) {
            return;
        }
        $ini = self::readIniFile() ?: ["title" => "GLPI", "login" => "0"];
        $def = self::getDefaultModernUISettings();

        $theme  = isset(self::AVAILABLE_THEMES[$settings['theme'] ?? '']) ? $settings['theme'] : 'default';
        $layout = isset(self::AVAILABLE_LAYOUTS[$settings['layout'] ?? '']) ? $settings['layout'] : 'default';
        $anim   = isset(self::AVAILABLE_ANIMATIONS[$settings['animation'] ?? '']) ? $settings['animation'] : 'fade';

        $clean = [
            'theme'                    => $theme,
            'layout'                   => $layout,
            'animation'                => $anim,
            'enable_modern_inputs'     => ($settings['enable_modern_inputs'] ?? '0') === '1' ? '1' : '0',
            'enable_floating_labels'   => ($settings['enable_floating_labels'] ?? '0') === '1' ? '1' : '0',
            'enable_modern_buttons'    => ($settings['enable_modern_buttons'] ?? '0') === '1' ? '1' : '0',
            'enable_logo_effects'      => ($settings['enable_logo_effects'] ?? '0') === '1' ? '1' : '0',
            'enable_particles'         => ($settings['enable_particles'] ?? '0') === '1' ? '1' : '0',
            'primary_color'            => self::sanitizeHexColor((string)($settings['primary_color'] ?? ''), $def['primary_color']),
            'secondary_color'          => self::sanitizeHexColor((string)($settings['secondary_color'] ?? ''), $def['secondary_color']),
            'accent_color'             => self::sanitizeHexColor((string)($settings['accent_color'] ?? ''), $def['accent_color']),
            'border_radius'            => (string)max(0, min(60, (int)($settings['border_radius'] ?? 16))),
            'blur_intensity'           => (string)max(0, min(60, (int)($settings['blur_intensity'] ?? 20))),
            'video_background_url'     => trim((string)($settings['video_background_url'] ?? '')),
            'attribution_text'         => trim((string)($settings['attribution_text'] ?? '')),
            'panel_enabled'            => ($settings['panel_enabled'] ?? '1') === '1' ? '1' : '0',
            'panel_image_url'          => trim((string)($settings['panel_image_url'] ?? '')),
            'panel_title'              => (string)($settings['panel_title'] ?? $def['panel_title']),
            'panel_message'            => (string)($settings['panel_message'] ?? $def['panel_message']),
            'panel_show_notifications' => ($settings['panel_show_notifications'] ?? '1') === '1' ? '1' : '0',
            'panel_show_events'        => ($settings['panel_show_events'] ?? '1') === '1' ? '1' : '0',
            'panel_show_countdown'     => ($settings['panel_show_countdown'] ?? '0') === '1' ? '1' : '0',
            'panel_countdown_date'     => trim((string)($settings['panel_countdown_date'] ?? '')),
            'panel_countdown_text'     => (string)($settings['panel_countdown_text'] ?? ''),
            'panel_notifications'      => (string)($settings['panel_notifications'] ?? ''),
            'panel_events'             => (string)($settings['panel_events'] ?? ''),
        ];


        self::writeIniFile(array_merge($ini, $clean));
    }
    public static function getModernUISettings(): array
    {
        $def = self::getDefaultModernUISettings();
        if (!file_exists(self::FILES_DIR . "/modifiers.ini") && !self::initModifiers()) {
            return $def;
        }
        $ini = self::readIniFile();
        if (empty($ini)) {
            return $def;
        }

        $merged = array_merge($def, array_intersect_key($ini, $def));
        $merged['theme']           = isset(self::AVAILABLE_THEMES[$merged['theme']]) ? $merged['theme'] : 'default';
        $merged['layout']          = isset(self::AVAILABLE_LAYOUTS[$merged['layout']]) ? $merged['layout'] : 'default';
        $merged['animation']       = isset(self::AVAILABLE_ANIMATIONS[$merged['animation']]) ? $merged['animation'] : 'fade';
        $merged['primary_color']   = self::sanitizeHexColor((string)$merged['primary_color'], $def['primary_color']);
        $merged['secondary_color'] = self::sanitizeHexColor((string)$merged['secondary_color'], $def['secondary_color']);
        $merged['accent_color']    = self::sanitizeHexColor((string)$merged['accent_color'], $def['accent_color']);
        $merged['border_radius']   = (string)max(0, min(60, (int)$merged['border_radius']));
        $merged['blur_intensity']  = (string)max(0, min(60, (int)$merged['blur_intensity']));

        return $merged;
    }

    private static function parseIniFileSafe(string $filePath): array
    {
        $result = [];
        if (!file_exists($filePath)) {
            return $result;
        }
        $lines = file($filePath, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
        if ($lines === false) {
            return $result;
        }
        foreach ($lines as $line) {
            $line = trim($line);
            if ($line === '' || $line[0] === ';' || $line[0] === '#') {
                continue;
            }
            $parts = explode('=', $line, 2);
            if (count($parts) === 2) {
                $key   = trim($parts[0]);
                $value = trim($parts[1]);
                if (strlen($value) >= 2 && (($value[0] === '"' && substr($value, -1) === '"') || ($value[0] === "'" && substr($value, -1) === "'"))) {
                    $value = substr($value, 1, -1);
                }
                $value = str_replace(['\\n', '\\"', '\\\\'], ["\n", '"', '\\'], $value);
                $result[$key] = $value;
            }
        }
        return $result;
    }

    private static function readIniFile(): array
    {
        if (!file_exists(self::FILES_DIR . "/modifiers.ini")) {
            return [];
        }
        return self::parseIniFileSafe(self::FILES_DIR . "/modifiers.ini");
    }

    private static function writeIniFile(array $data): bool
    {
        $iniString = [];
        foreach ($data as $key => $value) {
            $cleanKey = preg_replace('/[^a-zA-Z0-9_]/', '', (string)$key);
            if ($cleanKey === '') {
                continue;
            }
            $escaped = str_replace(['\\', '"', "\r", "\n"], ['\\\\', '\\"', '', '\\n'], (string)$value);
            $iniString[] = $cleanKey . '="' . $escaped . '"';
        }
        return file_put_contents(self::FILES_DIR . "/modifiers.ini", implode("\n", $iniString) . "\n", LOCK_EX) !== false;
    }

    public static function generateCSSVariables(): string
    {
        $s = self::getModernUISettings();
        return ":root {\n" .
            "    --mod-primary-color: " . $s['primary_color'] . ";\n" .
            "    --mod-secondary-color: " . $s['secondary_color'] . ";\n" .
            "    --mod-accent-color: " . $s['accent_color'] . ";\n" .
            "    --mod-border-radius: " . (int)$s['border_radius'] . "px;\n" .
            "    --mod-blur-intensity: " . (int)$s['blur_intensity'] . "px;\n" .
            "}\n";
    }

    public static function generateBodyClasses(): string
    {
        $s = self::getModernUISettings();
        $classes = [];
        if ($s['theme'] !== 'default') {
            $classes[] = 'mod-theme-' . $s['theme'];
        }
        if ($s['layout'] !== 'default') {
            $classes[] = 'mod-layout-' . $s['layout'];
        }
        if ($s['enable_modern_inputs'] === '1') {
            $classes[] = 'mod-modern-inputs';
        }
        if ($s['enable_floating_labels'] === '1') {
            $classes[] = 'mod-floating-labels';
        }
        if ($s['enable_modern_buttons'] === '1') {
            $classes[] = 'mod-modern-buttons';
        }
        if ($s['enable_logo_effects'] === '1') {
            $classes[] = 'mod-logo-enhanced';
        }
        if ($s['enable_particles'] === '1') {
            $classes[] = 'mod-particles-bg';
        }
        if ($s['animation'] !== 'none') {
            $classes[] = 'mod-animated';
        }
        return implode(' ', $classes);
    }

    public static function isModernUIEnabled(): bool
    {
        $s = self::getModernUISettings();
        return $s['theme'] !== 'default'
            || $s['layout'] !== 'default'
            || $s['enable_modern_inputs'] === '1'
            || $s['enable_floating_labels'] === '1'
            || $s['enable_modern_buttons'] === '1'
            || $s['enable_logo_effects'] === '1'
            || $s['enable_particles'] === '1';
    }
}

