<x-layout.auth-layout>
  <x-slot:title>
    {{ $title }}
  </x-slot:title>
  <div class="w-[400px] mx-auto">
    <div class="flex items-center flex-col gap-2">
      <h1 class="text-3xl font-semibold text-black">Welcome Back</h1>
      <p class="text-gray-600 font-normal">Enter your email and password to access your account</p>
    </div>
    <form x-data="{loading: false}" x-on:submit="loading = true" method="POST" action="{{ route("auth") }}" class="mt-10 flex flex-col gap-5">
      @csrf
      @if ($errors->has("error"))
        <div class="w-full bg-red-50 rounded-md border border-red-200 p-3">
          <p class="text-base text-red-900 font-normal">
            {{ $errors->first("error") }}
          </p>
        </div>
      @endif
      <div class="flex flex-col font-[400] text-[14px] text-[#000000] tracking-[0.5%] leading-[22px]">
        <label for="email">Email</label>
        <input 
          type="email"
           name="email" 
           id="email" 
           value="{{ old("email") }}"
           placeholder="Enter your email" 
           class="shadow-sm border border-gray-100 rounded-md py-2 px-4">
        @error('email')
            <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
        @enderror
      </div>

      <div class="flex flex-col gap-1">
        <label for="password">Password</label>
        <input 
          type="password" 
          name="password" 
          id="password" 
          placeholder="Enter your password" 
          class="shadow-sm border border-gray-100 rounded-md py-2 px-4">
        @error('password')
            <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
        @enderror
      </div>
      <div class="flex items-center justify-between">
        <div class="flex items-center gap-1.5"> 
          <input id="remember" name="remember" type="checkbox" class="size-3.5">
          <label for="remember" class="text-sm text-gray-500">Remember Me</label>
        </div>
        <a href="{{ route("forgot-password") }}" class="text-blue-600 text-sm font-normal hover:underline">Forgot your password</a>
      </div>
      <button 
        type="submit" 
        :disabled="loading"
        class="w-full cursor-pointer hover:opacity-90 p-2 rounded-md shadow-sm"
        :class="loading ? 'bg-gray-300 text-black' : 'bg-blue-600 text-white'">
        <span x-show="loading">
          Loading...
        </span>
        <span x-show="!loading">Log In</span>
      </button>
      <p class="text-center text-sm text-gray-500">Don't have an account? <a href="{{ route("register") }}" class="text-blue-600 hover:underline">Create account</a></p>
    </form>
  </div>
</x-layout.auth-layout>