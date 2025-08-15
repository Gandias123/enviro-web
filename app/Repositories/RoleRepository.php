<?php

namespace App\Repositories;

use App\Models\Role;
use App\Repositories\BaseRepository;

/**
 * Class RoleRepository
 * @package App\Repositories
 * @version July 27, 2023, 10:52 am WIB
*/

class RoleRepository extends BaseRepository
{
    /**
     * @var array
     */
    protected $fieldSearchable = [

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
        return Role::class;
    }

    public static function getData($param = [])
    {
        \DB::statement("SET SQL_MODE=''");

        $result = Role::query();

        if (isset($param['get_by_id']) && !is_null($param['get_by_id'])) {
            $result->where('roles.id', '=', $param['get_by_id']);
        }

        if (isset($param['order_by_desc']) && !is_null($param['order_by_desc'])) {
            $result->orderBy($param['order_by_desc'], 'desc');
        }

        if (isset($param['group_by']) && !is_null($param['group_by'])) {
            $result->groupBy($param['group_by']);
        }

        if (isset($param['select_for']) && !is_null($param['select_for'])) {
            $result->select($param['select_for']);
        } else {
            $result->select(
                "roles.*"
            );
        }

        return $result;
    }
}
