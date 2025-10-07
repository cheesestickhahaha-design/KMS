<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The set of supported roles in the application.
     */
    public const ALLOWED_ROLES = ['Dean', 'Faculty', 'Evaluator'];

    protected $fillable = [
        'name',
        'email',
        'role',
        'roles',
        'password',
        'disabled_at',
        'approved_at',
        'rejected_at',
        'rejection_reason',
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
            'disabled_at' => 'datetime',
            'approved_at' => 'datetime',
            'rejected_at' => 'datetime',
            'roles' => 'array',
        ];
    }

    public function isDisabled(): bool
    {
        return $this->disabled_at !== null;
    }

    public function isApproved(): bool
    {
        return $this->approved_at !== null && $this->rejected_at === null;
    }

    public function isRejected(): bool
    {
        return $this->rejected_at !== null;
    }

    public function scopeActive($query)
    {
        return $query->whereNull('disabled_at');
    }

    /**
     * Return all roles assigned to this user.
     * Falls back to the active role if the roles array is empty.
     */
    public function availableRoles(): array
    {
        $roles = is_array($this->roles) ? $this->roles : [];
        if (empty($roles) && !empty($this->role)) {
            $roles = [$this->role];
        }

        // Ensure roles are valid and normalized
        $validRoles = array_values(array_intersect(self::ALLOWED_ROLES, $roles));
        return $validRoles;
    }

    /** Check if user has the given role among assigned roles. */
    public function hasRole(string $role): bool
    {
        return in_array($role, $this->availableRoles(), true);
    }

    /**
     * Switch the user's active role. Persists immediately.
     */
    public function switchRole(string $role): void
    {
        if (!$this->hasRole($role)) {
            throw new \InvalidArgumentException('User does not have the requested role.');
        }

        $this->role = $role;
        $this->save();
    }
}