<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\ContactSettingRequest;
use App\Models\ContactSetting;
use Illuminate\Support\Facades\Schema;

class ContactSettingController extends Controller
{
    /**
     * [READ] Display the Contact Us management form.
     */
    public function index()
    {
        $contact = ContactSetting::first();

        if (!$contact) {
            $contact = new ContactSetting([
                'address'       => 'JRS International School, Narapally, Near Uppal Depot, Hyderabad, Telangana',
                'phone'         => '+91 915740 43210',
                'phone_2'       => null,
                'email'         => 'info@jrsinternationalschool.com',
                'map_link'      => 'https://maps.google.com/?q=JRS+International+School+Narapally+Hyderabad',
                'facebook_url'  => 'https://facebook.com/jrsinternationalschool',
                'instagram_url' => 'https://instagram.com/jrsinternationalschool',
                'twitter_url'   => 'https://x.com/jrs_school',
                'youtube_url'   => 'https://youtube.com/@jrsinternationalschool',
                'linkedin_url'  => 'https://linkedin.com/company/jrs-international-school',
            ]);
        }

        $socialLinks = $contact->getAllSocialLinks();

        return view('admin.contact-settings.index', compact('contact', 'socialLinks'));
    }

    /**
     * [UPDATE] Update Contact Us information.
     */
    public function update(ContactSettingRequest $request)
    {
        $data = $request->validated();
        unset($data['social_links_submitted']);

        $contact = ContactSetting::first();
        $repeaterSubmitted = $request->has('social_links') || $request->boolean('social_links_submitted');

        if ($repeaterSubmitted) {
            $socialLinks = [];
            $rawLinks = $request->input('social_links', []);

            if (is_array($rawLinks)) {
                $position = 1;
                foreach ($rawLinks as $item) {
                    if (!is_array($item)) {
                        continue;
                    }

                    $url = trim((string) ($item['url'] ?? ''));
                    $platform = trim((string) ($item['platform'] ?? ''));
                    $icon = trim((string) ($item['icon'] ?? ''));

                    if ($url === '' && $platform === '') {
                        continue;
                    }

                    $sortOrder = isset($item['sort_order']) && is_numeric($item['sort_order'])
                        ? max(0, (int) $item['sort_order'])
                        : $position;
                    $isActive = array_key_exists('is_active', $item)
                        ? filter_var($item['is_active'], FILTER_VALIDATE_BOOLEAN)
                        : true;

                    $resolvedPlatform = $platform !== '' ? $platform : 'Link';
                    $resolvedIcon = $icon !== '' ? $icon : ContactSetting::defaultIconForPlatform($resolvedPlatform);

                    $socialLinks[] = [
                        'platform'   => $resolvedPlatform,
                        'icon'       => $resolvedIcon,
                        'url'        => $url,
                        'sort_order' => $sortOrder,
                        'is_active'  => $isActive,
                        '_order'     => $position++,
                    ];
                }
            }

            usort($socialLinks, static function (array $a, array $b): int {
                return ($a['sort_order'] <=> $b['sort_order']) ?: ($a['_order'] <=> $b['_order']);
            });

            $socialLinks = array_map(static function (array $item): array {
                unset($item['_order']);
                return $item;
            }, $socialLinks);

            // Auto-sync only ACTIVE common platforms to flat columns for backward compatibility
            foreach (ContactSetting::PLATFORM_DEFAULTS as $meta) {
                $data[$meta['column']] = null;
            }

            foreach ($socialLinks as $link) {
                if (!$link['is_active']) {
                    continue;
                }

                $key = ContactSetting::resolvePlatformKey($link['platform'], $link['icon']);
                if ($key !== null) {
                    $col = ContactSetting::PLATFORM_DEFAULTS[$key]['column'];
                    if (empty($data[$col])) {
                        $data[$col] = $link['url'];
                    }
                }
            }

            if (Schema::hasColumn('contact_settings', 'social_links')) {
                $data['social_links'] = $socialLinks;
            } else {
                unset($data['social_links']);
            }
        } elseif (Schema::hasColumn('contact_settings', 'social_links')) {
            // Flat *_url fields submitted without the repeater: sync social_links cleanly
            $socialLinks = [];
            $order = 1;
            foreach (ContactSetting::PLATFORM_DEFAULTS as $meta) {
                $col = $meta['column'];
                $url = array_key_exists($col, $data)
                    ? trim((string) ($data[$col] ?? ''))
                    : trim((string) ($contact?->{$col} ?? ''));
                if ($url !== '') {
                    $socialLinks[] = [
                        'platform'   => $meta['platform'],
                        'icon'       => $meta['icon'],
                        'url'        => $url,
                        'sort_order' => $order++,
                        'is_active'  => true,
                    ];
                }
            }
            $data['social_links'] = $socialLinks;
        } else {
            unset($data['social_links']);
        }

        if ($contact) {
            $contact->update($data);
        } else {
            $contact = ContactSetting::create($data);
        }

        flash()->success('Contact details and social links updated successfully.');

        return redirect()->route('admin.contact-settings.index')
            ->with('success', 'Contact details and social links updated successfully.');
    }
}
