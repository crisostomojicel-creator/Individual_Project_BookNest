<?php

namespace App\Http\Filters\V1;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;

/**
 * Base class for every filter.
 * It turns query-string parameters into query conditions.
 */
abstract class QueryFilter
{
    protected Builder $builder;
    protected Request $request;

    // Columns that clients are allowed to sort by.
    protected array $sortable = [];

    public function __construct(Request $request)
    {
        $this->request = $request;
    }

    public function apply(Builder $builder): Builder
    {
        $this->builder = $builder;

        foreach ($this->request->all() as $key => $value) {
            if (
                $key !== 'apply' &&
                !str_starts_with($key, '__') &&
                method_exists($this, $key)
            ) {
                $this->$key($value);
            }
        }

        return $this->builder;
    }

    /**
     * ?sort=name         ascending
     * ?sort=-createdAt   descending
     * ?sort=status,product   multiple columns
     */
    protected function sort($value): void
    {
        $sortAttributes = explode(',', $value);

        foreach ($sortAttributes as $sortAttribute) {
            $direction = 'asc';

            if (str_starts_with($sortAttribute, '-')) {
                $direction = 'desc';
                $sortAttribute = substr($sortAttribute, 1);
            }

            // Ignore columns that are not allowed.
            if (!in_array($sortAttribute, $this->sortable, true)) {
                continue;
            }

            // Translate public names to actual database columns.
            $columnName = $this->sortable[$sortAttribute]
                ?? $sortAttribute;

            $this->builder->orderBy($columnName, $direction);
        }
    }
}