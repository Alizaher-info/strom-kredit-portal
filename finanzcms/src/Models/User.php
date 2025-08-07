<?php 

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
class User extends Model
{
    protected $table = 'users';

    public $timestamps = false;

    protected $fillable = [
        'email',
        'name',
        'password',
        'role',
        'jwt_secret'
    ];

    protected $hidden = [
        'password',
        'jwt_secret'
    ];

  
    public function guide ()
    {
        return $this->hasOne(Guide::class, 'user_id');
    }
}