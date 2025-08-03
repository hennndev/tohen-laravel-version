<style>[x-cloak] { display: none !important; }</style>

<div class="w-[300px] bg-[#222] h-screen sticky top-0">
  <div class="p-3">
    <h1 class="text-2xl text-white font-bold text-center">Tohen Admin</h1>

    <div x-data="{open: null}" class="mt-10 flex flex-col gap-7 px-5">
      <div class="flex items-center gap-3 cursor-pointer">
        <x-heroicon-o-home class="size-6 text-white"/>
        <a href="" class="text-white text-lg font-medium">Dashboard</a>
      </div>
      {{-- products --}}
      <div @click="open = open == 'products' ? null : 'products'" class="flex items-center justify-between cursor-pointer">
        <div class="flex items-center gap-3">
          <x-heroicon-o-building-storefront class="size-6 text-white"/>
          <p class="text-white text-lg font-medium">Products</p>
        </div>
        <x-heroicon-o-chevron-down x-cloak x-show="open != 'products'" class="size-5 text-white"/>
        <x-heroicon-o-chevron-up x-cloak x-show="open == 'products'" class="size-5 text-white"/>
      </div>
      <div 
        x-cloak x-show="open == 'products'" 
        x-transition:enter="transition ease-out duration-200"
        x-transition:enter-start="transform -translate-y-3"
        x-transition:enter-end="transform translate-y-0"
        class="ml-4 flex flex-col gap-5">
        <div class="flex items-center gap-3">
          <x-heroicon-o-hashtag class="size-6 text-white"/>
          <a href="{{ route("admin.products") }}" class="text-white text-lg font-medium">Products</a>
        </div>
        <div class="flex items-center gap-3">
          <x-heroicon-o-hashtag class="size-6 text-white"/>
          <a href="{{ route("admin.products-add") }}" class="text-white text-lg font-medium">Add Product</a>
        </div>
      </div>
      {{-- end products --}}
      
      {{-- categories --}}
      <div @click="open = open =='categories' ? null : 'categories'" class="flex items-center justify-between cursor-pointer">
        <div class="flex items-center gap-3">
          <x-heroicon-o-rectangle-group class="size-6 text-white"/>
          <p class="text-white text-lg font-medium">Categories</p>
        </div>
        <x-heroicon-o-chevron-down x-cloak x-show="open != 'categories'" class="size-5 text-white"/>
        <x-heroicon-o-chevron-up x-cloak x-show="open == 'categories'" class="size-5 text-white"/>
      </div>
      <div 
        x-cloak x-show="open == 'categories'" 
        x-transition:enter="transition ease-out duration-200"
        x-transition:enter-start="transform -translate-y-3"
        x-transition:enter-end="transform translate-y-0"
        class="ml-4 flex flex-col gap-5">
        <div class="flex items-center gap-3">
          <x-heroicon-o-hashtag class="size-6 text-white"/>
          <a href="{{ route("admin.categories") }}" class="text-white text-lg font-medium">Categories</a>
        </div>
        <div class="flex items-center gap-3">
          <x-heroicon-o-hashtag class="size-6 text-white"/>
          <a href="{{ route("admin.categories-add") }}" class="text-white text-lg font-medium">Add Category</a>
        </div>
      </div>
      {{-- end categories --}}

      {{-- brands --}}
      <div @click="open = open == 'brands' ? null : 'brands'" class="flex items-center justify-between cursor-pointer">
        <div class="flex items-center gap-3">
          <x-heroicon-o-tag class="size-6 text-white"/>
          <p class="text-white text-lg font-medium">Brands</p>
        </div>
        <x-heroicon-o-chevron-down x-cloak x-show="open != 'brands'" class="size-5 text-white"/>
        <x-heroicon-o-chevron-up x-cloak x-show="open == 'brands'" class="size-5 text-white"/>
      </div>
      <div 
        x-cloak x-show="open == 'brands'" 
        x-transition:enter="transition ease-out duration-200"
        x-transition:enter-start="transform -translate-y-3"
        x-transition:enter-end="transform translate-y-0"
        class="ml-4 flex flex-col gap-5">
        <div class="flex items-center gap-3">
          <x-heroicon-o-hashtag class="size-6 text-white"/>
          <a href="{{ route("admin.brands") }}" class="text-white text-lg font-medium">Brands</a>
        </div>
        <div class="flex items-center gap-3">
          <x-heroicon-o-hashtag class="size-6 text-white"/>
          <a href="{{ route("admin.brands-add") }}" class="text-white text-lg font-medium">Add Brand</a>
        </div>
      </div>
      {{-- end brands --}}
    </div>
  </div>
</div>