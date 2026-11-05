<?php

namespace App\Http\Filters\V1;

class BookFilter extends QueryFilter
{
    public function genre($value)
    {
        return $this->builder->where('genre', $value);
    }

    public function title($value)
    {
        $value = str_replace('*', '%', $value);

        return $this->builder->where('title', 'like', $value);
    }
}