<?php

namespace App\Imports;

use App\Models\Product;
use App\Models\Color;
use App\Models\Collection;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithStartRow;
use Maatwebsite\Excel\Concerns\WithMultipleSheets;

class ProductImport implements ToModel, WithStartRow
{
    public function model(array $row)
    {
        $row[8] = 'Girl';
        $row[3] = trim($row[3]);
        $color = Color::where('name', $row[3])->first();
        if(!$color) {
            $color = Color::create([
                'name' => $row[3],
                'position' => 0,
                'status' => 'Inactive',
            ]);
        }

        $custom = [
            'color_code' => [
                'label' => 'Color Code',
                'value' => $row[4]
            ],
            'style_code' => [
                'label' => 'Style Code',
                'value' => $row[5]
            ],
            'sleeves' => [
                'label' => 'Sleeves',
                'value' => $row[14]
            ],
            'theme' => [
                'label' => 'Pattern / Theme',
                'value' => $row[15]
            ],
            'pattern' => [
                'label' => 'Pattern',
                'value' => $row[16]
            ],
            'season' => [
                'label' => 'Season',
                'value' => $row[17]
            ],
            'occasion' => [
                'label' => 'Occasion',
                'value' => $row[18]
            ],
            'material' => [
                'label' => 'Material / Fabric',
                'value' => $row[19]
            ],
            'neck' => [
                'label' => 'Neck',
                'value' => $row[20]
            ],
            'wash_care' => [
                'label' => 'Wash Care',
                'value' => $row[21]
            ],
            'country' => [
                'label' => 'Country of Origin',
                'value' => $row[22]
            ],
        ];
        $collectionId = 59;
        $inputs = [
            'name' => $row[0],
            'meta_title' => $row[0],
            'menu_name' => $row[0],
            'description' => $row[1],
            'article_no' => $row[2],
            'color_id' => $color ? $color->id : null,
            'sku' => $row[6],
            'stock' => $row[7],
            'type' => ucwords(strtolower($row[8])),
            'mrp' => $row[11],
            'price' => $row[12],
            'cost' => $row[13],
            'custom' => (object) $custom,
            'position' => 0,
            'status' => 'Active',
            'collection_id' => $collectionId,
            'user_id' => auth()->id(),
        ];

        $product = Product::where(['sku' => $row[6]])->first();
        if($product) {
            // unset($inputs['status']);
            $product->update($inputs);
        } else {
            $product = Product::create($inputs);
        }
        $ids = [];
        $ids[] = $collectionId;
        // Collections
        if(!empty($row[9])) {
            $row[9] = array_map('trim', explode("+", $row[9]));
            foreach ($row[9] as $item) {
                $collection = Collection::where('name', $item)->where('type', ucwords(strtolower($row[8])))->first();
                if(!$collection) {
                    $collection = Collection::create([
                        'name' => $item,
                        'menu_name' => $item,
                        'type' => ucwords(strtolower($row[8])),
                        'user_id' => auth()->id(),
                        'position' => 0,
                        'status' => 'Inactive',
                    ]);
                }
                $ids[] = $collection->id;
            }
        }
        $product->collections()->syncWithPivotValues($ids, ['type' => 'Collection']);

        // $imageUrlprefix = "https://drive.google.com/uc?id=";

        // $array = explode('/d/', trim($row[26]));
        // if(isset($array[1])) {
        //     $driveId = explode('/', $array[1])[0];
        //     $imageUrl = $imageUrlprefix . $driveId;
        //     $product->addMediaFromUrl($imageUrl)->toMediaCollection('images');
        // }

        // $imageUrlprefix = "https://drive.google.com/uc?id=";

        // $array = explode('/d/', trim($row[27]));
        // if(isset($array[1])) {
        //     $driveId = explode('/', $array[1])[0];
        //     $imageUrl = $imageUrlprefix . $driveId;
        //     $product->addMediaFromUrl($imageUrl)->toMediaCollection('images');
        // }

        return $product;
    }

    public function startRow(): int
    {
        return 2;
    }
}
