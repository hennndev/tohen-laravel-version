<div class="w-full border-b border-gray-200 flex items-center justify-between p-4">
  <h1 class="font-semibold text-lg text-[#111]">{{ $title }}</h1>

  <div class="flex items-center gap-4">
    <div x-data="{ search: '{{ request('search') }}' }" class="flex items-center p-2 border shadow-sm  border-gray-200 rounded-lg w-[300px]">
      <x-heroicon-o-magnifying-glass class="cursor-pointer size-5 mr-2"/>
      <input 
        type="text" 
        x-model="search"
        placeholder="Search..." 
        class="flex-1 outline-none"
        x-on:keydown.enter="window.location = '?search=' + encodeURIComponent(search)">
    </div>
    <div class="p-2 border shadow-sm border-gray-200 rounded-lg">
      <x-heroicon-o-envelope class="size-5"/>
    </div>
    <div class="p-2 border shadow-sm border-gray-200 rounded-lg">
      <x-heroicon-o-bell class="size-5"/>
    </div>
    <div x-data="{open: false}" class="relative ml-5">
      <div @click="open = !open" class="flex items-center cursor-pointer gap-3">
        <div class="flex items-center justify-center size-10 rounded-md bg-gray-200">
            <p>HE</p>
        </div>
        <div class="flex items-center gap-5 cursor-pointer">
            <div class="flex flex-col">
              <p class="text-[12px] text-gray-400">Admin</p>
              <p class="text-sm font-medium">{{ auth()->user()->name }}</p>
            </div>
            <div class="flex flex-col justify-between">
              <x-heroicon-s-chevron-up class="size-4.5 text-black"/>
              <x-heroicon-s-chevron-down class="size-4.5 text-black"/>
            </div>
          </div>
      </div>
      <div x-show="open" @click.away="open = false"
        class="absolute right-0 mt-2 w-48 bg-white border border-gray-200 rounded shadow-lg z-50">
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="w-full text-left px-4 py-2 hover:bg-gray-100 cursor-pointer">Logout</button>
        </form>
      </div>
    </div>
  </div>
</div>
