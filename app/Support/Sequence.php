<?php

namespace App\Support;

use Illuminate\Database\Eloquent\Model;

/** Human-readable document numbers: APX-26-0418, INV-26-0388, RCP-26-1102. */
class Sequence
{
    /** @param class-string<Model> $model */
    public static function next(string $prefix, string $model, string $column): string
    {
        $stem = $prefix.'-'.now()->format('y').'-';
        $last = $model::query()->where($column, 'like', $stem.'%')->orderByDesc($column)->value($column);
        $n = $last ? ((int) substr($last, strlen($stem))) + 1 : 1;

        return $stem.str_pad((string) $n, 4, '0', STR_PAD_LEFT);
    }
}
