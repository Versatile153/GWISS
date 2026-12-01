<?php

namespace App\Support;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

class PageContent
{
    public static function all(string $page): array
    {
        return Cache::rememberForever("page_contents.{$page}", function () use ($page) {
            return DB::table('page_contents')
                ->where('page', $page)
                ->pluck('value', 'key')
                ->toArray();
        });
    }

    public static function flush(string $page): void
    {
        Cache::forget("page_contents.{$page}");
    }
}