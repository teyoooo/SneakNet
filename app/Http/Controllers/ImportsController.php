<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Maatwebsite\Excel\Facades\Excel;

class ImportsController extends Controller


{

    public function import(Request $request)
    {
        // Validate the file input
        $validator = Validator::make($request->all(), [
            'fileInput' => 'required|file|mimes:xlsx,xls',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        try {
            if ($request->hasFile('fileInput')) {
                $file = $request->file('fileInput');
                Excel::import(new ProductImport, $file);
                return redirect()->route('products')
                    ->with('success', 'File imported successfully.');
            } else {
                return response()->json(['error' => 'No file uploaded.'], 400);
            }
        } catch (\Exception $e) {

            return response()->json(['error' => 'An error occurred during file import.', "Here are the errors" => $e->getMessage()], 500);
        }
    }

}