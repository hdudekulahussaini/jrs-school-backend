<?php

namespace Database\Seeders;

use App\Models\ContactSetting;
use Illuminate\Database\Seeder;

class ContactSettingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        ContactSetting::updateOrCreate(
            ['id' => 1],
            [
                'address'       => 'JRS International School, Narapally, Near Uppal Depot, Hyderabad, Telangana',
                'phone'         => '+91 915740 43210',
                'phone_2'       => '+91 915740 43211',
                'email'         => 'info@jrsinternationalschool.com',
                'map_link'      => 'https://maps.google.com/?q=JRS+International+School+Narapally+Hyderabad',
                'facebook_url'  => 'https://www.facebook.com/jrsinternationalschool',
                'instagram_url' => 'https://www.instagram.com/jrsinternationalschool',
                'twitter_url'   => 'https://x.com/jrs_school',
                'youtube_url'   => 'https://www.youtube.com/@jrsinternationalschool',
                'linkedin_url'  => 'https://www.linkedin.com/company/jrs-international-school',
                'social_links'  => [
                    [
                        'platform'   => 'Facebook',
                        'icon'       => 'fab fa-facebook-f',
                        'url'        => 'https://www.facebook.com/jrsinternationalschool',
                        'sort_order' => 1,
                        'is_active'  => true,
                    ],
                    [
                        'platform'   => 'Instagram',
                        'icon'       => 'fab fa-instagram',
                        'url'        => 'https://www.instagram.com/jrsinternationalschool',
                        'sort_order' => 2,
                        'is_active'  => true,
                    ],
                    [
                        'platform'   => 'X (Twitter)',
                        'icon'       => 'fab fa-x-twitter',
                        'url'        => 'https://x.com/jrs_school',
                        'sort_order' => 3,
                        'is_active'  => true,
                    ],
                    [
                        'platform'   => 'YouTube',
                        'icon'       => 'fab fa-youtube',
                        'url'        => 'https://www.youtube.com/@jrsinternationalschool',
                        'sort_order' => 4,
                        'is_active'  => true,
                    ],
                    [
                        'platform'   => 'LinkedIn',
                        'icon'       => 'fab fa-linkedin-in',
                        'url'        => 'https://www.linkedin.com/company/jrs-international-school',
                        'sort_order' => 5,
                        'is_active'  => true,
                    ],
                ],
            ]
        );
    }
}
