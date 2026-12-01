<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PageContent extends Model
{
    protected $fillable = ['page', 'key', 'value', 'label'];

    /**
     * Get a content value by page and key.
     */
    public static function get(string $page, string $key, string $default = ''): string
    {
        $content = static::where('page', $page)->where('key', $key)->first();
        return $content && $content->value ? $content->value : $default;
    }

    /**
     * Set (create or update) a content value.
     */
    public static function set(string $page, string $key, ?string $value): void
    {
        static::updateOrCreate(
            ['page' => $page, 'key' => $key],
            ['value' => $value]
        );
    }
}