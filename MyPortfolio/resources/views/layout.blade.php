<!doctype html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>{{ $profile->name }} Portfolio</title>
  @vite(['resources/js/app.js'])
</head>
<body class="bg-gray-100 text-gray-900">
  <header class="bg-white shadow py-4">
    <div class="container mx-auto px-6 flex justify-between">
      <div class="font-bold">{{ $profile->name }}</div>
      <nav class="space-x-4">
        <a href="#hero" class="hover:underline">Home</a>
        <a href="#projects" class="hover:underline">Projects</a>
      </nav>
    </div>
  </header>

  <main class="container mx-auto px-6">
    @yield('content')
  </main>

  <footer class="bg-white text-center py-4 mt-12 border-t">
    © {{ date('Y') }} {{ $profile->name }}. All rights reserved.
  </footer>
</body>
</html>
