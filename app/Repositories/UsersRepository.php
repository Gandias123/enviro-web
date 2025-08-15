<?php

namespace App\Repositories;

use App\Models\User;
use App\Repositories\BaseRepository;

/**
 * Class UsersRepository
 * @package App\Repositories
 * @version July 12, 2023, 6:59 am WIB
 */

class UsersRepository extends BaseRepository
{
    /**
     * @var array
     */
    protected $fieldSearchable = [
        'first_name',
        'last_name',
        'email',
        'email_verified_at',
        'password',
        'remember_token',
        'status'
    ];

    /**
     * Return searchable fields
     *
     * @return array
     */
    public function getFieldsSearchable()
    {
        return $this->fieldSearchable;
    }

    /**
     * Configure the Model
     **/
    public function model()
    {
        return User::class;
    }

    public static function getData($param = [])
    {
        \DB::statement("SET SQL_MODE=''");

        $result = User::query();

        $result->leftJoin('sport_center', 'sport_center.id', '=', 'users.default_sc_id');
        $result->leftJoin('region as province', 'users.province_id', '=', 'province.id');
        $result->leftJoin('region as city', 'users.city_id', '=', 'city.id');
        $result->leftJoin('user_type', 'users.user_type_id', '=', 'user_type.id');

        if (isset($param['get_by_id']) && !is_null($param['get_by_id'])) {
            $result->where('users.id', '=', $param['get_by_id']);
        }

        if (isset($param['get_by_sc_id']) && !is_null($param['get_by_sc_id'])) {
            $result->where('users.default_sc_id', '=', $param['get_by_sc_id']);
        }

        if (isset($param['order_by_desc']) && !is_null($param['order_by_desc'])) {
            $result->orderBy($param['order_by_desc'], 'desc');
        }

        if (isset($param['group_by']) && !is_null($param['group_by'])) {
            $result->groupBy($param['group_by']);
        }

        if (isset($param['search_bar']) && !is_null($param['search_bar'])) {
            // $result->where('users.id', '=', $param['search_bar']);
            $result->where(function ($query) use ($param) {
                $query->where('users.first_name', 'like', '%' . $param['search_bar'] . '%')
                    ->orWhere('users.email', 'like', '%' . $param['search_bar'] . '%');
            });
        }

        if (isset($param['select_for']) && !is_null($param['select_for'])) {
            $result->select($param['select_for']);
        } else {
            $result->select(
                "users.*",

                "sport_center.name as sc_name",

                "province.name as province_name",
                "city.name as city_name",

                "user_type.user_type",
                "user_type.price_rule",
            );
        }

        return $result;
    }
}
