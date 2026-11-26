<?php
defined('ABSPATH') || exit;

final class Yapinet_L10n {
    public const LANGUAGES = [
        'en' => 'English', 'tr' => 'Türkçe', 'ar' => 'العربية', 'ru' => 'Русский',
        'zh' => '简体中文', 'ja' => '日本語', 'az' => 'Azərbaycanca', 'ko' => '한국어',
        'de' => 'Deutsch', 'vi' => 'Tiếng Việt', 'th' => 'ไทย', 'he' => 'עברית',
        'uz' => 'Oʻzbekcha', 'kk' => 'Қазақша', 'ug' => 'ئۇيغۇرچە',
    ];
    private static array $cache = [];

    public static function locale(?string $value = null): string {
        $value = strtolower(explode('-', str_replace('_', '-', $value ?? get_locale()))[0]);
        return isset(self::LANGUAGES[$value]) ? $value : 'en';
    }
    public static function text(string $key, ?string $locale = null): string {
        $locale = self::locale($locale);
        if (!isset(self::$cache[$locale])) {
            self::$cache[$locale] = json_decode((string) file_get_contents(YAPINET_PATH . "languages/{$locale}.json"), true) ?: [];
        }
        if (isset(self::$cache[$locale][$key])) return self::$cache[$locale][$key];
        if ($locale !== 'en') return self::text($key, 'en');
        return $key;
    }
    public static function name(mixed $value, string $locale): string {
        if (is_string($value)) return $value;
        if (!is_array($value)) return '';
        return (string) ($value[$locale] ?? $value['en'] ?? $value['tr'] ?? '');
    }
    public static function direction(string $locale): string {
        return in_array($locale, ['ar', 'he', 'ug'], true) ? 'rtl' : 'ltr';
    }
}
