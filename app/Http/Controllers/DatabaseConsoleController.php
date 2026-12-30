<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Carbon;

class DatabaseConsoleController extends Controller
{
    private const COLLECTIONS = [
        'users',
        'posts',
        'categories',
        'comments',
        'likes',
        'bookmarks',
        'follows',
        'reports',
        'sessions_api',
    ];

    public function index(Request $request)
    {
        if (!app()->environment('local')) {
            abort(404);
        }

        $collection = $request->query('collection', 'users');
        if (!in_array($collection, self::COLLECTIONS, true)) {
            $collection = 'users';
        }

        $collections = collect(self::COLLECTIONS)->map(fn (string $name) => [
            'name' => $name,
            'count' => Schema::hasTable($name) ? DB::table($name)->count() : 0,
        ]);

        $rows = Schema::hasTable($collection)
            ? DB::table($collection)->latest()->limit(100)->get()
            : collect();

        if ($rows->isNotEmpty()) {
            $columns = array_keys((array) $rows->first());
        } elseif (Schema::hasTable($collection)) {
            $columns = Schema::getColumnListing($collection);
        } else {
            $columns = [];
        }

        $now = Carbon::now()->startOfDay();
        $activity = collect(range(13, 0))->map(function (int $daysAgo) use ($now) {
            $date = $now->copy()->subDays($daysAgo);

            return [
                'date' => $date->format('d M'),
                'users' => $this->countForDate('users', $date),
                'posts' => $this->countForDate('posts', $date),
                'comments' => $this->countForDate('comments', $date),
            ];
        });

        $postStatuses = collect(['published', 'draft', 'unpublished'])->map(fn (string $status) => [
            'name' => ucfirst($status),
            'count' => Schema::hasTable('posts') ? DB::table('posts')->where('status', $status)->count() : 0,
        ]);

        $totals = [
            'users' => Schema::hasTable('users') ? DB::table('users')->count() : 0,
            'posts' => Schema::hasTable('posts') ? DB::table('posts')->count() : 0,
            'comments' => Schema::hasTable('comments') ? DB::table('comments')->count() : 0,
            'reports' => Schema::hasTable('reports') ? DB::table('reports')->count() : 0,
        ];

        return view('admin-console', compact(
            'collections',
            'collection',
            'rows',
            'columns',
            'activity',
            'postStatuses',
            'totals'
        ));
    }

    private function countForDate(string $table, Carbon $date): int
    {
        if (!Schema::hasTable($table)) {
            return 0;
        }

        return DB::table($table)
            ->whereDate('created_at', $date->toDateString())
            ->count();
    }
}
