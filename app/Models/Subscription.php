<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Subscription extends \Laravel\Cashier\Subscription
{
    use HasFactory;

    /**
     * Get the model related to the subscription.
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function owner()
    {
        $model = User::class;
        return $this->belongsTo($model, (new $model)->getForeignKey());
    }
    public function user()
    {
        return $this->belongsTo( User::class);
    }

}
