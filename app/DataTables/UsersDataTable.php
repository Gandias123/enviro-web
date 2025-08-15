<?php

namespace App\DataTables;

use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Yajra\DataTables\Services\DataTable;
use Yajra\DataTables\EloquentDataTable;

class UsersDataTable extends DataTable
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

        return $dataTable->editColumn('status', function ($q) {
            return $q->status == 0 ? 'Nonaktif' : 'Aktif';
        })
            ->addColumn('action', 'users.datatables_actions');
    }

    /**
     * Get query source of dataTable.
     *
     * @param \App\Models\User $model
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function query(User $model)
    {
        $user = auth()->user();

        $model = User::select(
            'users.id',
            'users.first_name',
            'users.last_name',
            'users.email',
            'users.email_verified_at',
            'users.password',
            'users.status',
        );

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
        if (Auth::user()->hasRole('superadmin')) {
            return [
                'first_name' => ['title' => 'Nama Depan'],
                'last_name' => ['title' => 'Nama Belakang'],
                'email' => ['title' => 'Email'],
                'status' => ['title' => 'Status'],
            ];
        } else {
            return [
                'first_name' => ['title' => 'Nama User'],
                'email' => ['title' => 'Email'],
                'status' => ['title' => 'Status'],
            ];
        }
    }

    /**
     * Get filename for export.
     *
     * @return string
     */
    protected function filename(): string
    {
        return 'users_datatable_' . time();
    }
}
