<header class="border-b border-gray-200 pb-3">
  <div class="max-w-[1400px] mx-auto">
    <div class="flex items-center justify-between pt-4">
      <div class="flex items-center gap-5">
        <h1 class="text-2xl font-bold text-blue-600">Tohen.com</h1>
        <div class="flex items-center gap-2 rounded-md border border-gray-100 p-2 w-[450px]">
          <x-heroicon-o-magnifying-glass class="w-5 h-5 text-gray-600"/>
          <input type="text" placeholder="What are you looking for?" class="text-sm text-gray-600 outline-none flex-1">
        </div>
      </div>

      <div class="flex items-center gap-5">
        <div class="relative">
          <div class="absolute -top-2 -right-3 bg-red-400 rounded-md px-1">
            <p class="text-[10px] text-white">100</p>
          </div>
          <x-heroicon-o-shopping-cart class="w-6 h-6"/>
        </div>
        <div class="relative">
          <div class="absolute -top-2 -right-3 bg-red-400 rounded-md px-1">
            <p class="text-[10px] text-white">100</p>
          </div>
          <x-heroicon-o-heart class="w-6 h-6"/>
        </div>
        <div x-data="{open: false}" class="relative ml-4 border-l border-gray-300 pl-5">
          @if (!Auth::check())
            <a href="{{ route("login") }}">
              <x-heroicon-o-user-circle class="w-6 h-6"/>
            </a>
          @else
            <div @click="open = !open" class="flex items-center gap-3">
              <div class="flex items-center justify-center size-10 rounded-full bg-gray-200">
                <p>HE</p>
              </div>
              <div class="flex items-center gap-2 cursor-pointer">
                <div class="flex flex-col">
                  <p class="text-[12px] text-gray-400">Welcome back!</p>
                  <p class="text-sm font-medium">{{ auth()->user()->name }}</p>
                </div>
                <x-heroicon-s-chevron-down class="size-4.5 text-black"/>
              </div>
            </div>

            <div x-show="open" @click.away="open = false"
                class="absolute right-0 mt-2 w-48 bg-white border border-gray-200 rounded shadow-lg z-50">
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="w-full text-left px-4 py-2 hover:bg-gray-100">Logout</button>
                </form>
            </div>
          @endif
        </div>
      </div>
    </div>
  </div>
</header>