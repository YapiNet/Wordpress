<?php
defined('ABSPATH') || exit;

final class Yapinet_Renderer {
    private string $locale;
    private array $categories = [];
    private array $types = [];
    private array $fields = [];

    public function __construct(string $locale, array $catalog) {
        $this->locale = Yapinet_L10n::locale($locale);
        foreach ($catalog['categories'] ?? [] as $category) {
            if (isset($category['code'])) $this->categories[$category['code']] = Yapinet_L10n::name($category['name'] ?? '', $this->locale);
            foreach ($category['clusters'] ?? [] as $type)
                if (isset($type['code'])) $this->types[$type['code']] = Yapinet_L10n::name($type['name'] ?? '', $this->locale);
        }
        foreach ($catalog['fields'] ?? [] as $field)
            if (isset($field['id']) && !empty($field['active'])) $this->fields[$field['id']] = $field;
    }
    private function t(string $key): string { return Yapinet_L10n::text($key, $this->locale); }
    private function esc(mixed $value): string { return esc_html(is_scalar($value) ? (string) $value : ''); }
    private function number(mixed $n): string {
        if (!is_numeric($n) || (float) $n <= 0 || !is_finite((float) $n)) return '';
        return number_format_i18n((float) $n, fmod((float) $n, 1.0) !== 0.0 ? 2 : 0);
    }
    public static function images(array $row, array $media): array {
        $images = [];
        $cover = Yapinet_Api::media_url($row['imageUrl'] ?? null);
        if ($cover) $images[] = $cover;
        foreach ($media as $item) {
            if (!is_array($item) || !str_starts_with((string) ($item['contentType'] ?? ''), 'image/')) continue;
            $url = Yapinet_Api::media_url($item['url'] ?? null);
            if ($url) $images[] = $url;
        }
        return array_slice(array_values(array_unique($images)), 0, 30);
    }
    public function render(array $detail): array {
        $row = $detail['listing'];
        $wanted = $row['listingKind'] === 'wanted';
        $rent = $row['transactionType'] === 'rent';
        $source = Yapinet_Api::source_url($row['listingNumber']);
        $label = $wanted ? $this->t('wanted') . ' · ' . $this->t($rent ? 'rent' : 'sale') : $this->t($rent ? 'rent' : 'sale');
        $amount = $wanted ? ($row['maxBudget'] ?? null) : ($row['askingPrice'] ?? null);
        $currency = preg_match('/^[A-Z]{3}$/D', (string) ($row['currency'] ?? '')) ? $row['currency'] : '';
        $price = $this->number($amount);
        $price = $price && $currency ? $price . ' ' . $currency : '';
        $price_label = $wanted ? $this->t($rent ? 'monthlyBudget' : 'budget') : $this->t($rent ? 'monthlyRent' : 'salePrice');
        $location = implode(' / ', array_values(array_filter(array_map(static fn($key) => is_string($row['location'][$key] ?? null) ? $row['location'][$key] : '', ['province','district','settlement']))));
        $type = $this->types[$row['propertyType'] ?? ''] ?? '';
        $category = $this->categories[$row['category'] ?? ''] ?? '';
        $description = trim((string) ($detail['description'] ?? $row['description'] ?? ''));
        $images = self::images($row, $detail['media'] ?? $row['media'] ?? []);
        $spec = [
            $this->t('listingNumber') => $row['listingNumber'],
            $this->t('propertyType') => $type,
            $this->t('category') => $category,
            $this->t('location') => $location,
            $this->t('office') => $row['office']['name'] ?? '',
            $price_label => $price,
        ];
        foreach (['grossArea'=>'grossArea','netArea'=>'netArea','plotArea'=>'plotArea','minArea'=>'minArea'] as $key=>$text) {
            $n = $this->number($row[$key] ?? null);
            if ($n) $spec[$this->t($text)] = $n . ' m²';
        }
        $attributes = [];
        foreach ($detail['attributes'] ?? [] as $attribute) {
            $field = $this->fields[$attribute['fieldId'] ?? ''] ?? null;
            if (!$field) continue; // Unknown or retired attribute: never invent a label/value.
            $fieldName = Yapinet_L10n::name($field['name'] ?? '', $this->locale);
            if ($fieldName === '') continue;
            $value = '';
            if (!empty($attribute['optionId'])) {
                foreach ($field['options'] ?? [] as $option)
                    if (($option['id'] ?? null) === $attribute['optionId']) {
                        $value = Yapinet_L10n::name($option['name'] ?? '', $this->locale); break;
                    }
            } elseif (is_string($attribute['value'] ?? null) || is_numeric($attribute['value'] ?? null)) {
                $value = trim((string) $attribute['value']);
                if ($value !== '' && !empty($field['unit'])) $value .= ' ' . $field['unit'];
            }
            if ($value !== '') $attributes[$fieldName][] = $value;
        }
        $html = '<div class="yapinet-listing" lang="' . esc_attr($this->locale) . '" dir="' . Yapinet_L10n::direction($this->locale) . '">';
        $html .= '<div class="yapinet-summary"><span class="yapinet-badge">' . $this->esc($label) . '</span>';
        if ($price !== '') $html .= '<strong class="yapinet-price">' . $this->esc($price) . '</strong><span class="yapinet-price-label">' . $this->esc($price_label) . '</span>';
        if ($location) $html .= '<p class="yapinet-location">' . $this->esc($location) . '</p>';
        $html .= '</div>';
        if ($images) {
            $html .= '<div class="yapinet-gallery" aria-label="' . esc_attr($this->t('images')) . '">';
            foreach ($images as $index => $image)
                $html .= '<figure' . ($index === 0 ? ' class="yapinet-cover"' : '') . '><img src="' . esc_url($image) . '" alt="' . esc_attr($row['title']) . '" loading="lazy" decoding="async"></figure>';
            $html .= '</div>';
        }
        if ($description !== '') $html .= '<h2>' . $this->esc($this->t('description')) . '</h2><div class="yapinet-description">' . wpautop(esc_html($description)) . '</div>';
        $html .= '<h2>' . $this->esc($this->t('details')) . '</h2>' . $this->table($spec);
        if ($attributes) {
            $features = [];
            foreach ($attributes as $key=>$values) $features[$key] = implode(' · ', array_unique($values));
            $html .= '<h2>' . $this->esc($this->t('features')) . '</h2>' . $this->table($features);
        }
        // A visible, relevant editorial source link. No hidden or stuffed backlinks.
        $html .= '<p class="yapinet-source"><a href="' . esc_url($source) . '">' . $this->esc('Yapi.net · ' . $this->t('viewListing')) . ' →</a></p></div>';
        return ['html' => $html, 'images' => $images, 'source' => $source, 'label' => $label,
            'excerpt' => wp_trim_words($description ?: $row['title'], 30), 'schema' => $this->schema($row, $description, $images, $source)];
    }
    private function table(array $rows): string {
        $html = '<dl class="yapinet-specifications">';
        foreach ($rows as $key=>$value) if (is_scalar($value) && (string)$value !== '')
            $html .= '<div><dt>' . $this->esc($key) . '</dt><dd>' . $this->esc($value) . '</dd></div>';
        return $html . '</dl>';
    }
    private function schema(array $row, string $description, array $images, string $source): array {
        $schema = ['@context'=>'https://schema.org','@type'=>'RealEstateListing','name'=>$row['title'],'isBasedOn'=>$source];
        if ($description !== '') $schema['description']=$description;
        if ($images) $schema['image']=$images;
        if (!empty($row['publishedAt'])) $schema['datePosted']=$row['publishedAt'];
        if (!empty($row['office']['name'])) $schema['publisher']=['@type'=>'RealEstateAgent','name'=>$row['office']['name']];
        $wanted = $row['listingKind'] === 'wanted';
        $price = $wanted ? ($row['maxBudget'] ?? null) : ($row['askingPrice'] ?? null);
        if (!$wanted && is_numeric($price) && (float)$price>0 && preg_match('/^[A-Z]{3}$/D',(string)($row['currency']??''))) {
            $schema['offers']=['@type'=>'Offer','price'=>(string)$price,'priceCurrency'=>$row['currency'],'url'=>$source];
            if ($row['transactionType']==='rent') $schema['offers']['businessFunction']='https://schema.org/LeaseOut';
        }
        return $schema;
    }
}
