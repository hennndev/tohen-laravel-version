<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function show_login() {
      $title = "Login";
      return view("auth/login", compact("title"));
    }

    public function show_register() {
      $title = "Register";
      return view("auth/register", compact("title"));
    }

    public function show_forgotpassword() {
      $title = "Forgot Password";
      return view("auth/forgot-password", compact("title"));
    }

    public function auth(Request $request) {
      $validated_data = $request->validate([
        "email" => "required|string|email:dns",
        "password" => "required|string|min:6"
      ]);
      $user = User::where("email", $validated_data["email"])->first();
      if(!$user) {
        return back()->withErrors([
          "error" => "Email not yet registered"
        ]);
      }
      if(!Hash::check($validated_data["password"], $user->password)) {
        return back()->withErrors([
          "error" => "Password incorrect"
        ]);
      }
      $remember = $request->filled("remember");
      Auth::login($user, $remember);
      $request->session()->regenerate();

      switch($user->role) {
        case "customer":
          return redirect()->route("home");
          break;
        case "admin":
          return redirect()->route("admin.dashboard");
          break;
        default: break;
      };
    }

    public function create(Request $request) {
      $validated_data = $request->validate([
        "name" => "required|string",
        "email" => "required|string|email:dns",
        "password" => "required|string|min:6|confirmed"
      ]);
      $user = User::where("email", $validated_data["email"])->first();
      if($user) {
        return back()->withErrors([
          "error" => "Email already exist"
        ]);
      };
      $user = User::create([
        "name" => $validated_data["name"],
        "email" => $validated_data["email"],
        "password" => Hash::make($validated_data["password"]),
        "role" => "customer"
      ]);
      Auth::login($user);
      $request->session()->regenerate();
      return redirect()->route("home");
    }
    public function logout(Request $request) {
      Auth::logout();
      $request->session()->invalidate();
      $request->session()->regenerateToken();

      return redirect()->route("login");
    }
}
