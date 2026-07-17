<?php

namespace App\Imports;

use App\Models\Brand;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithStartRow;

class BrandImport implements ToModel, WithStartRow
{
    public function model(array $row)
    {
        $inputs = [
            'name' => $row[0],
            'tag_line' => $row[1],
            'description' => $row[2],
            'status' => $row[3]??'Active',
        ];
        $brand = Brand::where('name', $row[0])->first();
        if($brand) {
            unset($inputs['status']);
            $brand->update($inputs);
        } else {
            $brand = Brand::create($inputs);
        }
        return $brand;
    }

    public function startRow(): int
    {
        return 2;
    }
}
