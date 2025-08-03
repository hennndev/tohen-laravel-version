<x-layout.admin-layout>
  <x-slot:title>
    {{ $title }}
  </x-slot:title>

  <div x-data="{
    originalName: '{{ $category->name }}',
    name: '{{ $category->name }}',
    get disabled() {
      return this.name.trim() === this.originalName.trim();
    }
  }" class="px-5 pt-10">
    <form method="POST" action="{{ route("admin.categories-update", $category->id) }}" class="flex flex-col gap-3">
      @csrf
      @method("PUT")
      <div class="flex flex-col gap-3">
        <label for="name" class="font-normal">Category Name</label>
        <input 
          type="text" 
          name="name"
          id="name"
          x-model="name"
          placeholder="Enter category name here..." 
          class="py-2 px-4 border border-gray-200 shadow-sm rounded-md">
        @error('name')
          <p class="text-red-500 text-sm">{{ $message }}</p>
        @enderror
      </div>
      <div class="flex flex-col gap-3">
        <label for="slug" class="font-normal">Category slug</label>
        <input 
          type="text" 
          name="slug"
          id="slug"
          readonly
          value="{{ $category->slug }}"
          class="py-2 px-4 bg-gray-100 cursor-default outline-none border border-gray-200 shadow-sm rounded-md">
        <p class="text-gray-500 text-sm">Automatically filled while category name is filled</p>
      </div>
      <div class="flex items-center justify-end gap-2">
        <button type="button" @click="window.location='{{ route("admin.categories") }}'" class="cursor-pointer bg-gray-300 text-black py-2 px-4 rounded-md">Cancel</button>
        <button 
          type="submit" 
          :disabled="disabled" 
          class="py-2 px-4 rounded-md"
          :class="disabled ? 'bg-gray-300 text-black cursor-not-allowed' : 'bg-blue-600 text-white cursor-pointer'"
          >Submit</button>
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