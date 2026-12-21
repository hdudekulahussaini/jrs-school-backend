<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ContactSetting extends Model
{
    use HasFactory;

    protected $table = 'contact_settings';

    protected $fillable = [
        'address',
        'phone',
        'phone_2',
        'email',
        'map_link',
        'facebook_url',
        'instagram_url',
        'twitter_url',
        'youtube_url',
        'linkedin_url',
        'social_links',
    ];

    /**
     * Canonical metadata for standard social platforms mapped to flat columns.
     */
    public const PLATFORM_DEFAULTS = [
        'facebook' => [
            'platform' => 'Facebook',
            'icon'     => 'fab fa-facebook-f',
            'column'   => 'facebook_url',
        ],
        'instagram' => [
            'platform' => 'Instagram',
            'icon'     => 'fab fa-instagram',
            'column'   => 'instagram_url',
        ],
        'twitter' => [
            'platform' => 'X (Twitter)',
            'icon'     => 'fab fa-x-twitter',
            'column'   => 'twitter_url',
        ],
        'youtube' => [
            'platform' => 'YouTube',
            'icon'     => 'fab fa-youtube',
            'column'   => 'youtube_url',
        ],
        'linkedin' => [
            'platform' => 'LinkedIn',
            'icon'     => 'fab fa-linkedin-in',
            'column'   => 'linkedin_url',
        ],
    ];

    /**
     * The attributes that should be cast.
     */
    protected $casts = [
        'social_links' => 'array',
    ];

    /**
     * Resolve a canonical flat-column platform key (facebook, instagram, twitter, youtube, linkedin) or null.
     */
    public static function resolvePlatformKey(?string $platform, ?string $icon = null): ?string
    {
        $p = strtolower(trim((string) $platform));
        $ic = strtolower(trim((string) $icon));

        if (str_contains($p, 'facebook') || str_contains($ic, 'facebook')) {
            return 'facebook';
        }
        if (str_contains($p, 'instagram') || str_contains($ic, 'instagram')) {
            return 'instagram';
        }
        if (
            $p === 'x'
            || preg_match('/\bx\b/', $p) === 1
            || str_contains($p, 'twitter')
            || str_contains($ic, 'twitter')
            || str_contains($ic, 'x-twitter')
        ) {
            return 'twitter';
        }
        if (str_contains($p, 'youtube') || str_contains($ic, 'youtube')) {
            return 'youtube';
        }
        if (str_contains($p, 'linkedin') || str_contains($ic, 'linkedin')) {
            return 'linkedin';
        }

        return null;
    }

    /**
     * Normalized key used to detect duplicate platforms across variants like "X" and "Twitter".
     */
    public static function normalizePlatformKey(?string $platform, ?string $icon = null): string
    {
        $canonical = self::resolvePlatformKey($platform, $icon);
        if ($canonical !== null) {
            return $canonical;
        }

        return mb_strtolower(trim((string) $platform));
    }

    /**
     * Default FontAwesome icon class for a given platform name.
     */
    public static function defaultIconForPlatform(?string $platform): string
    {
        $canonical = self::resolvePlatformKey($platform);
        if ($canonical !== null) {
            return self::PLATFORM_DEFAULTS[$canonical]['icon'];
        }

        $p = strtolower(trim((string) $platform));
        if (str_contains($p, 'whatsapp')) {
            return 'fab fa-whatsapp';
        }
        if (str_contains($p, 'telegram')) {
            return 'fab fa-telegram';
        }
        if (str_contains($p, 'google maps') || str_contains($p, 'maps')) {
            return 'fas fa-map-marked-alt';
        }
        if (str_contains($p, 'google')) {
            return 'fab fa-google';
        }
        if (str_contains($p, 'website') || str_contains($p, 'web')) {
            return 'fas fa-globe';
        }

        return 'fas fa-link';
    }

    /**
     * Check whether a string is a valid HTTP/HTTPS URL.
     */
    public static function isValidHttpUrl(?string $url): bool
    {
        if (!is_string($url)) {
            return false;
        }

        $trimmed = trim($url);
        if ($trimmed === '' || filter_var($trimmed, FILTER_VALIDATE_URL) === false) {
            return false;
        }

        $scheme = strtolower((string) parse_url($trimmed, PHP_URL_SCHEME));

        return in_array($scheme, ['http', 'https'], true);
    }

    /**
     * Return all configured social links (both active and inactive), sorted by sort_order.
     * Falls back to flat *_url columns only when social_links has never been saved (is null).
     *
     * @return array<int, array{platform: string, icon: string, url: string, sort_order: int, is_active: bool}>
     */
    public function getAllSocialLinks(): array
    {
        if (is_array($this->social_links)) {
            $normalized = [];
            foreach ($this->social_links as $index => $item) {
                if (!is_array($item)) {
                    continue;
                }
                $platform = trim((string) ($item['platform'] ?? ''));
                $url = trim((string) ($item['url'] ?? ''));
                if ($platform === '' && $url === '') {
                    continue;
                }
                $icon = trim((string) ($item['icon'] ?? ''));
                $sortOrder = isset($item['sort_order']) && is_numeric($item['sort_order'])
                    ? max(0, (int) $item['sort_order'])
                    : ($index + 1);
                $isActive = array_key_exists('is_active', $item)
                    ? filter_var($item['is_active'], FILTER_VALIDATE_BOOLEAN)
                    : true;

                $normalized[] = [
                    'platform'   => $platform !== '' ? $platform : 'Link',
                    'icon'       => $icon !== '' ? $icon : self::defaultIconForPlatform($platform),
                    'url'        => $url,
                    'sort_order' => $sortOrder,
                    '_index'     => $index,
                    'is_active'  => $isActive,
                ];
            }

            usort($normalized, static function (array $a, array $b): int {
                return ($a['sort_order'] <=> $b['sort_order']) ?: ($a['_index'] <=> $b['_index']);
            });

            return array_map(static function (array $item): array {
                unset($item['_index']);
                return $item;
            }, $normalized);
        }

        $links = [];
        $order = 1;
        foreach (self::PLATFORM_DEFAULTS as $meta) {
            $col = $meta['column'];
            $url = trim((string) ($this->{$col} ?? ''));
            if ($url !== '') {
                $links[] = [
                    'platform'   => $meta['platform'],
                    'icon'       => $meta['icon'],
                    'url'        => $url,
                    'sort_order' => $order++,
                    'is_active'  => true,
                ];
            }
        }

        return $links;
    }

    /**
     * Return only active social links with valid HTTP/HTTPS URLs, sorted by sort_order.
     *
     * @return array<int, array{platform: string, icon: string, url: string, sort_order: int, is_active: bool}>
     */
    public function getActiveSocialLinks(): array
    {
        return array_values(array_filter(
            $this->getAllSocialLinks(),
            static fn (array $item): bool => $item['is_active'] && self::isValidHttpUrl($item['url'])
        ));
    }

    /**
     * Return flat *_url column values reflecting only active social links.
     *
     * @return array<string, ?string>
     */
    public function getActiveFlatSocialUrls(): array
    {
        $flat = [];
        foreach (self::PLATFORM_DEFAULTS as $meta) {
            $flat[$meta['column']] = null;
        }

        foreach ($this->getActiveSocialLinks() as $item) {
            $key = self::resolvePlatformKey($item['platform'], $item['icon']);
            if ($key !== null) {
                $col = self::PLATFORM_DEFAULTS[$key]['column'];
                if ($flat[$col] === null) {
                    $flat[$col] = $item['url'];
                }
            }
        }

        return $flat;
    }
}
