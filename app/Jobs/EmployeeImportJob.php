<?php

namespace App\Jobs;

use App\Models\BranchOffice;
use App\Models\Employee;
use App\Models\EmpStatus;
use App\Models\Job;
use App\Models\JobGrade;
use App\Models\PtkpStatus;
use Auth;
use Illuminate\Bus\Batchable;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldBeUnique;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class EmployeeImportJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels, Batchable;

    /**
     * Create a new job instance.
     *
     * @return void
     */

    public $data;
    public $user_id;
    public $company_id;


    public function __construct($data, $user_id, $company_id)
    {
        $this->data = $data;
        $this->user_id = $user_id;
        $this->company_id = $company_id;
    }

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle()
    {
        $row = $this->data;
        $user_id = $this->user_id;
        $company_id = $this->company_id;

        $employeeCheck = Employee::where('emp_no', $row['no_pegawai'])->first();

        $cabang = BranchOffice::where('branch_office', $row['kode_cabang'])->first();
        $emp_status = EmpStatus::where('status', $row['status_pegawai'] ?? 'K001')->first();
        $ptkp_status = PtkpStatus::where('ptkp_code', $row['ptkp_status'])->first();
        $job = Job::where('job_name', $row['jabatan'])->first();
        $job_grade = JobGrade::where('job_id', $job->id ?? 0)->where('grade_name', $row['grade_jabatan'] ?? 0)->first();

        $birthdate = null;
        if(($row['tanggal_lahir']??null)!=null){
            $birthdate = ($row['tanggal_lahir'] - 25569) * 86400;
            $birthdate = gmdate("Y-m-d", $birthdate);
        }

        $joindate = null;
        if(($row['tanggal_bergabung']??null)!=null){
            $joindate = ($row['tanggal_bergabung'] - 25569) * 86400;
            $joindate = gmdate("Y-m-d", $joindate);
        }

        $resigndate = null;
        if(($row['tanggal_keluar']??null)!=null){
            $resigndate = ($row['tanggal_keluar'] - 25569) * 86400;
            $resigndate = gmdate("Y-m-d", $resigndate);
        }
        

        // dump($joindate);
        // dump($resigndate);

        if (!$employeeCheck) {

            $data = [
                "company_id" => $company_id,
                "branch_office_id" => $cabang->id ?? 0,
                "emp_no" => $row['no_pegawai'],
                "nik" => $row['nik'] ?? '-',
                "name" => $row['nama'],
                "phone" => $row['telepon'] ?? '-',
                "email" => $row['email'] ?? '-',
                "birthdate" => $birthdate,
                "gender" => $row['jenis_kelamin'] ?? '-',
                "education_level" => $row['tingkat_pendidikan'] ?? '-',
                "address" => $row['alamat'] ?? '-',
                "province_id" => $row['ref_provinsi'] ?? 0,
                "city_id" => $row['ref_kabupaten'] ?? 0,
                "district_id" => $row['ref_kecamatan'] ?? 0,
                "subdistrict_id" => $row['ref_kelurahan'] ?? 0,
                // "province_id" => ($row['ref_provinsi'] != null && $row['ref_provinsi'] != '') ? $row['ref_provinsi'] : 0,
                // "city_id" => ($row['ref_kabupaten'] != null && $row['ref_kabupaten'] != '') ? $row['ref_kabupaten'] : 0,
                // "district_id" => ($row['ref_kecamatan'] != null && $row['ref_kecamatan'] != '') ? $row['ref_kecamatan'] : 0,
                // "subdistrict_id" => ($row['ref_kelurahan'] != null && $row['ref_kelurahan'] != '') ? $row['ref_kelurahan'] : 0,
                "postal_code" => $row['kode_pos'] ?? 0,
                "emp_status_id" => $emp_status->id ?? 0,
                "ptkp_status" => $ptkp_status->id ?? 0,
                "joindate" => $joindate,
                "resigndate" => $resigndate,
                "has_npwp" => $row['punya_npwp'] !== '' ? 1 : 0,
                "npwp" => $row['no_npwp'],
                "bpjskes" => $row['bpjs_kesehatan'] ?? '-',
                "bpjstk" => $row['bpjs_ketenagakerjaan'] ?? '-',
                "job_title" => $row['jabatan'],
                "job_id" => $job->id ?? 0,
                "job_grade_id" => $job_grade->id ?? 0,
                "status" => ($row['status'] == 'Aktif') ? 1 : 0,
                "created_by" => $user_id,
                "created_at" => date('Y-m-d H:i:s'),
                "updated_at" => date('Y-m-d H:i:s'),
            ];
            Employee::insert($data);

        }else{
            Employee::where('emp_no', $row['no_pegawai'])->update([
                "company_id" => $this->company_id,
                "branch_office_id" => $cabang->id ?? 0,
                "nik" => $row['nik'] ?? '-',
                "name" => $row['nama'],
                "phone" => $row['telepon'] ?? '-',
                "email" => $row['email'] ?? '-',
                "birthdate" => date('Y-m-d', strtotime($row['tanggal_lahir'] ?? '-')),
                "gender" => $row['jenis_kelamin'] ?? '-',
                "education_level" => $row['tingkat_pendidikan'] ?? '-',
                "address" => $row['alamat'] ?? '-',
                "province_id" => $row['ref_provinsi'] ?? 0,
                "city_id" => $row['ref_kabupaten'] ?? 0,
                "district_id" => $row['ref_kecamatan'] ?? 0,
                "subdistrict_id" => $row['ref_kelurahan'] ?? 0,
                // "province_id" => ($row['ref_provinsi'] != null && $row['ref_provinsi'] != '') ? $row['ref_provinsi'] : 0,
                // "city_id" => ($row['ref_kabupaten'] != null && $row['ref_kabupaten'] != '') ? $row['ref_kabupaten'] : 0,
                // "district_id" => ($row['ref_kecamatan'] != null && $row['ref_kecamatan'] != '') ? $row['ref_kecamatan'] : 0,
                // "subdistrict_id" => ($row['ref_kelurahan'] != null && $row['ref_kelurahan'] != '') ? $row['ref_kelurahan'] : 0,
                "postal_code" => $row['kode_pos'] ?? 0,
                "emp_status_id" => $emp_status->id ?? 0,
                "ptkp_status" => $ptkp_status->id ?? 0,
                "joindate" => $joindate,
                "resigndate" => $resigndate,
                "has_npwp" => $row['punya_npwp'] !== '' ? 1 : 0,
                "npwp" => $row['no_npwp'],
                "bpjskes" => $row['bpjs_kesehatan'] ?? '-',
                "bpjstk" => $row['bpjs_ketenagakerjaan'] ?? '-',
                "job_title" => $row['jabatan'],
                "job_id" => $job->id ?? 0,
                "job_grade_id" => $job_grade->id ?? 0,
                "status" => ($row['status'] == 'Aktif') ? 1 : 0,
                "updated_by" => $user_id,
                "updated_at" => date('Y-m-d H:i:s'),
            ]);
        }
    }
}
