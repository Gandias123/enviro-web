<?php

namespace App\DataTables;

use App\Models\Role;
use App\Repositories\RoleRepository;
use Yajra\DataTables\Services\DataTable;
use Yajra\DataTables\EloquentDataTable;

class RoleDataTable extends DataTable
{
    /**
     * Build DataTable class.
     *
     * @param mixed $query Results from query() method.
     * @return \Yajra\DataTables\DataTableAbstract
     */
    public function dataTable($query)
    {
        $dataTable = new EloquentDataTable($query);

        return $dataTable
            ->addColumn('role_permission', function ($row) {
                $list_group_html = '-';

                $roles = Role::find($row->id);
                $permissions = $roles->permissions()->get();

                if (count($permissions) > 0) {

                    $html = '';
                    foreach ($permissions as $permission) {
                        $html = $html . '<li>' . $permission->name . '</li>';
                    }

                    $list_group_html = '
                    <ul>
                        ' . $html . '
                    </ul>
                ';
                }

                return $list_group_html;
            })
            // ->addColumn('action', 'roles.datatables_actions')
            ->addColumn('action', function ($row) {
                if ($row->id == 3 || $row->id == 4 || $row->id == 5) {
                    return view('roles.datatables_action_default', ['id' => $row->id]);
                } else {
                    return view('roles.datatables_actions', ['id' => $row->id]);
                }
            })
            ->rawColumns(['action', 'role_permission']);
    }

    /**
     * Get query source of dataTable.
     *
     * @param \App\Models\Role $model
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function query(Role $model)
    {
        $param['group_by'] = 'roles.id';
        $model = RoleRepository::getData($param)->whereNotIn('id', [1, 2]);

        return $model;
    }

    /**
     * Optional method if you want to use html builder.
     *
     * @return \Yajra\DataTables\Html\Builder
     */
    public function html()
    {
        return $this->builder()
            ->columns($this->getColumns())
            ->minifiedAjax()
            ->ajax([
                'data' => '
                    function(d) {
                    }
                '
            ])
            ->addAction(['title' => 'aksi', 'width' => '120px', 'printable' => false])
            ->parameters([
                'dom' => "<'table-responsive'tr>
                    <'row'
                    <'col-sm-12 col-md-6 d-flex align-items-center justify-content-center justify-content-md-start'li>
                    <'col-sm-12 col-md-6 d-flex align-items-center justify-content-center justify-content-md-end'p>>",
                'scrollX'      => true,
                'drawCallback' => 'function() { KTMenu.createInstances();  }',

            ]);
    }

    /**
     * Get columns.
     *
     * @return array
     */
    protected function getColumns()
    {
        return [
            'name',
            'role_permission'
        ];
    }

    /**
     * Get filename for export.
     *
     * @return string
     */
    protected function filename(): string
    {
        return 'roles_datatable_' . time();
    }

    public function initDataTable($param = [])
    {
        // $param['select_for'] = 'select_for_default_data';
        $param['group_by'] = 'roles.id';
        $data = RoleRepository::getData($param);

        return DataTables::of($data)
            ->addIndexColumn()
            ->addColumn('role_permission', function ($row) {
                $list_group_html = '-';

                $roles = Role::findById($row->id);
                $permissions = $roles->permissions()->get();

                if (count($permissions) > 0) {

                    $html = '';
                    foreach ($permissions as $permission) {
                        $html = $html . '<li>' . $permission->name . '</li>';
                    }

                    $list_group_html = '
                        <ul>
                            ' . $html . '
                        </ul>
                    ';
                }

                return $list_group_html;
            })
            // ->addColumn('action', function ($row) {
            //     $html = view('backend.roles.datatables_actions')->with('row', $row)->render();
            //     return $html;
            // })
            ->addColumn('action', function ($row) {
                if ($row->id == 3 || $row->id == 4 || $row->id == 5) {
                    $html = view('roles.datatables_action_default')->with('row', $row)->render();
                    return $html;
                } else {
                    $html = view('roles.datatables_actions')->with('row', $row)->render();
                    return $html;
                }
            })
            ->rawColumns(['action', 'role_permission'])
            ->make(true);
    }
}
