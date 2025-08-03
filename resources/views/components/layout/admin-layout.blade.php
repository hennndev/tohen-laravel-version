<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta http-equiv="X-UA-Compatible" content="ie=edge">
  <script src="//unpkg.com/alpinejs" defer></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js" integrity="sha512-v2CJ7UaYy4JwqLDIrZUI/4hqeoQieOmAZNXBeQyjo21dadnwR+8ZaIJVT8EE2iyI61OV8e6M8PP2/4hpQINQ/g==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
  <title>Tohen.com Admin - {{ $title }}</title>
  @vite(["resources/css/app.css"])
</head>
<body>
  <div class="flex">
    <x-admin.sidebar></x-admin.sidebar>
    <div class="flex flex-col flex-1">
      <x-admin.header>
        <x-slot:title>
          {{ $title }}
        </x-slot:title>
      </x-admin.header>
      {{ $slot }}
    </div>
  </div>
</body>
</html>