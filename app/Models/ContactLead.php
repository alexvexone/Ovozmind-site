<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ContactLead extends Model
{
    protected $guarded = ['id'];

    protected $hidden = ['submission_key', 'deduplication_key'];

    protected function casts(): array
    {
        return ['consent_accepted_at' => 'datetime', 'operators_count' => 'integer'];
    }
}
