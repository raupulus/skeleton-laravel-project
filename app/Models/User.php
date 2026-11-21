<?php

namespace App\Models;

use App\Casts\SafeRoleCast;
use App\Enums\Role;
use App\Traits\CleansUpStorageFiles;
use App\Traits\InvalidatesAdminDashboardCache;
use Carbon\Carbon;
use Filament\Models\Contracts\FilamentUser;
use Filament\Panel;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

/**
 * Modelo de usuario de la plataforma.
 * Soporta roles (superadmin, admin, user), autenticación API con Sanctum
 * y acceso a los paneles Filament según el rol asignado.
 *
 * @property int $id Identificador único del usuario
 * @property string $name Nombre completo
 * @property string $email Correo electrónico
 * @property Carbon|null $email_verified_at Fecha de verificación del email
 * @property string $password Hash de la contraseña
 * @property Role|null $role Rol asignado (SuperAdmin, Admin, User)
 * @property string|null $avatar Ruta del avatar en almacenamiento
 * @property bool $is_active Estado de activación
 * @property string|null $remember_token Token de sesión recordada
 * @property Carbon|null $created_at Fecha de registro
 * @property Carbon|null $updated_at Fecha de última modificación
 * @property Carbon|null $deleted_at Fecha de eliminación lógica
 * @property-read string|null $avatar_url URL dinámica del avatar
 * @property-read Collection<int, Page> $pages Páginas creadas
 * @property-read Collection<int, Post> $posts Posts creados
 *
 * @method static Builder<User> active() Filtra usuarios activos
 * @method static Builder<User> byRole(Role $role) Filtra usuarios por rol
 * @method static Builder<User> admins() Filtra administradores y superadministradores
 */
class User extends Authenticatable implements FilamentUser, MustVerifyEmail
{
    use CleansUpStorageFiles, HasApiTokens, HasFactory, InvalidatesAdminDashboardCache, Notifiable, SoftDeletes;

    /** @var array<int, string> Atributos de archivo gestionados en storage público */
    protected array $storageAttributes = ['avatar'];

    /** @var list<string> Campos asignables en masa (role e is_active se asignan de forma explícita) */
    protected $fillable = [
        'name', 'email', 'password', 'avatar',
    ];

    /** @var array<string, mixed> Valores predeterminados al instanciar en modo estricto */
    protected $attributes = [
        'role' => Role::User->value,
        'is_active' => true,
    ];

    /** @var list<string> Campos ocultos en la serialización JSON */
    protected $hidden = [
        'password', 'remember_token',
    ];

    /**
     * Eventos del ciclo de vida del modelo para seguridad, normalización y limpieza.
     */
    protected static function booted(): void
    {
        static::saving(function (self $user): void {
            if (! empty($user->email)) {
                $user->email = mb_strtolower(trim($user->email));
            }

            // Bloquear escalada o modificación de otros administradores por parte de un no-SuperAdmin
            $actor = auth()->user() ?? auth('sanctum')->user();
            if ($actor instanceof self && ! $actor->isSuperAdmin()) {
                $originalRole = $user->getOriginal('role');
                $wasAdmin = $originalRole instanceof Role
                    ? $originalRole->isAdmin()
                    : in_array($originalRole, [Role::SuperAdmin->value, Role::Admin->value], true);

                if ($user->isDirty('role') && ($user->role?->isAdmin() ?? false)) {
                    throw new AuthorizationException('Solo un SuperAdmin puede asignar roles administrativos.');
                }

                if ($user->exists && $wasAdmin && $actor->id !== $user->id) {
                    throw new AuthorizationException('Solo un SuperAdmin puede modificar cuentas de otros administradores.');
                }
            }
        });

        static::updated(function (self $user): void {
            if ($user->wasChanged('is_active') && ! $user->is_active) {
                $user->tokens()->delete();
            }
        });

        static::deleted(function (self $user): void {
            $user->tokens()->delete();
        });
    }

    /**
     * Definición de los casts de atributos del modelo.
     * Convierte tipos PHP nativos a/desde los valores de la BD.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'role' => SafeRoleCast::class,
            'is_active' => 'boolean',
        ];
    }

    /**
     * Determina si el usuario puede acceder a un panel Filament específico.
     * El panel admin requiere rol admin o superadmin; el panel usuario requiere estar activo.
     *
     * @param  Panel  $panel  El panel Filament al que se intenta acceder
     * @return bool True si el usuario tiene acceso al panel
     */
    public function canAccessPanel(Panel $panel): bool
    {
        if ($panel->getId() === 'admin') {
            return $this->isActiveAdmin();
        }

        // El panel de usuario (/panel) es accesible por cualquier usuario activo
        return $this->is_active && ! $this->isDeleted();
    }

    // =========================================================
    // ACCESSORS
    // =========================================================

    /**
     * Devuelve la URL dinámica y pública del avatar del usuario.
     *
     * @return Attribute<string|null, never>
     */
    protected function avatarUrl(): Attribute
    {
        return Attribute::get(fn (mixed $value, array $attributes): ?string => media_url($attributes['avatar'] ?? null));
    }

    // =========================================================
    // SCOPES — Filtros reutilizables para consultas Eloquent
    // =========================================================

    /**
     * Scope para filtrar solo usuarios activos.
     *
     * @param  Builder<User>  $query
     * @return Builder<User>
     */
    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    /**
     * Scope para filtrar usuarios por rol específico.
     *
     * @param  Builder<User>  $query
     * @param  Role  $role  El rol a filtrar
     * @return Builder<User>
     */
    public function scopeByRole(Builder $query, Role $role): Builder
    {
        return $query->where('role', $role);
    }

    /**
     * Scope para obtener solo usuarios con rol admin o superadmin.
     *
     * @param  Builder<User>  $query
     * @return Builder<User>
     */
    public function scopeAdmins(Builder $query): Builder
    {
        return $query->whereIn('role', [Role::SuperAdmin->value, Role::Admin->value]);
    }

    // =========================================================
    // RELACIONES
    // =========================================================

    /**
     * Relación con las páginas creadas por este usuario.
     *
     * @return HasMany<Page, $this>
     */
    public function pages(): HasMany
    {
        return $this->hasMany(Page::class);
    }

    /**
     * Relación con los posts creados por este usuario.
     *
     * @return HasMany<Post, $this>
     */
    public function posts(): HasMany
    {
        return $this->hasMany(Post::class);
    }

    // =========================================================
    // HELPERS — Métodos de ayuda para verificaciones de rol
    // =========================================================

    /**
     * Comprueba si el usuario tiene el rol de super administrador.
     */
    public function isSuperAdmin(): bool
    {
        return $this->role === Role::SuperAdmin;
    }

    /**
     * Comprueba si el usuario tiene rol de administrador (admin o superadmin).
     */
    public function isAdmin(): bool
    {
        return $this->role?->isAdmin() ?? false;
    }

    /**
     * Comprueba de forma segura (compatible con Model::shouldBeStrict) si el usuario está eliminado.
     */
    public function isDeleted(): bool
    {
        return array_key_exists($this->getDeletedAtColumn(), $this->attributes) && $this->trashed();
    }

    /**
     * Comprueba si el usuario es administrador activo y no eliminado.
     */
    public function isActiveAdmin(): bool
    {
        return $this->is_active && ! $this->isDeleted() && $this->isAdmin();
    }

    /**
     * Comprueba si el usuario es superadministrador activo y no eliminado.
     */
    public function isActiveSuperAdmin(): bool
    {
        return $this->is_active && ! $this->isDeleted() && $this->isSuperAdmin();
    }
}
