<!-- filepath: f:\laragon\www\example-app\resources\views\components\layouts\app.blade.php -->
<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full bg-gray-900">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title ?? 'Page Title' }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="stylesheet" href="https://rsms.me/inter/inter.css">
    <script src="https://cdn.jsdelivr.net/npm/@tailwindplus/elements@1" type="module"></script>
  </head>
  <body class="h-full">
    <div class="min-h-full">
      <livewire:navbar />

      <livewire:header :title="$title ?? 'Page Title'" />

      <main>
        <div class="mx-auto max-w-7xl px-4 py-6 sm:px-6 lg:px-8">
          <!-- Your content -->
          <p class="text-white">Welcome to my {{ $title }}!!!</p>
          {{ $slot }}
        </div>
      </main>
    </div>
  </body>
</html>