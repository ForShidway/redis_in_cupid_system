<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use App\Models\CouplePair;

class AnalyticsController extends Controller
{
    public function index()
    {
        // Cache distribusi compatibility score selama 15 menit
        $scoreDist = Cache::remember('cupid:analytics:score_dist', 900, function () {
            return DB::table('couple_pairs')
                ->select(
                    DB::raw('FLOOR(compatibility_score / 10) * 10 AS bucket'),
                    DB::raw('COUNT(*) AS total')
                )
                ->groupBy('bucket')
                ->orderBy('bucket')
                ->get();
        });

        // Cache distribusi love language Person A
        $loveLangA = Cache::remember('cupid:analytics:love_lang_a', 900, function () {
            return DB::table('couple_pairs')
                ->select('a_love_language', DB::raw('COUNT(*) AS total'))
                ->groupBy('a_love_language')
                ->orderByDesc('total')
                ->get();
        });

        // Cache distribusi love language Person B
        $loveLangB = Cache::remember('cupid:analytics:love_lang_b', 900, function () {
            return DB::table('couple_pairs')
                ->select('b_love_language', DB::raw('COUNT(*) AS total'))
                ->groupBy('b_love_language')
                ->orderByDesc('total')
                ->get();
        });

        // Cache rata-rata score per career field
        $scoreByCareer = Cache::remember('cupid:analytics:score_by_career', 900, function () {
            return DB::table('couple_pairs')
                ->select('a_career_field', DB::raw('AVG(compatibility_score) AS avg_score'))
                ->groupBy('a_career_field')
                ->orderByDesc('avg_score')
                ->get();
        });

        // Cache distribusi longevity
        $longevityDist = Cache::remember('cupid:analytics:longevity_dist', 900, function () {
            return DB::table('couple_pairs')
                ->select(
                    DB::raw('FLOOR(relationship_longevity_months / 12) * 12 AS bucket'),
                    DB::raw('COUNT(*) AS total')
                )
                ->groupBy('bucket')
                ->orderBy('bucket')
                ->get();
        });

        // Cache compatible rate
        $compatibleRate = Cache::remember('cupid:analytics:compatible_rate', 900, function () {
            return [
                'compatible'     => CouplePair::where('compatible', true)->count(),
                'not_compatible' => CouplePair::where('compatible', false)->count(),
            ];
        });

        // Cache top compatible careers
        $topCompatibleCareers = Cache::remember('cupid:analytics:top_careers', 900, function () {
            return DB::table('couple_pairs')
                ->select('a_career_field', DB::raw('COUNT(*) AS total'))
                ->where('compatible', true)
                ->groupBy('a_career_field')
                ->orderByDesc('total')
                ->limit(8)
                ->get();
        });

        return view('analytics.index', compact(
            'scoreDist', 'loveLangA', 'loveLangB',
            'scoreByCareer', 'longevityDist',
            'compatibleRate', 'topCompatibleCareers'
        ));
    }
}
