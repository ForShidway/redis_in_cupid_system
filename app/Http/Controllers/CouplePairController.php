<?php

namespace App\Http\Controllers;

use App\Models\CouplePair;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class CouplePairController extends Controller
{
    /** Browse semua data dengan pagination */
    public function index(Request $request)
    {
        $query = CouplePair::query();

        // Quick filter dari URL
        if ($request->filled('compatible')) {
            $query->where('compatible', (bool) $request->compatible);
        }

        $pairs = $query->orderBy('pair_id')->paginate(50)->withQueryString();

        return view('pairs.index', compact('pairs'));
    }

    /** Detail satu pasangan - cache 30 menit */
    public function show($id)
    {
        $pair = Cache::remember("cupid:pair:{$id}", 1800, function () use ($id) {
            return CouplePair::where('pair_id', $id)->firstOrFail();
        });

        return view('pairs.show', compact('pair'));
    }

    /** Search & Filter - cache berdasarkan parameter selama 5 menit */
    public function search(Request $request)
    {
        $query = CouplePair::query();

        if ($request->filled('a_location')) {
            $query->where('a_location', $request->a_location);
        }
        if ($request->filled('b_location')) {
            $query->where('b_location', $request->b_location);
        }
        if ($request->filled('a_career_field')) {
            $query->where('a_career_field', $request->a_career_field);
        }
        if ($request->filled('b_career_field')) {
            $query->where('b_career_field', $request->b_career_field);
        }
        if ($request->filled('compatible')) {
            $query->where('compatible', (bool) $request->compatible);
        }
        if ($request->filled('a_age_min')) {
            $query->where('a_age', '>=', (int) $request->a_age_min);
        }
        if ($request->filled('a_age_max')) {
            $query->where('a_age', '<=', (int) $request->a_age_max);
        }
        if ($request->filled('score_min')) {
            $query->where('compatibility_score', '>=', (float) $request->score_min);
        }
        if ($request->filled('score_max')) {
            $query->where('compatibility_score', '<=', (float) $request->score_max);
        }
        if ($request->filled('love_language_a')) {
            $query->where('a_love_language', $request->love_language_a);
        }

        // Buat cache key unik dari parameter search
        $params = $request->only([
            'a_location','b_location','a_career_field','b_career_field',
            'compatible','a_age_min','a_age_max','score_min','score_max',
            'love_language_a','page'
        ]);
        $cacheKey = 'cupid:search:' . md5(serialize($params));

        $results = Cache::remember($cacheKey, 300, function () use ($query) {
            return $query->orderByDesc('compatibility_score')
                         ->paginate(50)
                         ->withQueryString();
        });

        // Cache opsi dropdown selama 1 jam (data statis)
        $locations    = ['Urban', 'Suburban', 'Rural'];
        $careerFields = Cache::remember('cupid:options:careers', 3600, fn() =>
            CouplePair::select('a_career_field')->distinct()->pluck('a_career_field')->sort()->values()
        );
        $loveLanguages = Cache::remember('cupid:options:love_langs', 3600, fn() =>
            CouplePair::select('a_love_language')->distinct()->pluck('a_love_language')->sort()->values()
        );

        return view('pairs.search', compact(
            'results', 'locations', 'careerFields', 'loveLanguages'
        ));
    }
}
