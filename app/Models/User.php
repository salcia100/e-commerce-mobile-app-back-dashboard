<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Spatie\Permission\Traits\HasRoles;
use App\Models\Product;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;
    use HasRoles;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'avatar_id',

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
        'verification_request_date' => 'datetime',
        'is_verified_seller' => 'boolean',
    ];


    // Check if the user is a client
    public function isClient()
    {
        return $this->hasRole('client');
    }

    // Check if the user is a vendor
    public function isVendor()
    {
        return $this->hasRole('vendor');
    }

    // Check if the user is an admin
    public function isAdmin()
    {
        return $this->hasRole('admin');
    }


    public function products()
    {
        return $this->hasMany(Product::class);
    }

    /********/

    public function avatar()
    {
        return $this->belongsTo(Avatar::class);
    }


    public function notifications()
    {
        return $this->hasMany(Notification::class);
    }
}
