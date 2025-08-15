<?php

namespace App\Http\Controllers;

use DB;
use App\Models\Payroll;
use App\Models\Employee;
use App\Models\BranchOffice;
use Illuminate\Http\Request;
use App\Repositories\ReportRepository;
use App\DataTables\DashboardPayrollDataTable;
use App\DataTables\DashboardEmployeeDataTable;
use App\DataTables\DashboardTaxRecapDataTable;
use App\Models\SportCenter;
use App\Models\Admin;
use App\Notifications\SendPushNotification;
use App\Models\Booking;

class DashboardController extends Controller
{
    public function index()
    {
        return view('dashboard.index');
    }

    public function initEmployeeTable()
    {
        $dataTable = new DashboardEmployeeDataTable;

        return $dataTable
            ->initDataTable();
    }

    public function initPayrollTable()
    {
        $company_id = 1;
        $dataTable = new DashboardPayrollDataTable;

        return $dataTable
            ->initDataTable($company_id, request()->periode_month, request()->periode_year);
    }

    public function initTaxRecapTable()
    {
        $company_id = 1;
        $dataTable = new DashboardTaxRecapDataTable;

        return $dataTable
            ->initDataTable($company_id, request()->periode_month, request()->periode_year);
    }

    public function taxChart(Request $request)
    {
        $periode_year = $request->periode_year;
        $branch = $request->branch;

        if (!$branch || $branch[0] === "0") {
            $data = Payroll::select(
                DB::raw('SUM(tb_emp_payroll_detail.tax_monthly) as tax_monthly'),
                'tb_emp_payroll.month'
            )->leftjoin('tb_emp_payroll_detail', 'tb_emp_payroll_detail.tb_emp_payroll_id', 'tb_emp_payroll.id')
                ->where('tb_emp_payroll.year', $periode_year)
                ->groupBy('tb_emp_payroll.month')
                ->orderBy('tb_emp_payroll.month', 'asc')
                ->get();
        } else if ($branch) {
            $data = Payroll::select(
                DB::raw('SUM(tb_emp_payroll_detail.tax_monthly) as tax_monthly'),
                'tb_emp_payroll.month'
            )->leftjoin('tb_emp_payroll_detail', 'tb_emp_payroll_detail.tb_emp_payroll_id', 'tb_emp_payroll.id')
                ->where('tb_emp_payroll.year', $periode_year)
                ->whereIn('tb_emp_payroll.branch_id', $branch)
                ->groupBy('tb_emp_payroll.month')
                ->orderBy('tb_emp_payroll.month', 'asc')
                ->get();
        }

        return response()->json($data);
    }
}
