<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use PhpParser\Node\Stmt\TryCatch;

class CategoriesController extends Controller
{
    public function index(Request $request) {
      $title = "Categories";
      $query = Category::query();
      if($request->filled("search")) {
        $query->where("name", "like", "%". $request->search . "%");
      }
      $categories = $query->paginate(10)->withQueryString();
      return view("admin/categories/index", compact("title", "categories"));
    }

    public function add() {
      $title = "Add Category";
      return view("admin/categories/add", compact("title"));
    }

    public function edit($id) {
      $title = "Edit Category";
      $category = Category::find($id);
      return view("admin/categories/edit", compact("title", "category"));
    }

    public function create(Request $request) {
      $validated_data = $request->validate([
        "name" => ["required", "string", Rule::unique("categories", "name")],
        "slug" => "string|required"
      ]);
      try {
        Category::create([
          "name" => $validated_data["name"],
          "slug" => $validated_data["slug"],
        ]);
        return redirect()->route("admin.categories");
      } catch(QueryException $e) {
        return back()->withErrors([
          "error" => "Failed create category"
        ]);
      }
    }

    public function update(Request $request, $id) {
      $validated_data = $request->validate([
        "name" => ["required", "string", Rule::unique("categories", "name")],
        "slug" => "string|required"
      ]);
      try {
        Category::where("id", $id)->update($validated_data);
        return redirect()->route("admin.categories");
      } catch(QueryException $e) {
        return back()->withErrors([
          "error" => "Failed update category"
        ]);
      }
    }

    public function destroy($id) {
      try {
        Category::where("id", $id)->delete();
        return response()->json([
          "message" => "Success delete category"
        ]);
      } catch(QueryException $e) {
        return response()->json([
          "error" => "Failed delete category"
        ]);
      }
    }
}
