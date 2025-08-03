<x-layout.auth-layout>
  <x-slot:title>
    {{ $title }}
  </x-slot:title>
  <div class="w-[400px] mx-auto">
    <div class="flex items-center flex-col gap-2">
      <h1 class="text-3xl font-semibold text-black">Create Account</h1>
      <p class="text-gray-600 font-normal text-center">Create your new account and explore all goos what you looking for.</p>
    </div>
    <form x-data="{loading : false}" x-on:submit="loading = true" method="POST" action="{{ route("auth.create") }}" class="mt-10 flex flex-col gap-5">
      @csrf
      @if ($errors->has("error"))
        <p class="text-base text-red-900 font-normal">
          {{ $errors->first("error") }}
        </p>
      @endif
      <div class="flex flex-col gap-1">
        <label for="name">name</label>
        <input 
          type="text" 
          name="name" 
          id="name" 
          value="{{ old("name") }}"
          placeholder="Enter your name" 
          class="shadow-sm border border-gray-100 rounded-md py-2 px-4">
        @error('name')
          <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
        @enderror
      </div>
      <div class="flex flex-col gap-1">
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
          class="shadow-sm border border-gray-100 rounded-md py-2 px-4">
        @error('password')
          <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
        @enderror
      </div>
      <div class="flex flex-col gap-1">
        <label for="password_confirmation">Password Confirmation</label>
        <input 
          type="password" 
          name="password_confirmation" 
          id="password_confirmation"  
          class="shadow-sm border border-gray-100 rounded-md py-2 px-4">
      </div>
      <button 
        type="submit" 
        :disabled="loading" 
        class="w-full cursor-pointer hover:opacity-90 p-2 rounded-md shadow-sm"
        :class="loading ? 'bg-gray-300 text-black' : 'bg-blue-600 text-white'">
        <span x-show="loading">Loading...</span>
        <span x-show="!loading">Register</span>
      </button>
      <p class="text-center text-sm text-gray-500">Already have an account? <a href="{{ route("login") }}" class="text-blue-600 hover:underline">Login</a></p>
    </form>
  </div>
</x-layout.auth-layout>