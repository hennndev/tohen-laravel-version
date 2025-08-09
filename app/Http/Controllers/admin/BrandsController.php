<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\Brand;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class BrandsController extends Controller
{
    public function index(Request $request) {
      $title = "Brands";
      $query = Brand::query();
      if($request->filled("search")) {
        $query->where("name", "like", "%" . $request->search . "%");
      }
      $brands = $query->paginate(10)->withQueryString();
      return view("admin/brands/index", compact("title", "brands"));
    }

    public function add() {
      $title = "Tambah Brand";
      return view("admin/brands/add", compact("title"));
    }

    public function edit($id) {
      $title = "Edit Brand";
      $brand = Brand::find($id);
      return view("admin/brands/edit", compact("title", "brand"));
    }

    public function create(Request $request) {
      $validated_data = $request->validate([
        "name" => ["required", "string", Rule::unique("brands", "name")],
        "slug" => "required|string"
      ]);
      try {
        Brand::create($validated_data);
        return redirect()->route("admin.brands");
      } catch(QueryException $e) {
        return back()->withErrors([
          "error" => "Failed create new brand"
        ]);
      }
    }

    public function update(Request $request, $id) {
      $validated_data = $request->validate([
        "name" => ["required", "string", Rule::unique("brands", "name")],
        "slug" => "required|string"
      ]);
      try {
        Brand::where("id", $id)->update($validated_data);
        return redirect()->route("admin.brands");
      } catch(QueryException $e) {
        return back()->withErrors([
          "error" => "Failed updated brand"
        ]);
      }
    }

    public function destroy($id) {
      try {
        Brand::where("id", $id)->delete();
        return response()->json([
          "message" => "Success delete brand"
        ]);
      } catch(QueryException $e) {
        return response()->json([
          "error" => "Failed delete brand"
        ]);
      }
    }
}
