<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'Laravel') }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600" rel="stylesheet" />

    <!-- Styles / Scripts -->
    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
      @vite(['resources/css/app.css', 'resources/js/app.js'])
    @endif
  </head>

  <body class="bg-black text-gray-200 flex p-6 lg:p-8 items-center lg:justify-center min-h-screen flex-col">

    <!-- Header -->
    <header class="w-full lg:max-w-4xl max-w-[335px] text-sm mb-6">
      @if (Route::has('login'))
        <nav class="flex items-center justify-end gap-4">
          @auth
            <a href="{{ url('/dashboard') }}"
               class="px-5 py-1.5 border border-purple-700 text-purple-300 hover:bg-purple-800 hover:text-white rounded-sm transition">
              Dashboard
            </a>
          @else
            <a href="{{ route('login') }}"
               class="px-5 py-1.5 border border-transparent text-gray-300 hover:text-purple-400 transition">
              Log in
            </a>
            @if (Route::has('register'))
              <a href="{{ route('register') }}"
                 class="px-5 py-1.5 border border-purple-700 text-purple-300 hover:bg-purple-800 hover:text-white rounded-sm transition">
                Register
              </a>
            @endif
          @endauth
        </nav>
      @endif
    </header>

    <!-- Main Section -->
    <div class="flex items-center justify-center w-full transition-opacity opacity-100 duration-700 lg:grow">
      <main class="flex max-w-[335px] w-full flex-col-reverse lg:max-w-4xl lg:flex-row">

        <!-- Text Panel -->
        <div class="flex-1 p-6 pb-12 lg:p-20 bg-gray-900 text-gray-200 border border-purple-800 rounded-bl-lg rounded-br-lg lg:rounded-tl-lg lg:rounded-br-none shadow-lg">
          <h1 class="mb-1 font-semibold text-purple-400 text-xl">Let's get started 🚀</h1>
          <p class="mb-4 text-gray-400">Laravel has an incredibly rich ecosystem.<br>Start exploring with the resources below.</p>

          <ul class="flex flex-col mb-6">
            <li class="flex items-center gap-4 py-2">
              <span class="flex items-center justify-center rounded-full bg-purple-800 w-4 h-4">
                <span class="w-2 h-2 bg-purple-400 rounded-full"></span>
              </span>
              <span>
                Read the
                <a href="https://laravel.com/docs" target="_blank"
                   class="font-medium text-purple-400 hover:text-purple-300 underline underline-offset-4 ml-1">
                  Documentation →
                </a>
              </span>
            </li>

            <li class="flex items-center gap-4 py-2">
              <span class="flex items-center justify-center rounded-full bg-purple-800 w-4 h-4">
                <span class="w-2 h-2 bg-purple-400 rounded-full"></span>
              </span>
              <span>
                Watch tutorials on
                <a href="https://laracasts.com" target="_blank"
                   class="font-medium text-purple-400 hover:text-purple-300 underline underline-offset-4 ml-1">
                  Laracasts →
                </a>
              </span>
            </li>
          </ul>

          <a href="https://cloud.laravel.com" target="_blank"
             class="inline-block bg-purple-700 hover:bg-purple-800 text-white px-5 py-2 rounded-md font-semibold transition">
            🚀 Deploy now
          </a>
        </div>

        <!-- Illustration / Right Side -->
        <div class="bg-gray-950 relative lg:-ml-px -mb-px lg:mb-0 rounded-t-lg lg:rounded-t-none lg:rounded-r-lg aspect-[335/376] lg:aspect-auto w-full lg:w-[438px] shrink-0 overflow-hidden border border-purple-800 shadow-inner">
          <div class="absolute inset-0 flex items-center justify-center">
            <h1 class="text-purple-700 text-5xl font-extrabold opacity-20">LARAVEL</h1>
          </div>
        </div>

      </main>
    </div>

  </body>
</html>
