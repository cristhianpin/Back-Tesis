<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use PHPOpenSourceSaver\JWTAuth\Contracts\JWTSubject;
use Spatie\Permission\Traits\HasRoles;
use App\Core\Traits\JWTModelTrait;

/**
 * @method static create(array $array)
 * @method static where(string $string, mixed $email)
 * @property mixed $name
 * @property mixed $email
 * @property mixed|string $password
 * @property mixed $userDetail
 * @property mixed $clientDetail
 * @property mixed $token_version
 * @property mixed|true $session_status
 */
class User extends Authenticatable implements JWTSubject
{
    use HasRoles, HasFactory, Notifiable, HasUuids, SoftDeletes, JWTModelTrait;
    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'email',
        'password',
        'is_enabled',
        'token_version',
        'session_status'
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
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
    ];
    /**
     * The attributes that should be appended to the model.
     */
    protected $appends = ['role', 'details', 'picture'];

    /**
     * Obtener la imagen del usuario en formato Base64.
     */
    public function getPictureAttribute(): ?string
    {
        $path = public_path('assets/images/img_user.avif');

        if (file_exists($path)) {
            $imageData = file_get_contents($path);
            return 'data:image/avif;base64,' . base64_encode($imageData);
        }

        return null; // Si no existe, retorna null
    }

    /**
     * Obtener el nombre del primer rol del usuario usando Spatie.
     */
    public function getRoleAttribute(): ?string
    {
        return $this->getRoleNames()->first() ?? 'unknown';
    }

    /**
     * Relación con el modelo UserDetail
     */
    public function userDetail(): HasOne
    {
        return $this->hasOne(UserDetail::class, 'user_id')->withDefault([]);
    }
    /**
     * Relación con el modelo ClientDetail
     */
    public function clientDetail(): HasOne
    {
        return $this->hasOne(ClientDetail::class, 'user_id')->withDefault([]);
    }


    /**
     * Obtener los detalles del usuario (UserDetail o ClientDetail)
     */
    public function getDetailsAttribute()
    {
        if ($this->relationLoaded('userDetail')) {
            return $this->userDetail;
        }

        if ($this->relationLoaded('clientDetail')) {
            return $this->clientDetail;
        }

        return $this->userDetail ?? $this->clientDetail;
    }

}
