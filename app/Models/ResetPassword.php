<?php

namespace App\Models;

use Eloquent as Model;

use Illuminate\Database\Eloquent\Factories\HasFactory;

/**
 * Class ResetPassword
 * @package App\Models
 * @version February 14, 2022, 10:08 am WIB
 *
 * @property string $email
 * @property string $token
 */
class ResetPassword extends Model
{

    use HasFactory;

    protected $primaryKey = 'email';
    public $table = 'password_resets';

    const CREATED_AT = 'created_at';
    const UPDATED_AT = 'updated_at';

    public $timestamps =false;

    public $fillable = [
        'email',
        'token',
        'created_at'
    ];

    /**
     * The attributes that should be casted to native types.
     *
     * @var array
     */
    protected $casts = [
        'email' => 'string',
        'token' => 'string',
        'created_at' => 'datetime'
    ];

    /**
     * Validation rules
     *
     * @var array
     */
    public static $rules = [
        'email' => 'required|string|max:255',
        'token' => 'required|string|max:255',
        'created_at' => 'nullable'
    ];


}
