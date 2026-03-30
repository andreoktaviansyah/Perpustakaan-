<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'is_active',
        'foto',
        'is_online',
        'last_activity',
        'penalty_points',
        'max_borrow_limit',
        'max_borrow_days',
        'penalty_reset_at',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'last_activity' => 'datetime',
            'is_online' => 'boolean',
            'is_active' => 'boolean',
            'penalty_reset_at' => 'datetime',
        ];
    }

    /**
     * Check if user is currently online
     * User is considered online if they were active in the last 5 minutes
     */
    public function isOnline()
    {
        return $this->is_online && 
               $this->last_activity && 
               $this->last_activity->diffInMinutes(now()) < 5;
    }

    /**
     * Get online status with automatic offline detection
     */
    public function getOnlineStatusAttribute()
    {
        return $this->isOnline();
    }

    /**
     * Check if user can borrow books
     */
    public function canBorrow()
    {
        // Jika poin penalty >= 10, user tidak bisa pinjam
        return $this->penalty_points < 10;
    }

    /**
     * Get penalty status message
     */
    public function getPenaltyStatusMessage()
    {
        if ($this->penalty_points >= 10) {
            return 'Akun Anda disuspend karena terlalu banyak keterlambatan. Hubungi petugas untuk reset poin.';
        } elseif ($this->penalty_points >= 7) {
            return 'Peringatan: Poin penalty Anda tinggi. Kembalikan buku tepat waktu untuk menghindari suspend.';
        } elseif ($this->penalty_points >= 1) {
            return 'Perhatian: Anda memiliki keterlambatan. Batas peminjaman Anda dikurangi menjadi maksimal 5 hari.';
        }
        return null;
    }

    /**
     * Add penalty points for late return
     */
    public function addPenalty($days)
    {
        $this->penalty_points += $days;
        
        // Kurangi limit peminjaman jika poin tinggi
        if ($this->penalty_points >= 7) {
            $this->max_borrow_limit = 1;
            $this->max_borrow_days = 5;
        } elseif ($this->penalty_points >= 4) {
            $this->max_borrow_limit = 2;
            $this->max_borrow_days = 5;
        } elseif ($this->penalty_points >= 1) {
            $this->max_borrow_limit = 3;
            $this->max_borrow_days = 5;
        }
        
        $this->save();
    }

    /**
     * Reset penalty points (by admin/petugas)
     */
    public function resetPenalty()
    {
        $this->penalty_points = 0;
        $this->max_borrow_limit = 3;
        $this->max_borrow_days = 10;
        $this->penalty_reset_at = now();
        $this->save();
    }
}
