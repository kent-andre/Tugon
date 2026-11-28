<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/** One phone (browser) a resident turned on notifications for. Used by App\Jobs\SendResidentPush. */
class PushSubscription extends Model
{
    protected $fillable = ['resident_id', 'endpoint', 'public_key', 'auth_token'];

    protected $hidden = ['public_key', 'auth_token'];

    public function resident(): BelongsTo
    {
        return $this->belongsTo(Resident::class);
    }
}
