<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\Brand;
use App\Models\Category;
use App\Models\Consumer;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductsController extends Controller
{
    public function index(Request $request) {
      $title = "Products";
      $query = Product::query();
      if($request->filled("search")) {
        $query->where("name", "like", "%" . $request->search . "%");
      };
      $products = $query->with(["category", "brand"])->paginate(10)->withQueryString();
      return view("admin/products/index", compact("title", "products"));
    }

    public function add() {
      $title = "Add Product";
      $brands = Brand::get();
      $categories = Category::get();
      return view("admin/products/add", compact("title", "brands", "categories"));
    }

    public function edit($id) {
      $title = "Edit Product";
      $product = Product::where("id", $id)->first();
      $categories = Category::get();
      $brands = Brand::get();
      return view("admin/products/edit", compact("title", "product", "categories", "brands"));
    }

    public function create(Request $request) {
      $validated_data = $request->validate([
        "name" => "required|string",
        "slug" => "required|string",
        "price" => "integer|required",
        "description" => "string|required",
        "category" => "required|string",
        "brand" => "required|string",
        "stocks" => "required|integer"
      ]);

      Product::create([
        "name" => $validated_data["name"],
        "slug" => $validated_data["slug"],
        "price" => $validated_data["price"],
        "description" => $validated_data["description"],
        "category_id" => $validated_data["category"],
        "brand_id" => $validated_data["brand"],
        "stocks" => $validated_data["stocks"]
      ]);
      return redirect()->route("admin.products");
    }

    public function update(Request $request, $id) {
      $validated_data = $request->validate([
        "name" => "required|string",
        "slug" => "required|string",
        "price" => "integer|required",
        "description" => "string|required",
        "category" => "required|string",
        "brand" => "required|string",
        "stocks" => "required|integer"
      ]);

      Product::where("slug", $id)->update([
        "name" => $validated_data["name"],
        "slug" => $validated_data["slug"],
        "price" => $validated_data["price"],
        "description" => $validated_data["description"],
        "category_id" => $validated_data["category"],
        "brand_id" => $validated_data["brand"],
        "stocks" => $validated_data["stocks"]
      ]);
      return redirect()->route("admin.products");
    }
    public function destroy($slug) {
      
    }
}

