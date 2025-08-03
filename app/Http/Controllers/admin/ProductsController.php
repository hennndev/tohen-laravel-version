<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ProductsController extends Controller
{
    public function index() {
      $title = "Products";
      return view("admin/products/index", compact("title"));
    }

    public function add() {
      $title = "Add Product";
      return view("admin/products/add", compact("title"));
    }

    public function edit() {
      $title = "Edit Product";
      return view("admin/products/edit", compact("title"));
    }
}
