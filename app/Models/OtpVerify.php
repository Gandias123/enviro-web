<?php

namespace App\Models;

use Eloquent as Model;

use Illuminate\Database\Eloquent\Factories\HasFactory;

/**
 * Class OtpVerify
 * @package App\Models
 * @version February 14, 2022, 9:09 am WIB
 *
 * @property integer $user_id
 * @property integer $otp_number
 * @property integer $expired_at
 */
class OtpVerify extends Model
{

    use HasFactory;

    public $table = 'otp_verification';
    
    const CREATED_AT = 'created_at';
    const UPDATED_AT = 'updated_at';

    public $timestamps = false;


    public $fillable = [
        'user_id',
        'otp_number',
        'expired_at'
    ];

    /**
     * The attributes that should be casted to native types.
     *
     * @var array
     */
    protected $casts = [
        'id' => 'integer',
        'user_id' => 'integer',
        'otp_number' => 'integer',
        'expired_at' => 'datetime'
    ];

    /**
     * Validation rules
     *
     * @var array
     */
    public static $rules = [
        'user_id' => 'nullable|integer',
        'otp_number' => 'nullable|integer',
        'expired_at' => 'nullable|datetime'
    ];

    
}
