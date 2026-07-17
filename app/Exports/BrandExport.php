<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class BrandExport implements FromCollection, WithHeadings, WithStyles
{
    protected $brands;

    public function __construct($brands)
    {
        $this->brands = $brands;
    }
    /**
    * @return \Illuminate\Support\Collection
    */
    public function collection()
    {
        $data = [];

        foreach ($this->brands as $brand) {
            $data[] = [
                'name' => $brand->name,
                'tag_line' => $brand->tag_line,
                'description' => strip_tags($brand->description),
                'image' => $brand->image,
                'status' => $brand->status,
                'created_at' => $brand->created_at->format('d M Y @ h:i A'),
                'updated_at' => $brand->updated_at->format('d M Y @ h:i A'),
            ];
        }

        return collect($data);
    }

    public function headings(): array
    {
        return [
            'Name',
            'Tag Line',
            'Description',
            'Image',
            'Status',
            'Created At',
            'Updated At',
        ];
    }

    public function styles(Worksheet $sheet)
    {
        return [
            1    => [
                'font' => ['bold' => true],
            ],
        ];
    }
}
