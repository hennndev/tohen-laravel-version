<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta http-equiv="X-UA-Compatible" content="ie=edge">
  <script src="//unpkg.com/alpinejs" defer></script>
  <title>Tohen - {{ $title }}</title>
  @vite(["resources/css/app.css"])
</head>
<body>
  <main class="flex items-center justify-center min-h-screen">
    {{ $slot }}
  </main>
</body>
</html>