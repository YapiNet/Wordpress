<?php
defined('ABSPATH') || exit;

final class Yapinet_Api {
    public const BASE = 'https://yapi.net';
    public const PAGE_SIZE = 10;
    private string $locale;

    public function __construct(string $locale) { $this->locale = Yapinet_L10n::locale($locale); }

    public static function slug(string $value): string {
        $value = trim(strtolower($value));
        if (str_starts_with($value, 'https://')) {
            $url = wp_parse_url($value);
            $host = $url['host'] ?? '';
            if (!empty($url['user']) || !empty($url['pass']) || isset($url['port'])) return '';
            if ($host === 'yapi.net' || $host === 'www.yapi.net') {
                $parts = explode('/', trim($url['path'] ?? '', '/'));
                // Public company profiles: /tr/emlak-ofisleri/slug, /en/agencies/slug.
                if (count($parts) < 3 || !in_array($parts[1], ['emlak-ofisleri', 'agencies'], true)) return '';
                $value = $parts[2];
            } elseif (preg_match('/^([a-z0-9-]+)\.yapi\.net$/D', $host, $m)) {
                $value = $m[1];
            } else return '';
        }
        return preg_match('/^[a-z0-9](?:[a-z0-9-]{0,61}[a-z0-9])?$/D', $value) && !in_array($value, ['www','api','auth','admin','mail','static','silivri-local-dummy'], true) ? $value : '';
    }

    private function get(string $path, array $params = []): array|WP_Error {
        // Fixed official origin; no user-configured request host or redirects.
        $url = self::BASE . $path;
        if ($params) $url .= '?' . http_build_query($params, '', '&', PHP_QUERY_RFC3986);
        $response = wp_safe_remote_get($url, [
            'timeout' => 12, 'redirection' => 0, 'limit_response_size' => 8 * 1024 * 1024,
            'headers' => ['Accept' => 'application/json', 'X-Yapi-Locale' => $this->locale],
            'user-agent' => 'YapiNet-WordPress/' . YAPINET_VERSION,
        ]);
        if (is_wp_error($response)) return $response;
        $status = (int) wp_remote_retrieve_response_code($response);
        if ($status !== 200) return new WP_Error('yapinet_api', 'Yapi.net HTTP ' . $status, ['status' => $status]);
        $data = json_decode(wp_remote_retrieve_body($response), true, 512, JSON_BIGINT_AS_STRING);
        if (!is_array($data) || json_last_error() !== JSON_ERROR_NONE) return new WP_Error('yapinet_json', 'Invalid Yapi.net JSON response.');
        return $data;
    }

    public function page(string $slug, int $page): array|WP_Error {
        if (self::slug($slug) !== $slug || $page < 1) return new WP_Error('yapinet_office', 'Invalid office or page.');
        $data = $this->get('/api/public/listings', ['officeSlug' => $slug, 'page' => $page, 'pageSize' => self::PAGE_SIZE, 'sortBy' => 'date-desc']);
        if (is_wp_error($data)) return $data;
        if (($data['pageNumber'] ?? null) !== $page || ($data['pageSize'] ?? null) !== self::PAGE_SIZE ||
            !isset($data['items'], $data['total'], $data['totalPages'], $data['hasNextPage']) ||
            !is_array($data['items']) || !is_int($data['total']) || $data['total'] < 0 ||
            !is_int($data['totalPages']) || $data['totalPages'] < 0 || !is_bool($data['hasNextPage']) ||
            count($data['items']) > self::PAGE_SIZE || $data['hasNextPage'] !== ($page < $data['totalPages']) ||
            ($data['hasNextPage'] && count($data['items']) === 0)) return new WP_Error('yapinet_page', 'Invalid portfolio pagination.');
        foreach ($data['items'] as $row) if (!self::valid_listing($row, $slug)) return new WP_Error('yapinet_scope', 'Portfolio returned an invalid or different office listing.');
        return $data;
    }

    public function detail(string $number): array|WP_Error {
        if (!self::valid_number($number)) return new WP_Error('yapinet_number', 'Invalid listing number.');
        $detail = $this->get('/api/public/listings/' . rawurlencode($number));
        if (is_wp_error($detail)) return $detail;
        if (!isset($detail['listing']) || !is_array($detail['listing']) || ($detail['listing']['listingNumber'] ?? '') !== $number)
            return new WP_Error('yapinet_detail', 'The listing detail did not match its identity.');
        return $detail;
    }
    public function catalog(): array|WP_Error {
        $key = 'yapinet_catalog_v1';
        $cached = get_transient($key);
        if (is_array($cached) && isset($cached['categories'], $cached['fields'])) return $cached;
        $categories = $this->get('/api/categories');
        if (is_wp_error($categories)) return $categories;
        $fields = $this->get('/api/property-fields');
        if (is_wp_error($fields)) return $fields;
        $data = ['categories' => $categories, 'fields' => $fields];
        set_transient($key, $data, 12 * HOUR_IN_SECONDS);
        return $data;
    }

    public static function valid_number(mixed $value): bool {
        return is_string($value) && preg_match('/^[1-9][0-9]{0,18}$/D', $value) === 1;
    }
    public static function source_url(string $number, string $locale = 'tr'): string {
        // The API provides the permanent canonical Turkish route. Other locales
        // may use localized slugs; the backlink always targets the real canonical listing.
        return self::BASE . '/tr/ilan/' . $number;
    }
    public static function valid_listing(mixed $row, string $slug): bool {
        return is_array($row) && self::valid_number($row['listingNumber'] ?? null) &&
            is_string($row['title'] ?? null) && trim($row['title']) !== '' &&
            ($row['office']['slug'] ?? null) === $slug &&
            ($row['publicationStatus'] ?? null) === 'published' &&
            in_array($row['transactionType'] ?? '', ['sale','rent'], true) &&
            in_array($row['listingKind'] ?? '', ['offer','wanted'], true) &&
            ($row['url'] ?? '') === self::source_url($row['listingNumber']);
    }
    public static function media_url(mixed $value): string {
        if (!is_string($value) || strlen($value) > 4096) return '';
        $parts = wp_parse_url($value);
        if (!is_array($parts) || ($parts['scheme'] ?? '') !== 'https' || empty($parts['host']) ||
            isset($parts['user']) || isset($parts['pass']) || (isset($parts['port']) && $parts['port'] !== 443)) return '';
        return esc_url_raw($value, ['https']);
    }
}
