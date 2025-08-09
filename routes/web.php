<?php

use App\Http\Controllers\admin\BrandsController;
use App\Http\Controllers\admin\CategoriesController;
use App\Http\Controllers\admin\ProductsController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Route;

// auth
Route::middleware("guest")->controller(AuthController::class)->group(function() {
  Route::get("/login", "show_login")->name("login");
  Route::get("/register", "show_register")->name("register");
  Route::get("/forgot-password", "show_forgotpassword")->name("forgot-password");
  Route::post("/login", "auth")->name("auth");
  Route::post("/register", "create")->name("auth.create");
});

Route::middleware("auth")->group(function() {
  Route::post("/logout", [AuthController::class, "logout"])->name("logout");
});

Route::prefix("admin")->middleware(["auth", "is_admin"])->group(function() {
  Route::prefix("products")->controller(ProductsController::class)->group(function() {
    Route::get("/", "index")->name("admin.products");
    Route::get("/add-product", "add")->name("admin.products-add");
    Route::get("/edit-product/{id}", "edit")->name("admin.products-edit");

    Route::post("/", "create")->name("admin.products-create");
    Route::put("{id}", "update")->name("admin.products-update");
    Route::delete("{id}", "destroy")->name("admin.products-destroy");
  });

  Route::prefix("categories")->controller(CategoriesController::class)->group(function() {
    Route::get("/", "index")->name("admin.categories");
    Route::get("/add-category", "add")->name("admin.categories-add");
    Route::get("/edit-category/{id}", "edit")->name("admin.categories-edit");

    Route::post("/", "create")->name("admin.categories-create");
    Route::put("{id}", "update")->name("admin.categories-update");
    Route::delete("{id}", "destroy")->name("admin.categories-destroy");
  });

  Route::prefix("brands")->controller(BrandsController::class)->group(function() {
    Route::get("/", "index")->name("admin.brands");
    Route::get("/add-brand", "add")->name("admin.brands-add");
    Route::get("/edit-brand/{id}", "edit")->name("admin.brands-edit");

    Route::post("/", "create")->name("admin.brands-create");
    Route::put("{id}", "update")->name("admin.brands-update");
    Route::delete("{id}", "destroy")->name("admin.brands-destroy");
  });
});


Route::get("/", [HomeController::class, "index"])->name("home");