<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use Notifiable;

    protected $fillable = ['name', 'email', 'password', 'role', 'phone', 'active', 'company_id'];

    protected $hidden = ['password', 'remember_token'];

    protected $casts = ['password' => 'hashed', 'active' => 'boolean', 'email_verified_at' => 'datetime'];

    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class);
    }

    /** Super Admin who is not tied to a company: can open every company's data. */
    public function isPlatformAdmin(): bool
    {
        return $this->role === 'Super Admin' && empty($this->company_id);
    }

    public function canGroup(string $group): bool
    {
        return in_array($group, config('bvinfy.roles')[$this->role] ?? [], true);
    }

    public function isAdmin(): bool
    {
        return $this->canGroup('admin');
    }

    public function readOnly(): bool
    {
        return $this->role === 'Auditor';
    }

    public function sensitive(): bool
    {
        return in_array($this->role, config('bvinfy.sensitive_roles'), true);
    }
}
