<!doctype html>
<html>

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <!-- Tailwind CSS Play CDN Script -->
  <script src="https://cdn.tailwindcss.com"></script>
  <title>Tailwind 3 CDN Example</title>
</head>

<body class="text-center bg-linear-to-b from-gray-200 via-gray-300 to-gray-400">
  @if(session('msg'))
    <Script>
      console.log(session('msg'))
    </Script>
  @endif
  <x-header />
  <main class="mx-auto px-6 py-12 max-w-5xl">
    {{ $slot }}

  </main>

</body>

</html>