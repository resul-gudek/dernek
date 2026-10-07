<?php

namespace App\Models;

use App\Enums\BoardPosition;
use App\Enums\Role;
use Database\Factories\UserFactory;
use Filament\Models\Contracts\FilamentUser;
use Filament\Panel;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Spatie\Permission\Traits\HasRoles;

/**
 * Yönetim paneli kullanıcısı (dernek yöneticileri). Üyeler için bkz. Member.
 */
class User extends Authenticatable implements FilamentUser
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, HasRoles, Notifiable;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
    ];

    /**
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function canAccessPanel(Panel $panel): bool
    {
        return $this->roles()->exists();
    }

    public function isSuperAdmin(): bool
    {
        return $this->hasRole(Role::SuperAdmin->value);
    }

    /** Tüm teşkilatı görüp yönetebilen roller; diğerleri yalnızca kendi birimleriyle sınırlıdır. */
    public function isOrgWide(): bool
    {
        return $this->hasAnyRole([Role::SuperAdmin->value, Role::Manager->value]);
    }

    public function person(): HasOne
    {
        return $this->hasOne(DistrictBoardMember::class);
    }

    /**
     * Kullanıcının bağlı olduğu kişinin başkan/sorumlu, yardımcı veya sekreter olduğu
     * komisyon/birimler ile bunların altındaki tüm birimler.
     *
     * @return list<int>
     */
    public function managedOrgUnitIds(): array
    {
        return once(function () {
            $direct = OrgAssignment::active()
                ->whereIn('position', BoardPosition::managingValues())
                ->whereHas('person', fn ($q) => $q->where('user_id', $this->id))
                ->pluck('org_unit_id')
                ->all();

            return OrgUnit::expandWithDescendants($direct);
        });
    }
}
