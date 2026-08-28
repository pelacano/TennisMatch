<?php
namespace App\Core;

class Language {
    private static $translations = [];
    private static $currentLang = 'es';

    public static function init() {
        if (isset($_SESSION['lang'])) {
            self::$currentLang = $_SESSION['lang'];
        } else {
            self::$currentLang = 'es';
        }
        self::load(self::$currentLang);
    }

    public static function set($lang) {
        $allowed = ['es', 'en', 'pt', 'de', 'fr', 'it', 'nl', 'pl', 'sv'];
        if (in_array($lang, $allowed)) {
            $_SESSION['lang'] = $lang;
            self::$currentLang = $lang;
            self::load($lang);
            return true;
        }
        return false;
    }

    private static function load($lang) {
        $path = APP_ROOT . "/i18n/{$lang}.json";
        if (file_exists($path)) {
            self::$translations = json_decode(file_get_contents($path), true);
        } else {
            // Fallback to Spanish if file doesn't exist
            $pathEs = APP_ROOT . "/i18n/es.json";
            if (file_exists($pathEs)) {
                self::$translations = json_decode(file_get_contents($pathEs), true);
            }
        }
    }

    public static function get($key, $default = null) {
        return self::$translations[$key] ?? ($default ?? $key);
    }

    public static function getCurrent() {
        return self::$currentLang;
    }
}
