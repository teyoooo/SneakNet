<?php

namespace App\Imports;

use App\Models\Product;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class ProductImport implements ToModel, WithHeadingRow
{
    public function model(array $row)
    {
        if (!isset($row['product_name'])) {
            return null;
        }
        return new Product([
            'product_name'  => $row["product_name"],
            'price' => $row['price'],
            'category_id' => $row["category_id"],

        ]);
    }

    public function uniqueBy()
    {
        return ['product_name'];
    }
}
