<?php

namespace App\Http\Controllers;

use App\Models\CouplePair;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        // Cache stats dashboard selama 10 menit
        $stats = Cache::remember('cupid:dashboard:stats', 600, function () {
            return [
                'total'          => CouplePair::count(),
                'compatible'     => CouplePair::where('compatible', true)->count(),
                'not_compatible' => CouplePair::where('compatible', false)->count(),
                'avg_score'      => round(CouplePair::avg('compatibility_score'), 2),
                'avg_longevity'  => round(CouplePair::avg('relationship_longevity_months'), 1),
            ];
        });

        // Cache distribusi pendidikan selama 10 menit
        $educationDist = Cache::remember('cupid:dashboard:education', 600, function () {
            return DB::table('couple_pairs')
                ->select('a_education', DB::raw('count(*) as total'))
                ->groupBy('a_education')
                ->orderBy('a_education')
                ->get()
                ->map(fn($r) => [
                    'label' => CouplePair::educationLabel($r->a_education),
                    'total' => $r->total,
                ]);
        });

        // Cache distribusi career selama 10 menit
        $careerDist = Cache::remember('cupid:dashboard:career', 600, function () {
            return DB::table('couple_pairs')
                ->select('a_career_field', DB::raw('count(*) as total'))
                ->groupBy('a_career_field')
                ->orderByDesc('total')
                ->limit(10)
                ->get();
        });

        // Cache distribusi love language selama 10 menit
        $loveLangDist = Cache::remember('cupid:dashboard:love_lang', 600, function () {
            return DB::table('couple_pairs')
                ->select('a_love_language', DB::raw('count(*) as total'))
                ->groupBy('a_love_language')
                ->orderByDesc('total')
                ->get();
        });

        return view('dashboard.index', compact(
            'stats', 'educationDist', 'careerDist', 'loveLangDist'
        ));
    }
}
