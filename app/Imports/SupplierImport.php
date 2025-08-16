<?php

namespace App\Imports;

use App\Models\Supplier;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class SupplierImport implements ToModel, WithHeadingRow
{
    public function model(array $row)
    {
        if (!isset($row['supplier_name'])) {
            return null;
        }
        return new Supplier([
            'supplier_name'  => $row["supplier_name"],
            'contact_name' => $row['contact_name'],
            'email' => $row["email"],
            'supplier_phone' => $row["supplier_phone"],
            'address' => $row["address"],

        ]);
    }

    public function uniqueBy()
    {
        return ['supplier_name'];
    }
}
