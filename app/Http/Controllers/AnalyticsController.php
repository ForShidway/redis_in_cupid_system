<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;
use App\Models\CouplePair;

class AnalyticsController extends Controller
{
    public function index()
    {
        // Distribusi compatibility score (bucket per 10)
        $scoreDist = DB::table('couple_pairs')
            ->select(
                DB::raw('FLOOR(compatibility_score / 10) * 10 AS bucket'),
                DB::raw('COUNT(*) AS total')
            )
            ->groupBy('bucket')
            ->orderBy('bucket')
            ->get();

        // Distribusi love language Person A
        $loveLangA = DB::table('couple_pairs')
            ->select('a_love_language', DB::raw('COUNT(*) AS total'))
            ->groupBy('a_love_language')
            ->orderByDesc('total')
            ->get();

        // Distribusi love language Person B
        $loveLangB = DB::table('couple_pairs')
            ->select('b_love_language', DB::raw('COUNT(*) AS total'))
            ->groupBy('b_love_language')
            ->orderByDesc('total')
            ->get();

        // Rata-rata compatibility score per career field
        $scoreByCareer = DB::table('couple_pairs')
            ->select('a_career_field', DB::raw('AVG(compatibility_score) AS avg_score'))
            ->groupBy('a_career_field')
            ->orderByDesc('avg_score')
            ->get();

        // Distribusi relationship longevity (bucket per 12 bulan)
        $longevityDist = DB::table('couple_pairs')
            ->select(
                DB::raw('FLOOR(relationship_longevity_months / 12) * 12 AS bucket'),
                DB::raw('COUNT(*) AS total')
            )
            ->groupBy('bucket')
            ->orderBy('bucket')
            ->get();

        // Compatible vs Not Compatible
        $compatibleRate = [
            'compatible'     => CouplePair::where('compatible', true)->count(),
            'not_compatible' => CouplePair::where('compatible', false)->count(),
        ];

        // Top career fields (compatible)
        $topCompatibleCareers = DB::table('couple_pairs')
            ->select('a_career_field', DB::raw('COUNT(*) AS total'))
            ->where('compatible', true)
            ->groupBy('a_career_field')
            ->orderByDesc('total')
            ->limit(8)
            ->get();

        return view('analytics.index', compact(
            'scoreDist', 'loveLangA', 'loveLangB',
            'scoreByCareer', 'longevityDist',
            'compatibleRate', 'topCompatibleCareers'
        ));
    }
}
