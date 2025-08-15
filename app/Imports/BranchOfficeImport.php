<?php

namespace App\Imports;

use App\Models\BranchOffice;
use App\Models\Employee;
use App\Models\EmpStatus;
use App\Models\Job;
use App\Models\JobGrade;
use App\Models\Participant;
use App\Models\PtkpStatus;
use App\Models\User;
use Auth;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithMultipleSheets;

class BranchOfficeImport implements ToCollection, WithHeadingRow, WithMultipleSheets
{
    private $company_id;

    function __construct($company_id)
	{
        $this->company_id = $company_id;
	}

    public function sheets(): array
    {
        return [
            0 => $this,
        ];
    }

    public function collection(Collection $rows)
    {
        $data = [];
        foreach ($rows as $row) 
        {
            // dd($row);
            $kepala_cabang = BranchOffice::where('branch_office',$row['kepala_cabang'])->first();

            $data [] = [
                "company_id" => $this->company_id,
                "branch_head" => $kepala_cabang->id??0,
                "branch_office" => $row['nama_cabang'],
                "address" => $row['alamat'],
                "province_id" => ($row['ref_provinsi']!=null&&$row['ref_provinsi']!='')?$row['ref_provinsi']:0,
                "city_id" => ($row['ref_kabupaten']!=null&&$row['ref_kabupaten']!='')?$row['ref_kabupaten']:0,
                "district_id" => ($row['ref_kecamatan']!=null&&$row['ref_kecamatan']!='')?$row['ref_kecamatan']:0,
                "subdistrict_id" => ($row['ref_kelurahan']!=null&&$row['ref_kelurahan']!='')?$row['ref_kelurahan']:0,
                "postal_code" => $row['kode_pos'],
                "npwp" => $row['no_npwp'],
                "npwp_head" => $kepala_cabang->npwp??'--',
                "kpp" => $row['kpp'],
                "status" => ($row['status']=='Aktif')?1:0,
                "created_by" => Auth::user()->id,
                "created_at" => date('Y-m-d H:i:s'),
                "updated_at" => date('Y-m-d H:i:s'),
            ];
        }

        BranchOffice::insert($data);
    }

}