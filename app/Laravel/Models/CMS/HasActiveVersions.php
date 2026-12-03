<?php

namespace App\Laravel\Models\CMS;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

trait HasActiveVersions
{
    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    public function scopeNewestFirst(Builder $query): Builder
    {
        return $query->orderByDesc('created_at')->orderByDesc('id');
    }

    public static function latestActiveForSection(string $section): ?Model
    {
        return static::query()
            ->active()
            ->where('section', $section)
            ->newestFirst()
            ->first();
    }

    public static function latestActiveBySection(?array $sections = null): Collection
    {
        $query = static::query()->active()->newestFirst();

        if ($sections !== null) {
            $query->whereIn('section', $sections);
        }

        return $query->get()->unique('section')->keyBy('section');
    }
}
