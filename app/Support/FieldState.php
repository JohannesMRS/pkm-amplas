<?php

namespace App\Support;

use Illuminate\Support\ViewErrorBag;

/**
 * Keeps a form field's id, error and description in step across the field and its control.
 */
class FieldState
{
    public readonly string $id;

    public readonly ?string $error;

    public readonly ?string $describedBy;

    public function __construct(string $name, ?ViewErrorBag $errors = null, string $bag = 'default', ?string $hint = null)
    {
        $key = str_replace(['[]', '[', ']'], ['', '.', ''], $name);

        $this->id = str_replace(['.', '_'], '-', $key);
        $this->error = $errors?->getBag($bag)->first($key) ?: null;
        $this->describedBy = implode(' ', array_filter([
            $hint ? "{$this->id}-hint" : null,
            $this->error ? "{$this->id}-error" : null,
        ])) ?: null;
    }
}
