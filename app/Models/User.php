<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable(['username', 'email', 'password_hash', 'role', 'email_verified_at', 'user_type', 'user_type_color', 'full_name', 'phone_number', 'last_seen_at'])]
#[Hidden(['password_hash', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    protected $primaryKey = 'user_id';

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'password_hash' => 'hashed',
            'role' => 'string',
            'email_verified_at' => 'datetime',
            'created_at' => 'datetime',
            'updated_at' => 'datetime',
            'user_type' => 'string',
            'user_type_color' => 'string',
        ];
    }

    /**
     * Get the password for the user.
     */
    public function getAuthPassword(): string
    {
        return $this->password_hash;
    }

    /**
     * Helper untuk mengecek apakah user adalah Admin atau Super Admin.
     */
    public function isAdmin(): bool
    {
        return in_array(strtolower($this->role), ['admin', 'super_admin']);
    }

    /**
     * Get the reports assigned to this user.
     */
    public function assignedReports(): HasMany
    {
        return $this->hasMany(Reps::class, 'assigned_to', 'user_id');
    }

    /**
     * Get the activity logs for this user.
     */
    public function activities(): HasMany
    {
        return $this->hasMany(RepsActivity::class, 'user_id', 'user_id');
    }
}