<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Str;
use Laravel\Fortify\TwoFactorAuthenticatable;

#[Fillable(['name', 'apellidos', 'email', 'password', 'rol', 'jerarquia', 'fecha_nacimiento', 'activo'])]
#[Hidden(['password', 'two_factor_secret', 'two_factor_recovery_codes', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable, TwoFactorAuthenticatable, SoftDeletes;

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'fecha_nacimiento'  => 'date',
            'activo'            => 'boolean',
            'password'          => 'hashed',
        ];
    }

    public function initials(): string
    {
        return Str::of($this->name)
            ->explode(' ')
            ->take(2)
            ->map(fn ($word) => Str::substr($word, 0, 1))
            ->implode('');
    }

    public function getPermisosCache(): \Illuminate\Database\Eloquent\Collection
    {
        if (!$this->relationLoaded('permisos')) {
            $this->load('permisos.permiso');
        }
        return $this->permisos;
    }

    public function tienePermiso(string $permiso, ?string $contextoTipo = null, ?int $contextoId = null): bool
    {
        return $this->getPermisosCache()->contains(function ($pu) use ($permiso, $contextoTipo, $contextoId) {
            if ($pu->permiso->nombre !== $permiso) return false;
            if ($contextoTipo === null) return $pu->contexto_tipo === null;
            return $pu->contexto_tipo === $contextoTipo && $pu->contexto_id === $contextoId;
        });
    }

    public function cursos()                   { return $this->hasMany(Curso::class, 'tutor_id'); }
    public function matriculas()               { return $this->hasMany(Matricula::class); }
    public function franjasImpartidas()        { return $this->hasMany(FranjaHoraria::class, 'teacher_id'); }
    public function permisos()                 { return $this->hasMany(PermisoUsuario::class); }
    public function anotaciones()              { return $this->hasMany(AnotacionPersonal::class); }
    public function modificacionesCreadas()    { return $this->hasMany(ModificacionHorario::class, 'created_by'); }
    public function preferenciasNotificacion() { return $this->hasOne(PreferenciasNotificacion::class); }
}