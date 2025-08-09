<x-layout.admin-layout>
  <x-slot:title>
    {{ $title }}
  </x-slot:title>

  <div x-data class="px-5 pt-10">
    <form method="POST" action="{{ route("admin.products-create") }}" class="flex flex-col gap-3">
      @csrf
      <div class="flex flex-col gap-3">
        <label for="name" class="font-normal">Product Name</label>
        <input 
          type="text" 
          name="name"
          id="name"
          value="{{ $product->name }}"
          placeholder="Enter prouct name here..." 
          class="py-2 px-4 border border-gray-200 shadow-sm rounded-md">
        @error('name')
          <p class="text-red-500 text-sm">{{ $message }}</p>
        @enderror
      </div>
      <div class="flex flex-col gap-3">
        <label for="slug" class="font-normal">Product Slug</label>
        <input 
          type="text" 
          name="slug"
          id="slug"
          value="{{ $product->slug }}"
          readonly
          class="py-2 px-4 bg-gray-100 cursor-default outline-none border border-gray-200 shadow-sm rounded-md">
        <p class="text-gray-500 text-sm">Automatically filled while product name is filled</p>
        @error('slug')
          <p class="text-red-500 text-sm">{{ $message }}</p>
        @enderror
      </div>
      <div class="flex flex-col gap-3">
        <label for="price" class="font-normal">Product Price</label>
        <input 
          type="number" 
          name="price"
          id="price"
          value="{{ $product->price }}"
          placeholder="Enter prouct price here..." 
          class="py-2 px-4 border border-gray-200 shadow-sm rounded-md">
        @error('price')
          <p class="text-red-500 text-sm">{{ $message }}</p>
        @enderror
      </div>
      <div class="flex flex-col gap-3">
        <label for="category" class="font-normal">Product Category</label>
        <select 
          name="category" 
          id="category" 
          value="{{ $product->category_id }}"
          class="py-2 px-4 border border-gray-200 shadow-sm rounded-md">>
          <option value="">Choose product category</option>
          @foreach ($categories as $category)
            <option {{ $product->category_id == $category->id ? "selected" : "" }} value="{{ $category->id }}">{{ $category->name }}</option>    
          @endforeach
        </select>
        @error('category')
          <p class="text-red-500 text-sm">{{ $message }}</p>
        @enderror
      </div>
      <div class="flex flex-col gap-3">
        <label for="brand" class="font-normal">Product Brand</label>
        <select 
          name="brand" 
          id="brand" 
          value="{{ $product->brand_id }}"
          class="py-2 px-4 border border-gray-200 shadow-sm rounded-md">>
          <option value="">Choose product brand</option>
          @foreach ($brands as $brand)
            <option {{ $product->brand_id == $brand->id ? "selected" : "" }} value="{{ $brand->id }}">{{ $brand->name }}</option>    
          @endforeach
        </select>
        @error('brand')
          <p class="text-red-500 text-sm">{{ $message }}</p>
        @enderror
      </div>
       <div class="flex flex-col gap-3">
        <label for="stocks" class="font-normal">Product Stocks</label>
        <input 
          type="number" 
          name="stocks"
          id="stocks"
          value="{{ $product->stocks }}"
          placeholder="Enter prouct stocks here..." 
          class="py-2 px-4 border border-gray-200 shadow-sm rounded-md">
        @error('stocks')
          <p class="text-red-500 text-sm">{{ $message }}</p>
        @enderror
      </div>
       <div class="flex flex-col gap-3">
        <label for="description" class="font-normal">Product Description</label>
        <textarea 
          name="description"
          id="description"
          rows="10"
          value="{{ $product->description }}"
          placeholder="Enter prouct description here..." 
          class="py-2 px-4 border border-gray-200 shadow-sm rounded-md">{{ $product->description }}</textarea>
        @error('price')
          <p class="text-red-500 text-sm">{{ $message }}</p>
        @enderror
      </div>
      <div class="flex items-center justify-end gap-2">
        <button type="button" @click="window.location='{{ route("admin.products") }}'" class="cursor-pointer bg-gray-300 text-black py-2 px-4 rounded-md">Cancel</button>
        <button type="submit" class="cursor-pointer bg-blue-600 text-white py-2 px-4 rounded-md">Submit</button>
      </div>
    </form>
  </div>
</x-layout.admin-layout>

<script>
  $(document).ready(function () {
    $("#name").on("input", function(e) {
      const name = e.target.value
      let slug = name
        .toLowerCase()
        .replace(/[^a-z0-9\s-]/g, '')   
        .trim()
        .replace(/\s+/g, '-')           
        .replace(/-+/g, '-');    
      $("#slug").val(slug)
    })
  });
</script>