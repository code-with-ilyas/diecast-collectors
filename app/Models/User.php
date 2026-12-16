<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    /**
     * NOTE: 'is_admin' jaan boojh kar fillable mein NAHI hai (P0 Fix 1).
     * Admin sirf AdminSeeder / admin:create command se banta hai —
     * request data se koi khud ko admin nahi bana sakta.
     */
    protected $fillable = [
        'name',
        'email',
        'password',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_admin' => 'boolean',
        ];
    }

    public function isAdmin(): bool
    {
        return $this->is_admin === true;
    }

    /**
     * Profile photo ka public URL. Photo na ho to null —
     * views mein initials wala circle fallback istemal hota hai.
     *
     * NOTE: 'avatar' fillable mein nahi hai; ye sirf
     * ProfileController ke avatar upload flow se set hota hai.
     */
    public function getAvatarUrlAttribute(): ?string
    {
        if (! $this->avatar) {
            return null;
        }

        // Nayi profile photos public/uploads mein hoti hain (seedha asset URL);
        // purani Storage wali photos ka URL bhi chalta rahe.
        if (str_starts_with($this->avatar, 'uploads/')) {
            return asset($this->avatar);
        }

        return \Illuminate\Support\Facades\Storage::disk('public')->url($this->avatar);
    }

    /**
     * Naam ke initials (masalan "Faizan Niaz" -> "FN").
     * Avatar na ho to circle mein ye dikhte hain.
     */
    public function getInitialsAttribute(): string
    {
        $parts = array_filter(explode(' ', trim((string) $this->name)));

        if (empty($parts)) {
            return '?';
        }

        $first = mb_strtoupper(mb_substr(reset($parts), 0, 1));
        $last = count($parts) > 1 ? mb_strtoupper(mb_substr(end($parts), 0, 1)) : '';

        return $first . $last;
    }

}