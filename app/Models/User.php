<?php

namespace App\Models;

use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Notifications\Notifiable;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Tymon\JWTAuth\Contracts\JWTSubject;

class User extends Authenticatable implements JWTSubject
{
    use Notifiable;
    use SoftDeletes;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'username',
        'first_name',
        'last_name',
        'email',
        'contact_number',
        'super_admin',
        'password',
        'g2fa_secret',
        'two_factor_otp',
        'two_factor_otp_expires_at',
        'twofa_type'
    ];

    protected $table = 'users';
    protected $primaryKey = 'id';
    /**
     * The attributes that should be hidden for arrays.
     *
     * @var array
     */
    protected $hidden = [
        'password', 'remember_token',
    ];

    function can($permission = NULL, $arguments = [])
    {
        return $permission != NULL && $this->check_permission($permission);
    }

    function check_permission($perm)
    {
        $permissionArray = $this->getAlluserPermissions();
        $permission = is_array($perm) ? $perm : [$perm];

        return count(array_intersect($permission, $permissionArray));
    }

    function getAllUserPermissions()
    {
        $roles = $this->roles()->get()->all();
        $permissionArray = [];
        foreach ($roles as $role)
        {
            $permission = Role::find($role->id)->permissions()->get()->all();
            $permissionArray[] = array_pluck($permission, "slug");
        }

        return array_unique(array_flatten($permissionArray));
    }

    function roles()
    {
        return $this->belongsToMany(Role::class);
    }


    function agents()
    {
        $roles = $this->roles()->get()->all();
        $agentsArray = [];
        foreach ($roles as $role)
        {
            $agents = Role::find($role->id)->agents()->get()->all();
            $agentsArray[] = array_pluck($agents, "uniqueid");
        }

        return array_unique(array_flatten($agentsArray));
    }

    function canAccessAllData()
    {
        return $this->all_data_access;
    }

    function isSuperAdmin()
    {
        return $this->super_admin;
    }

    function categoryRelation()
    {

            return $this->belongsToMany(Category::class, 'user_categories');

    }

    function generateTwoFactorCode(){
        $this->two_factor_otp = rand(100000,999999);
        $this->two_factor_otp_expires_at = time() + 600;
        $this->save();
    }

    function resetTwoFactorCode(){
        $this->two_factor_otp = null;
        $this->two_factor_otp_expires_at = null;
        $this->save();
    }
    public function getJWTIdentifier()
    {
        return $this->getKey();
    }

    /**
     * Return a key value array, containing any custom claims to be added to the JWT.
     *
     * @return array
     */
    public function getJWTCustomClaims()
    {
        return [];
    }
    
}
