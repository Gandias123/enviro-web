<?php

namespace App\DataTables;

use App\Models\Permissions;
use Yajra\DataTables\Services\DataTable;
use Yajra\DataTables\EloquentDataTable;
 
class PermissionsDataTable extends DataTable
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

        return $dataTable->addColumn('action', 'permissions.datatables_actions');
    }

    /**
     * Get query source of dataTable.
     *
     * @param \App\Models\Permissions $model
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function query(Permissions $model)
    {
        return $model->newQuery();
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
            ->addAction(['title'=>'aksi','width' => '120px', 'printable' => false])
            ->parameters([
                'dom'=>"<'table-responsive'tr>
                    <'row' 
                    <'col-sm-12 col-md-6 d-flex align-items-center justify-content-center justify-content-md-start'li> 
                    <'col-sm-12 col-md-6 d-flex align-items-center justify-content-center justify-content-md-end'p>>"  , 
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
            'guard_name'
        ];
    }

    /**
     * Get filename for export.
     *
     * @return string
     */
    protected function filename()
    {
        return 'permissions_datatable_' . time();
    }
}
