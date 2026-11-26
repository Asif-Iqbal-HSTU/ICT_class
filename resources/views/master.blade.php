<!doctype html>
<html>
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
  </head>
  <body>
    <nav class="bg-gray-800 text-white p-4">
      <ul class="flex space-x-4">
        <li><a href="{{ url('/') }}" class="hover:underline">Home</a></li>
        <li><a href="{{ route('lozenge') }}" class="hover:underline">Lozenge</a></li>
      </ul>
    </nav>
    @yield('abc')
    <footer class="bg-gray-800 text-white p-4 mt-4 text-center">
      <p>&copy; 2024 Your Application. All rights reserved.</p>
    </footer>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
  </body>
</html>