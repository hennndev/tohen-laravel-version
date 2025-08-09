<x-layout.admin-layout>
  <x-slot:title>
    {{ $title }}
  </x-slot:title>

  <div class="px-5 py-10">
    <div class="flex items-center justify-end gap-3">
      <div class="py-2 px-3 rounded-md shadow-sm border border-gray-200">
        <x-heroicon-o-funnel class="size-5"/>
      </div>
      <a href="" class="flex items-center bg-transparent shadow-sm border border-gray-200 text-black rounded-md py-2 px-4">
        <x-heroicon-o-arrow-down-tray class="size-5 text-black mr-2"/>
        Export data
      </a>
      <a href="{{ route("admin.products-add") }}" class="flex items-center bg-blue-600 text-white rounded-md py-2 px-4">
        <x-heroicon-o-plus class="size-5 text-white mr-2"/>
        Add new product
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
                  <th scope="col" class="px-6 py-3 text-start text-xs font-medium text-gray-500 uppercase dark:text-neutral-500">Name</th>
                  <th scope="col" class="px-6 py-3 text-start text-xs font-medium text-gray-500 uppercase dark:text-neutral-500">Price</th>
                  <th scope="col" class="px-6 py-3 text-start text-xs font-medium text-gray-500 uppercase dark:text-neutral-500">Brand</th>
                  <th scope="col" class="px-6 py-3 text-start text-xs font-medium text-gray-500 uppercase dark:text-neutral-500">Category</th>
                  <th scope="col" class="px-6 py-3 text-start text-xs font-medium text-gray-500 uppercase dark:text-neutral-500">Stocks</th>
                  
                  <th scope="col" class="px-6 py-3 text-end text-xs font-medium text-gray-500 uppercase dark:text-neutral-500">Action</th>
                </tr>
              </thead>
              <tbody x-data>
                @if (count($products) > 0)
                  @foreach ($products as $product)
                    <tr class="odd:bg-white even:bg-gray-100">
                      <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-800">1</td>
                      <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-800">{{ $product->name }}</td>
                      <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-800 font-semibold">{{ $product->price }}</td>
                      <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-800 font-semibold">{{ $product->brand->name }}</td>
                      <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-800 font-semibold">
                        {{ $product->category->name }}
                      </td>
                      <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-800 font-semibold">{{ $product->stocks }}</td>
                      <td class="px-6 py-4 whitespace-nowrap text-end text-sm font-medium">
                        <button @click="window.location='{{ route("admin.products-edit", $product["id"])}}'" type="button" class="cursor-pointer inline-flex items-center gap-x-2 text-sm font-semibold rounded-lg border border-transparent text-blue-600 hover:text-blue-800 focus:outline-hidden focus:text-blue-800 disabled:opacity-50 disabled:pointer-events-none dark:text-blue-500 dark:hover:text-blue-400 dark:focus:text-blue-400 mr-2">Edit</button>
                        <button type="button" class="inline-flex items-center gap-x-2 text-sm font-semibold rounded-lg border border-transparent text-red-600 hover:text-red-800 focus:outline-hidden focus:text-red-800 disabled:opacity-50 disabled:pointer-events-none dark:text-red-500 dark:hover:text-red-400 dark:focus:text-red-400">Delete</button>
                      </td>
                    </tr>
                  @endforeach
                @endif
                </tbody>
              </table>
              @if (count($products) < 1)
                <div class="flex items-center justify-center h-[100px]">
                  <p class="text-gray-600">You didn't have data yet</p>
                </div>
              @endif
            </div>
        </div>
        {{ $products->links() }}
      </div>
    </div>
  </div>
</x-layout.admin-layout>