<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Team;

class AboutController extends Controller
{
    /** Team-type slugs created in Admin > Team Types. */
    private const SLUGS = [
        'academic'     => 'academic-team',
        'nonAcademic'  => 'non-academic-team',
        'principal'    => 'principal',
        'committee'    => 'management-committee',
    ];

    public function index()
    {
        $data = [];
        foreach (self::SLUGS as $var => $slug) {
            $data[$var] = $this->membersOf($slug);
        }
        $data['principal'] = $data['principal']->first();

        return view('frontend.about.index', $data);
    }

    private function membersOf(string $typeSlug)
    {
        return Team::query()
            ->where('status', true)
            ->whereHas('teamType', fn ($q) => $q->where('slug', $typeSlug)->withoutTrashed())
            ->orderBy('display_rank')
            ->get();
    }
}
