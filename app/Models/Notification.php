<?php

namespace App\Models;

use Eloquent as Model;

use Illuminate\Database\Eloquent\Factories\HasFactory;

/**
 * Class Notification
 * @package App\Models
 * @version July 28, 2023, 10:01 am WIB
 *
 * @property integer $user_id
 * @property string $title
 * @property string $message
 * @property string $type
 * @property string $attachment
 * @property string|\Carbon\Carbon $read_at
 * @property integer $admin_id
 * @property boolean $is_public
 * @property integer $link_id
 */
class Notification extends Model
{

    use HasFactory;

    public $table = 'notifications';
    
    const CREATED_AT = 'created_at';
    const UPDATED_AT = 'updated_at';




    public $fillable = [
        'user_id',
        'title',
        'message',
        'type',
        'attachment',
        'read_at',
        'admin_id',
        'is_public',
        'link_id'
    ];

    /**
     * The attributes that should be casted to native types.
     *
     * @var array
     */
    protected $casts = [
        'id' => 'integer',
        'user_id' => 'integer',
        'title' => 'string',
        'message' => 'string',
        'type' => 'string',
        'attachment' => 'string',
        'read_at' => 'datetime',
        'admin_id' => 'integer',
        'is_public' => 'boolean',
        'link_id' => 'integer'
    ];

    /**
     * Validation rules
     *
     * @var array
     */
    public static $rules = [
        'user_id' => 'nullable|integer',
        'title' => 'nullable|string|max:255',
        'message' => 'nullable|string|max:255',
        'type' => 'nullable|string|max:255',
        'attachment' => 'nullable|string|max:255',
        'read_at' => 'nullable',
        'admin_id' => 'nullable|integer',
        'is_public' => 'nullable|boolean',
        'link_id' => 'nullable|integer',
        'created_at' => 'nullable',
        'updated_at' => 'nullable'
    ];

    
}
