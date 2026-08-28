<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class JobOrder extends Model
{
    protected $fillable = [
        'name',
        'email',
        'contact_number',
        'affiliation',
        'address',
        'status',
        'reason',
        'submitted_at',
        'retrieved_at',
    ];
    public function items() {
        return $this->hasMany(JobOrderItem::class);
    }
}
