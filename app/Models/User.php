<?php

namespace App\Models;

use App\Enums\RecordStatus;
use App\Support\AccessCatalog;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    /** @var list<string>|null */
    protected ?array $accessSlugCache = null;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'last_name',
        'phone',
        'email',
        'username',
        'password',
        'status',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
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
            'status' => RecordStatus::class,
        ];
    }

    public function roles(): BelongsToMany
    {
        return $this->belongsToMany(Role::class)
            ->using(RoleUser::class)
            ->withTimestamps()
            ->wherePivotNull('deleted_at');
    }

    public function districts(): HasMany
    {
        return $this->hasMany(District::class);
    }

    public function urbanServiceCategories(): HasMany
    {
        return $this->hasMany(UrbanServiceCategory::class);
    }

    public function urbanServices(): HasMany
    {
        return $this->hasMany(UrbanService::class);
    }

    public function historicalAttractionCategories(): HasMany
    {
        return $this->hasMany(HistoricalAttractionCategory::class);
    }

    public function historicalAttractions(): HasMany
    {
        return $this->hasMany(HistoricalAttraction::class);
    }

    public function scholars(): HasMany
    {
        return $this->hasMany(Scholar::class);
    }

    public function announcementCategories(): HasMany
    {
        return $this->hasMany(AnnouncementCategory::class);
    }

    public function announcements(): HasMany
    {
        return $this->hasMany(Announcement::class);
    }

    public function projectCategories(): HasMany
    {
        return $this->hasMany(ProjectCategory::class);
    }

    public function projects(): HasMany
    {
        return $this->hasMany(Project::class);
    }

    public function projectMedia(): HasMany
    {
        return $this->hasMany(ProjectMedia::class);
    }

    public function mapCategories(): HasMany
    {
        return $this->hasMany(MapCategory::class);
    }

    public function mapLocations(): HasMany
    {
        return $this->hasMany(MapLocation::class);
    }

    public function mapMedia(): HasMany
    {
        return $this->hasMany(MapMedia::class);
    }

    public function rentalCategories(): HasMany
    {
        return $this->hasMany(RentalCategory::class);
    }

    public function rentals(): HasMany
    {
        return $this->hasMany(Rental::class);
    }

    public function safaeiCategories(): HasMany
    {
        return $this->hasMany(SafaeiCategory::class);
    }

    public function licenseOnlineServices(): HasMany
    {
        return $this->hasMany(LicenseOnlineService::class);
    }

    public function socialLinks(): HasMany
    {
        return $this->hasMany(SocialLink::class);
    }

    public function isSuperAdmin(): bool
    {
        return in_array(AccessCatalog::superAdminSlug(), $this->accessSlugs(), true);
    }

    public function allows(string $module, string $action): bool
    {
        if ($this->isSuperAdmin()) {
            return true;
        }

        return in_array($module.'.'.$action, $this->accessSlugs(), true);
    }

    /**
     * @return list<string>
     */
    public function accessSlugs(): array
    {
        if ($this->accessSlugCache === null) {
            $this->accessSlugCache = $this->relationLoaded('roles')
                ? $this->roles->pluck('slug')->filter()->values()->all()
                : $this->roles()->pluck('slug')->filter()->values()->all();
        }

        return $this->accessSlugCache;
    }

    /**
     * @return array<string, list<string>>
     */
    public function permissionMap(): array
    {
        $map = [];

        foreach (AccessCatalog::modules() as $key => $module) {
            $selected = [];

            foreach ($module['actions'] as $action) {
                if (in_array($key.'.'.$action, $this->accessSlugs(), true)) {
                    $selected[] = $action;
                }
            }

            if ($selected !== []) {
                $map[$key] = $selected;
            }
        }

        return $map;
    }

    /**
     * @param  array<string, mixed>  $permissions
     */
    public function syncAccess(string $accountType, array $permissions): void
    {
        $slugs = $accountType === 'super_admin'
            ? [AccessCatalog::superAdminSlug()]
            : AccessCatalog::slugsFromInput($permissions);

        $roleIds = [];

        foreach ($slugs as $slug) {
            $role = Role::withTrashed()->firstOrNew(['slug' => $slug]);

            if ($role->trashed()) {
                $role->restore();
            }

            $role->fill([
                'name' => AccessCatalog::roleLabel($slug),
                'status' => RecordStatus::Active,
            ]);
            $role->save();
            $roleIds[] = (int) $role->id;
        }

        $existing = RoleUser::withTrashed()
            ->where('user_id', $this->id)
            ->orderBy('id')
            ->get()
            ->groupBy('role_id');

        $missing = array_fill_keys($roleIds, true);

        foreach ($existing as $roleId => $pivots) {
            $keep = isset($missing[(int) $roleId]);
            $kept = false;

            foreach ($pivots as $pivot) {
                if ($keep && ! $kept) {
                    if ($pivot->trashed()) {
                        $pivot->restore();
                    }
                    $kept = true;

                    continue;
                }

                if (! $pivot->trashed()) {
                    $pivot->delete();
                }
            }

            unset($missing[(int) $roleId]);
        }

        foreach (array_keys($missing) as $roleId) {
            RoleUser::query()->create([
                'role_id' => $roleId,
                'user_id' => $this->id,
            ]);
        }

        $this->accessSlugCache = null;
        $this->unsetRelation('roles');
    }
}
