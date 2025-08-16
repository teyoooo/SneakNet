<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Category;
use Illuminate\Support\Facades\Storage;
use App\Models\Product;
use App\Imports\ProductImport;
use App\Api\ImportsController;
use Maatwebsite\Excel\Facades\Excel;

class ProductController extends Controller
{
    public function index(){
        $products = Product::with('category')->get();
        $categories = Category::all(); // Fetch categories if needed

        return view('admin.product', compact('products', 'categories'));
    }

    

    public function importProducts(Request $request)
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
                return redirect()->route('product')
                    ->with('success', 'File imported successfully.');
            } else {
                return response()->json(['error' => 'No file uploaded.'], 400);
            }
        } catch (\Exception $e) {

            return response()->json(['error' => 'An error occurred during file import.', "Here are the errors" => $e->getMessage()], 500);
        }
    }
    public function show($id)
    {
       $product = Product::find($id);
       if (!$product) {

         return response()->json(['error' => 'Product not found'], 404);
         
        }

         return response()->json($product);
    }
}
