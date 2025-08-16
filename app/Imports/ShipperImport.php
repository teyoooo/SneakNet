<?php

namespace App\Imports;

use App\Models\Shipper;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class ShipperImport implements ToModel, WithHeadingRow
{
    public function model(array $row)
    {
        if (!isset($row['shipper_name'])) {
            return null;
        }
        return new Shipper([
            'shipper_name'  => $row["shipper_name"],
            'shipper_contact' => $row['shipper_contact'],
            'shipper_address' => $row["shipper_address"],

        ]);
    }

    public function uniqueBy()
    {
        return ['shipper_name'];
    }
}
