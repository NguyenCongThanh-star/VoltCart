<?php

namespace App\Http\Controllers;

use Illuminate\Support\Str;

abstract class Controller
{
    /**
     * A URL slug made from $name that no row of $model uses yet: "iphone-16", then "iphone-16-2", ...
     *
     * @param  class-string<\Illuminate\Database\Eloquent\Model>  $model  a model with a unique "slug" column
     */
    protected function uniqueSlug(string $model, string $name): string
    {
        $base = Str::slug($name) ?: 'item';
        $slug = $base;

        for ($i = 2; $model::where('slug', $slug)->exists(); $i++) {
            $slug = "{$base}-{$i}";
        }

        return $slug;
    }
}
