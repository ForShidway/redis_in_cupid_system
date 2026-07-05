<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;
use App\Models\CouplePair;

class BenchmarkController extends Controller
{
    public function index()
    {
        $results = [];
        return view('benchmark.index', compact('results'));
    }

    public function run()
    {
        $benchmarks = [];

        // --- Benchmark 1: Count all ---
        $start = microtime(true);
        $count = DB::table('couple_pairs')->count();
        $benchmarks[] = [
            'name'   => 'COUNT all pairs',
            'query'  => 'SELECT COUNT(*) FROM couple_pairs',
            'time_ms' => round((microtime(true) - $start) * 1000, 2),
            'result' => "{$count} rows",
            'source' => 'MySQL',
        ];

        // --- Benchmark 2: Average compatibility score ---
        $start = microtime(true);
        $avg = DB::table('couple_pairs')->avg('compatibility_score');
        $benchmarks[] = [
            'name'   => 'AVG compatibility_score',
            'query'  => 'SELECT AVG(compatibility_score) FROM couple_pairs',
            'time_ms' => round((microtime(true) - $start) * 1000, 2),
            'result' => round($avg, 4),
            'source' => 'MySQL',
        ];

        // --- Benchmark 3: Filter by compatible + paginate ---
        $start = microtime(true);
        $filtered = DB::table('couple_pairs')
            ->where('compatible', true)
            ->orderByDesc('compatibility_score')
            ->limit(50)
            ->get();
        $benchmarks[] = [
            'name'   => 'Filter compatible=1 ORDER BY score LIMIT 50',
            'query'  => 'SELECT * FROM couple_pairs WHERE compatible=1 ORDER BY compatibility_score DESC LIMIT 50',
            'time_ms' => round((microtime(true) - $start) * 1000, 2),
            'result' => count($filtered) . ' rows',
            'source' => 'MySQL',
        ];

        // --- Benchmark 4: Group by career field ---
        $start = microtime(true);
        $grouped = DB::table('couple_pairs')
            ->select('a_career_field', DB::raw('COUNT(*) as total, AVG(compatibility_score) as avg_score'))
            ->groupBy('a_career_field')
            ->get();
        $benchmarks[] = [
            'name'   => 'GROUP BY career_field',
            'query'  => 'SELECT a_career_field, COUNT(*), AVG(compatibility_score) FROM couple_pairs GROUP BY a_career_field',
            'time_ms' => round((microtime(true) - $start) * 1000, 2),
            'result' => count($grouped) . ' groups',
            'source' => 'MySQL',
        ];

        // --- Benchmark 5: Complex search (multi-filter) ---
        $start = microtime(true);
        $complex = DB::table('couple_pairs')
            ->where('a_location', 'Urban')
            ->where('compatible', true)
            ->where('compatibility_score', '>=', 70)
            ->orderByDesc('relationship_longevity_months')
            ->limit(50)
            ->get();
        $benchmarks[] = [
            'name'   => 'Multi-filter: Urban + compatible + score≥70',
            'query'  => "SELECT * FROM couple_pairs WHERE a_location='Urban' AND compatible=1 AND compatibility_score>=70 ORDER BY relationship_longevity_months DESC LIMIT 50",
            'time_ms' => round((microtime(true) - $start) * 1000, 2),
            'result' => count($complex) . ' rows',
            'source' => 'MySQL',
        ];

        return view('benchmark.index', compact('benchmarks'));
    }
}
