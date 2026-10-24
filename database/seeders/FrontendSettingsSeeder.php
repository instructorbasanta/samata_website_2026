<?php

namespace Database\Seeders;

use App\Models\Setting;
use App\Models\User;
use Illuminate\Database\Seeder;

/** Creates the setting keys the public website reads. Safe to run repeatedly. */
class FrontendSettingsSeeder extends Seeder
{
    public function run(): void
    {
        $userId = User::query()->orderBy('id')->value('id');
        $rows = [
            ['School Name',            'school_name',        'Samata School'],
            ['School Tagline',         'school_tagline',     'Equity in Learning, Excellence in Growth'],
            ['Established (B.S.)',     'school_established', '2066'],
            ['School Address',         'school_address',     'Kawasoti-03, Nawalpur, Nepal'],
            ['School Phone',           'school_phone',       '+977-78-520123'],
            ['School Alt Phone',       'school_alt_phone',   '+977-9845012345'],
            ['School Email',           'school_email',       'info@samataschool.edu.np'],
            ['Office Hours',           'school_hours',       'Sunday – Friday, 10:00 AM – 4:00 PM'],
            ['Facebook URL',           'facebook_url',       'https://facebook.com'],
            ['YouTube URL',            'youtube_url',        'https://youtube.com'],
            ['Instagram URL',          'instagram_url',      'https://instagram.com'],
            ['Map Search Text',        'map_query',          'Kawasoti-03, Nawalpur, Nepal'],
            ['Stat: Students',         'stat_students',      '1450'],
            ['Stat: Teachers & Staff', 'stat_teachers',      '96'],
            ['Stat: Courses',          'stat_courses',       '18'],
            ['Stat: Years of Service', 'stat_years',         '15'],
            ['About: Introduction',    'about_intro',        ''],
            ['About: History',         'about_history',      ''],
            ['About: Vision',          'about_vision',       ''],
            ['About: Mission',         'about_mission',      ''],
            ['About: Facilities (one per line)', 'about_facilities', "Science laboratory\nComputer lab\nLibrary\nSports ground"],
            ['About: Core Values (one per line)', 'about_values',    "Integrity\nEquity\nExcellence\nRespect"],
        ];
        foreach ($rows as [$title, $key, $value]) {
            Setting::withTrashed()->firstOrCreate(['key' => $key, 'title' => $title, 'value' => $value, 'status' => true, 'created_by' => '1']);
        }
    }
}
