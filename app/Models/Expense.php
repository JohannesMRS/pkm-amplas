<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Expense extends Model
{
    /** The choice that asks for a name of its own. It has to stay in config('laundry.expense_categories'). */
    public const OTHER_CATEGORY = 'Lainnya';

    protected $fillable = [
        'category',
        'amount',
        'note',
    ];

    /**
     * What the money was spent on. Older expenses may not have a title, so they show their category.
     */
    public function title(): string
    {
        return $this->note ?: $this->category;
    }
}
