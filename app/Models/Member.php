<?php

namespace App\Models;

use App\Enums\DueStatus;
use App\Enums\MemberStatus;
use App\Notifications\MemberResetPassword;
use Illuminate\Auth\Passwords\CanResetPassword;
use Illuminate\Contracts\Auth\CanResetPassword as CanResetPasswordContract;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Spatie\Activitylog\Models\Concerns\LogsActivity;
use Spatie\Activitylog\Support\LogOptions;

class Member extends Authenticatable implements CanResetPasswordContract
{
    use CanResetPassword, HasFactory, LogsActivity, Notifiable, SoftDeletes;

    protected $fillable = [
        'member_no', 'first_name', 'last_name', 'national_id', 'email', 'phone',
        'birth_date', 'gender', 'occupation', 'city', 'district', 'address',
        'joined_at', 'status', 'password', 'sms_opt_in', 'email_opt_in',
        'kvkk_accepted_at', 'notes', 'dues_tracking', 'monthly_dues_amount',
    ];

    protected $hidden = ['password', 'remember_token', 'national_id', 'national_id_hash'];

    protected function casts(): array
    {
        return [
            'national_id' => 'encrypted',
            'birth_date' => 'date',
            'joined_at' => 'date',
            'status' => MemberStatus::class,
            'password' => 'hashed',
            'dues_tracking' => 'boolean',
            'monthly_dues_amount' => 'decimal:2',
            'sms_opt_in' => 'boolean',
            'email_opt_in' => 'boolean',
            'kvkk_accepted_at' => 'datetime',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function (Member $member) {
            $member->member_no ??= static::nextMemberNo();
        });

        static::saving(function (Member $member) {
            if ($member->isDirty('national_id')) {
                $member->national_id_hash = filled($member->national_id)
                    ? static::hashNationalId($member->national_id)
                    : null;
            }

            if ($member->isDirty('phone') && filled($member->phone)) {
                $member->phone = static::normalizePhone($member->phone);
            }
        });
    }

    public static function hashNationalId(string $nationalId): string
    {
        return hash_hmac('sha256', trim($nationalId), config('app.key'));
    }

    /** Telefonu 5XXXXXXXXX biçimine indirger. */
    public static function normalizePhone(string $phone): string
    {
        $digits = preg_replace('/\D+/', '', $phone);

        return strlen($digits) > 10 ? substr($digits, -10) : $digits;
    }

    public static function nextMemberNo(): string
    {
        $last = static::withTrashed()->max('id') ?? 0;

        return str_pad((string) ($last + 1), 5, '0', STR_PAD_LEFT);
    }

    public function scopeWhereNationalId(Builder $query, string $nationalId): Builder
    {
        return $query->where('national_id_hash', static::hashNationalId($nationalId));
    }

    public function fullName(): Attribute
    {
        return Attribute::get(fn () => "{$this->first_name} {$this->last_name}");
    }

    public function maskedNationalId(): Attribute
    {
        return Attribute::get(fn () => $this->national_id
            ? substr($this->national_id, 0, 3).'*****'.substr($this->national_id, -3)
            : null);
    }

    public function dues(): HasMany
    {
        return $this->hasMany(Due::class);
    }

    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class);
    }

    public function unpaidDues(): HasMany
    {
        return $this->dues()->whereIn('status', DueStatus::unpaid())->orderBy('due_date');
    }

    public function outstandingBalance(): float
    {
        return (float) $this->unpaidDues()->sum('amount');
    }

    public function canLogin(): bool
    {
        return in_array($this->status, [MemberStatus::Active, MemberStatus::Passive], true)
            && filled($this->password);
    }

    public function sendPasswordResetNotification($token): void
    {
        $this->notify(new MemberResetPassword($token));
    }

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logOnly(['first_name', 'last_name', 'email', 'phone', 'status'])
            ->logOnlyDirty();
    }
}
