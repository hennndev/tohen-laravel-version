<x-layout.admin-layout>
  <x-slot:title>
    {{ $title }}
  </x-slot:title>

  <div class="px-5 py-10">
    <div class="flex items-center justify-end gap-3">
      <a href="{{ route("admin.categories-add") }}" class="flex items-center bg-blue-600 text-white rounded-md py-2 px-4">
        <x-heroicon-o-plus class="size-5 text-white mr-2"/>
        Add new category
      </a>
    </div>


    <div class="flex flex-col mt-5 gap-10">
      <div class="-m-1.5 overflow-x-auto shadow-md rounded-md">
        <div class="p-1.5 min-w-full inline-block align-middle">
          <div class="overflow-hidden">
            <table class="min-w-full divide-y divide-gray-200">
              <thead>
                <tr>
                  <th scope="col" class="px-6 py-3 text-start text-xs font-medium text-gray-500 uppercase dark:text-neutral-500">No</th>
                  <th scope="col" class="px-6 py-3 text-start text-xs font-medium text-gray-500 uppercase dark:text-neutral-500">Category</th>
                  <th scope="col" class="px-6 py-3 text-start text-xs font-medium text-gray-500 uppercase dark:text-neutral-500">Slug</th>
                  <th scope="col" class="px-6 py-3 text-end text-xs font-medium text-gray-500 uppercase dark:text-neutral-500">Action</th>
                </tr>
              </thead>
              <tbody x-data>
                @if (count($categories) > 0)
                  @foreach ($categories as $index => $category)
                    <tr class="odd:bg-white even:bg-gray-100">
                      <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-800">{{ $index + 1 }}</td>
                      <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-800">{{ $category->name }}</td>
                      <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-800 font-semibold">{{ $category->slug }}</td>
                      <td class="px-6 py-4 whitespace-nowrap text-end text-sm font-medium">
                        <button @click="window.location='{{ route("admin.categories-edit", $category["id"]) }}'" type="button" class="inline-flex items-center gap-x-2 text-sm font-semibold cursor-pointer rounded-lg border border-transparent text-blue-600 hover:text-blue-800 focus:outline-hidden focus:text-blue-800 disabled:opacity-50 disabled:pointer-events-none dark:text-blue-500 dark:hover:text-blue-400 dark:focus:text-blue-400 mr-2">Edit</button>
                        <button data-id="{{ $category->id }}" type="button" class="destroy-btn cursor-pointer inline-flex items-center gap-x-2 text-sm font-semibold rounded-lg border border-transparent text-red-600 hover:text-red-800 focus:outline-hidden focus:text-red-800 disabled:opacity-50 disabled:pointer-events-none dark:text-red-500 dark:hover:text-red-400 dark:focus:text-red-400">Delete</button>
                      </td>
                    </tr>
                  @endforeach
                @endif
              </tbody>
            </table>
            @if (count($categories) < 1)
              <div class="flex items-center justify-center h-[100px]">
                <p class="text-gray-600">You didn't have data yet</p>
              </div>
            @endif
          </div>
        </div>
      </div>
      {{ $categories->links() }}
    </div>
  </div>
</x-layout.admin-layout>


<script>
  $(document).ready(function () {
    $(".destroy-btn").click(function (e) { 
      e.preventDefault();
      const id = $(this).data("id");
      const isConfirmed = confirm("This category will deleted permanently. Confirmed?")
      if(isConfirmed) {
        $.ajax({
          type: "delete",
          url: `/admin/categories/${id}`,
          data: {
            _token: "{{ csrf_token() }}"
          },
          success: function (response) {
            console.log(response)
            $(this).closest("tr").remove();
            alert("Category success deleted");
          }.bind(this),
          error: (err) => {
            console.log(err)
          }
        });
      }
    });
  });
</script>