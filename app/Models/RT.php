<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RT extends Model
{
    use HasFactory;

    protected $table = 'rts';
    protected $fillable = ['kelurahan_id', 'rt_number', 'head_name', 'population', 'reports_reported', 'report_type'];

    public function kelurahan(): BelongsTo
    {
        return $this->belongsTo(Kelurahan::class, 'kelurahan_id', 'kelurahan_id');
    }
}
 
