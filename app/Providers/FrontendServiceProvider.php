<?php

namespace App\Providers;

use App\Models\Setting;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;

/**
 * Shares the school's site-wide settings ($site) with every public view.
 * Values come from the admin "Settings" module (key => value).
 */
class FrontendServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        View::composer(['layouts.*', 'partials.*', 'frontend.*'], function ($view) {
            static $site = null;

            if ($site === null) {
                $defaults = [
                    'school_name'        => 'Samata School',
                    'school_tagline'     => 'Equity in Learning, Excellence in Growth',
                    'school_established' => '2066',
                    'school_address'     => 'Kawasoti-03, Nawalpur, Nepal',
                    'school_phone'       => '',
                    'school_alt_phone'   => '',
                    'school_email'       => '',
                    'school_hours'       => 'Sunday – Friday, 10:00 AM – 4:00 PM',
                    'facebook_url'       => '#',
                    'youtube_url'        => '#',
                    'instagram_url'      => '#',
                    'map_query'          => 'Kawasoti-03, Nawalpur, Nepal',
                    'stat_students'      => '1450',
                    'stat_teachers'      => '96',
                    'stat_courses'       => '18',
                    'stat_years'         => '15',
                    'about_intro'        => '',
                    'about_history'      => '',
                    'about_vision'       => '',
                    'about_mission'      => '',
                    'about_facilities'   => '',   // one item per line
                    'about_values'       => '',   // one item per line
                ];

                $stored = Setting::query()
                    ->where('status', true)
                    ->pluck('value', 'key')
                    ->filter(fn ($v) => $v !== null && $v !== '')
                    ->all();

                $site = array_merge($defaults, $stored);
            }

            $view->with('site', $site);
        });
    }
}
