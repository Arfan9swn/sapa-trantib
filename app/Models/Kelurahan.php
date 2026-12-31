<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Kelurahan extends Model
{
    use HasFactory;

    protected $table = 'kelurahans';
    protected $primaryKey = 'kelurahan_id';

    public $timestamps = true;

    #[Fillable(['nama', 'kode', 'is_active'])]
    protected $fillable = ['nama', 'kode', 'is_active'];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
            'created_at' => 'datetime',
            'updated_at' => 'datetime',
        ];
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function rts(): HasMany
    {
        return $this->hasMany(RT::class, 'kelurahan_id', 'kelurahan_id');
    }

    public function reports(): HasMany
    {
        return $this->hasMany(Reps::class, 'kelurahan_id', 'kelurahan_id');
    }

    public function newResidenceReports(): HasMany
    {
        return $this->hasMany(NewResidenceReport::class, 'kelurahan_id', 'kelurahan_id');
    }
}
