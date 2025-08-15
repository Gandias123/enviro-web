<?php

namespace App\Imports;

use App\Models\Region;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithValidation;
use Maatwebsite\Excel\Row;
use Maatwebsite\Excel\Concerns\OnEachRow;
use Maatwebsite\Excel\Events\BeforeImport;
use Maatwebsite\Excel\Validators\ValidationException;

class RegionImport implements WithHeadingRow, OnEachRow, WithValidation
{
    /**
    * @param Collection $collection
    */
    public function rules(): array
    {
        return [
            'kode_provinsi' => 'required',
        ];
    }

    public function import(Excel $excel, string $filePath)
    {
        try {
            $import = new self;
            $excel->import($import, $filePath);
        } catch (ValidationException $e) {
            $failures = $e->failures();
            foreach ($failures as $failure) {
                $errors = $failure->errors();
                foreach ($errors as $error) {
                    return dd('failed upload');
                }
            }
        }
    }

    public function onRow(Row $row)
    {
        \DB::statement("SET SQL_MODE=''");
        $row = $row->toArray();

        // tipe desa
        if (isset($row['kode_provinsi']) && isset($row['kode_kabupaten']) && isset($row['kode_kecamatan']) && isset($row['kode_desa']) && isset($row['nama_desa'])) {
            $subdistrict = Region::where('code', $row['kode_kecamatan'])->first();

            if (isset($subdistrict)) {
                $data = Region::firstOrNew([
                    'code' => $row['kode_desa'],
                ]);
                $data->name = $row['nama_desa'];
                $data->level = 3;
                $data->parent_id = $subdistrict->id;
                $data->save();
            }
        }

        // tipe kecamatan
        if (isset($row['nama_kecamatan'])) {
            $city = Region::where('code', $row['kode_kabupaten'])->first();

            if (isset($city)) {
                $data = Region::firstOrNew([
                    'code' => $row['kode_kecamatan'],
                ]);
                $data->name = $row['nama_kecamatan'];
                $data->level = 2;
                $data->parent_id = $city->id;
                $data->save();
            }
        }

        // tipe kabupaten
        if (isset($row['nama_kabupaten'])) {
            $province = Region::where('code', $row['kode_provinsi'])->first();
            
            if (isset($province)) {
                $data = Region::firstOrNew([
                    'code' => $row['kode_kabupaten'],
                ]);
                $data->name = $row['nama_kabupaten'];
                $data->level = 1;
                $data->parent_id = $province->id;
                $data->save();
            }
        }

        // tipe provinsi
        if (isset($row['nama_provinsi'])) {
            $data = Region::firstOrNew([
                'code' => $row['kode_provinsi'],
            ]);
            $data->name = $row['nama_provinsi'];
            $data->level = 0;
            $data->save();
        }

    }
}
