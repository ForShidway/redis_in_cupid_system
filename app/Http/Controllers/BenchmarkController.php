<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use App\Models\CouplePair;

class BenchmarkController extends Controller
{
    public function index()
    {
        $benchmarks = [];
        return view('benchmark.index', compact('benchmarks'));
    }

    public function run()
    {
        // Flush cache agar benchmark dimulai dari MISS
        Cache::forget('bench:count_all');
        Cache::forget('bench:avg_score');
        Cache::forget('bench:filter_compatible');
        Cache::forget('bench:group_career');
        Cache::forget('bench:complex_search');

        $benchmarks = [];

        // =============================================
        // Benchmark 1: COUNT all pairs
        // =============================================
        // MySQL
        $startMySQL = microtime(true);
        $count = DB::table('couple_pairs')->count();
        $mysqlTime = round((microtime(true) - $startMySQL) * 1000, 2);

        // Redis (MISS pertama, simpan ke cache)
        $startRedis = microtime(true);
        $countCached = Cache::remember('bench:count_all', 3600, fn() =>
            DB::table('couple_pairs')->count()
        );
        $redisMissTime = round((microtime(true) - $startRedis) * 1000, 2);

        // Redis HIT (ambil dari cache)
        $startRedisHit = microtime(true);
        $countHit = Cache::get('bench:count_all');
        $redisHitTime = round((microtime(true) - $startRedisHit) * 1000, 2);

        $benchmarks[] = [
            'name'          => 'COUNT all pairs',
            'query'         => 'SELECT COUNT(*) FROM couple_pairs',
            'result'        => "{$count} rows",
            'mysql_time'    => $mysqlTime,
            'redis_miss'    => $redisMissTime,
            'redis_hit'     => $redisHitTime,
            'speedup'       => $mysqlTime > 0 ? round($mysqlTime / max($redisHitTime, 0.01), 1) : 0,
        ];

        // =============================================
        // Benchmark 2: AVG compatibility_score
        // =============================================
        Cache::forget('bench:avg_score');

        $startMySQL = microtime(true);
        $avg = DB::table('couple_pairs')->avg('compatibility_score');
        $mysqlTime = round((microtime(true) - $startMySQL) * 1000, 2);

        $startRedis = microtime(true);
        Cache::remember('bench:avg_score', 3600, fn() =>
            DB::table('couple_pairs')->avg('compatibility_score')
        );
        $redisMissTime = round((microtime(true) - $startRedis) * 1000, 2);

        $startRedisHit = microtime(true);
        Cache::get('bench:avg_score');
        $redisHitTime = round((microtime(true) - $startRedisHit) * 1000, 2);

        $benchmarks[] = [
            'name'          => 'AVG compatibility_score',
            'query'         => 'SELECT AVG(compatibility_score) FROM couple_pairs',
            'result'        => round($avg, 4),
            'mysql_time'    => $mysqlTime,
            'redis_miss'    => $redisMissTime,
            'redis_hit'     => $redisHitTime,
            'speedup'       => $mysqlTime > 0 ? round($mysqlTime / max($redisHitTime, 0.01), 1) : 0,
        ];

        // =============================================
        // Benchmark 3: Filter compatible + ORDER + LIMIT
        // =============================================
        Cache::forget('bench:filter_compatible');

        $startMySQL = microtime(true);
        $filtered = DB::table('couple_pairs')
            ->where('compatible', true)
            ->orderByDesc('compatibility_score')
            ->limit(50)->get();
        $mysqlTime = round((microtime(true) - $startMySQL) * 1000, 2);

        $startRedis = microtime(true);
        Cache::remember('bench:filter_compatible', 3600, fn() =>
            DB::table('couple_pairs')
                ->where('compatible', true)
                ->orderByDesc('compatibility_score')
                ->limit(50)->get()
        );
        $redisMissTime = round((microtime(true) - $startRedis) * 1000, 2);

        $startRedisHit = microtime(true);
        Cache::get('bench:filter_compatible');
        $redisHitTime = round((microtime(true) - $startRedisHit) * 1000, 2);

        $benchmarks[] = [
            'name'          => 'Filter compatible=1 ORDER BY score LIMIT 50',
            'query'         => 'SELECT * FROM couple_pairs WHERE compatible=1 ORDER BY compatibility_score DESC LIMIT 50',
            'result'        => count($filtered) . ' rows',
            'mysql_time'    => $mysqlTime,
            'redis_miss'    => $redisMissTime,
            'redis_hit'     => $redisHitTime,
            'speedup'       => $mysqlTime > 0 ? round($mysqlTime / max($redisHitTime, 0.01), 1) : 0,
        ];

        // =============================================
        // Benchmark 4: GROUP BY career_field
        // =============================================
        Cache::forget('bench:group_career');

        $startMySQL = microtime(true);
        $grouped = DB::table('couple_pairs')
            ->select('a_career_field', DB::raw('COUNT(*) as total, AVG(compatibility_score) as avg_score'))
            ->groupBy('a_career_field')->get();
        $mysqlTime = round((microtime(true) - $startMySQL) * 1000, 2);

        $startRedis = microtime(true);
        Cache::remember('bench:group_career', 3600, fn() =>
            DB::table('couple_pairs')
                ->select('a_career_field', DB::raw('COUNT(*) as total, AVG(compatibility_score) as avg_score'))
                ->groupBy('a_career_field')->get()
        );
        $redisMissTime = round((microtime(true) - $startRedis) * 1000, 2);

        $startRedisHit = microtime(true);
        Cache::get('bench:group_career');
        $redisHitTime = round((microtime(true) - $startRedisHit) * 1000, 2);

        $benchmarks[] = [
            'name'          => 'GROUP BY career_field (COUNT + AVG)',
            'query'         => 'SELECT a_career_field, COUNT(*), AVG(score) FROM couple_pairs GROUP BY career_field',
            'result'        => count($grouped) . ' groups',
            'mysql_time'    => $mysqlTime,
            'redis_miss'    => $redisMissTime,
            'redis_hit'     => $redisHitTime,
            'speedup'       => $mysqlTime > 0 ? round($mysqlTime / max($redisHitTime, 0.01), 1) : 0,
        ];

        // =============================================
        // Benchmark 5: Complex multi-filter search
        // =============================================
        Cache::forget('bench:complex_search');

        $startMySQL = microtime(true);
        $complex = DB::table('couple_pairs')
            ->where('a_location', 'Urban')
            ->where('compatible', true)
            ->where('compatibility_score', '>=', 70)
            ->orderByDesc('relationship_longevity_months')
            ->limit(50)->get();
        $mysqlTime = round((microtime(true) - $startMySQL) * 1000, 2);

        $startRedis = microtime(true);
        Cache::remember('bench:complex_search', 3600, fn() =>
            DB::table('couple_pairs')
                ->where('a_location', 'Urban')
                ->where('compatible', true)
                ->where('compatibility_score', '>=', 70)
                ->orderByDesc('relationship_longevity_months')
                ->limit(50)->get()
        );
        $redisMissTime = round((microtime(true) - $startRedis) * 1000, 2);

        $startRedisHit = microtime(true);
        Cache::get('bench:complex_search');
        $redisHitTime = round((microtime(true) - $startRedisHit) * 1000, 2);

        $benchmarks[] = [
            'name'          => 'Multi-filter: Urban + compatible + score≥70',
            'query'         => "WHERE a_location='Urban' AND compatible=1 AND score>=70 ORDER BY longevity DESC LIMIT 50",
            'result'        => count($complex) . ' rows',
            'mysql_time'    => $mysqlTime,
            'redis_miss'    => $redisMissTime,
            'redis_hit'     => $redisHitTime,
            'speedup'       => $mysqlTime > 0 ? round($mysqlTime / max($redisHitTime, 0.01), 1) : 0,
        ];

        return view('benchmark.index', compact('benchmarks'));
    }

    /** Flush semua cache Cupid */
    public function flush()
    {
        $keys = [
            'cupid:dashboard:stats', 'cupid:dashboard:education',
            'cupid:dashboard:career', 'cupid:dashboard:love_lang',
            'cupid:analytics:score_dist', 'cupid:analytics:love_lang_a',
            'cupid:analytics:love_lang_b', 'cupid:analytics:score_by_career',
            'cupid:analytics:longevity_dist', 'cupid:analytics:compatible_rate',
            'cupid:analytics:top_careers', 'cupid:options:careers',
            'cupid:options:love_langs',
        ];
        foreach ($keys as $key) {
            Cache::forget($key);
        }

        return back()->with('success', 'Cache Redis berhasil dihapus! Semua data akan diambil ulang dari MySQL.');
    }
}
