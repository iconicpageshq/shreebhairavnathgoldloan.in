<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>{{ $title ?? 'Shree Bhairavnath Gold Loan' }}</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <script>
    /*
      Override color tokens so existing Tailwind utility classes (e.g. bg-amber-600,
      from-amber-600, text-amber-700) map to the new professional palette:
        - white:   #ffffff
        - primary: #0077ff (used as amber-500 / amber-600 etc)
        - neutral: #3b3a38 (used as gray-800/900)
      We keep the same utility class names so templates don't need mass edits.
    */
    tailwind.config = {
      theme: {
        extend: {
          colors: {
            // Map 'amber' to the primary blue scale (so existing amber classes become blue)
            amber: {
              50:  '#ffffff',
              100: '#eaf4ff',
              200: '#cfe9ff',
              300: '#9ed0ff',
              400: '#4da9ff',
              500: '#0077ff',
              600: '#0063e6',
              700: '#004bb3',
              800: '#003280',
              900: '#00184d'
            },
            // Map 'orange' to a close blue/indigo so gradients keep working
            orange: {
              50:  '#f8fbff',
              100: '#eaf4ff',
              200: '#cfe9ff',
              300: '#9ed0ff',
              400: '#4da9ff',
              500: '#0077ff',
              600: '#0063e6',
              700: '#004bb3',
              800: '#003280',
              900: '#00184d'
            },
            // Ensure gray dark tone matches the provided neutral
            gray: {
              50:  '#fafafa',
              100: '#f5f5f5',
              200: '#e5e5e5',
              300: '#d4d4d4',
              400: '#a8a8a8',
              500: '#787676',
              600: '#595857',
              700: '#444240',
              800: '#3b3a38',
              900: '#2b2a29'
            }
          },
          borderRadius: { '2xl':'1rem' }
        }
      }
    }
  </script>
</head>
<body class="min-h-screen bg-gradient-to-br from-amber-50 to-orange-50 text-gray-900">
  <div class="min-h-screen">
    <!-- Header -->
   <!-- MODERN PROFESSIONAL HEADER -->
<header class="sticky top-0 z-50 border-b border-transparent bg-[#0C2B4E] backdrop-blur-md shadow-sm">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="flex h-20 items-center justify-between">

      <!-- Left: Logo + Title -->
      <div class="flex items-center space-x-3">
        <div class="flex h-12 w-12 items-center justify-center rounded-2xl">
          <!-- Logo image (place your image at public/images/logo.png). If missing, fall back to emoji -->
          @if (file_exists(public_path('images/logo.png')))
            <img src="{{ asset('images/logo.png') }}" alt="Logo" class="h-25 w-25 object-contain drop-shadow-sm" />
          @else

          @endif
        </div>
        <div class="leading-tight">
          <h1 class="text-xl font-bold text-white tracking-tight">
            श्री भैरवनाथ नागरी सहकारी पतसंस्था मर्यादित पुणे
          </h1>
        </div>
      </div>

      <!-- Right: Auth Buttons -->
      <div class="flex items-center space-x-4">
        @auth
          <div class="hidden sm:flex items-center space-x-2">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
            </svg>
            <span class="text-sm font-medium text-white">
              {{ auth()->user()->name }}
            </span>
          </div>
          <form method="POST" action="{{ route('logout') }}" class="inline">
            @csrf
            <button
              class="rounded-xl bg-gradient-to-r from-[#fdfeff] to-[#ffffff] px-5 py-2 text-sm font-semibold text-black shadow-md transition hover:shadow-lg hover:brightness-110 focus:outline-none focus:ring-2 focus:ring-blue-500/40">
              Logout
            </button>
          </form>
        @endauth

        @guest
          <a href="{{ route('login') }}"
             class="rounded-xl border border-gray-300/70 bg-white px-5 py-2 text-sm font-semibold text-gray-800 shadow-sm transition hover:border-blue-500 hover:text-blue-600 hover:shadow-md focus:outline-none focus:ring-2 focus:ring-blue-400/40">
            Login
          </a>
        @endguest
      </div>
    </div>
  </div>
</header>

    <!-- Navigation -->
 @auth <nav class="bg-white shadow-sm border-b border-gray-200"> <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8"> <div class="flex space-x-8 h-14"> <a href="{{ route('dashboard') }}" class="inline-flex items-center px-1 pt-1 border-b-2 {{ request()->routeIs('dashboard') ? 'border-amber-600 text-amber-700' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300' }} text-sm font-medium transition"> Dashboard </a> <a href="{{ route('customers.index') }}" class="inline-flex items-center px-1 pt-1 border-b-2 {{ request()->routeIs('customers.*') ? 'border-amber-600 text-amber-700' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300' }} text-sm font-medium transition"> Customers </a> <a href="{{ route('gold-loans.index') }}" class="inline-flex items-center px-1 pt-1 border-b-2 {{ request()->routeIs('gold-loans.*') ? 'border-amber-600 text-amber-700' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300' }} text-sm font-medium transition"> Gold Loans </a> </div> </div> </nav> @endauth


    <!-- Main Content -->
    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
      @if(session('success'))
        <div class="mb-6 bg-green-50 border border-green-200 text-green-800 px-4 py-3 rounded-lg">
          {{ session('success') }}
        </div>
      @endif

      @if(session('error'))
        <div class="mb-6 bg-red-50 border border-red-200 text-red-800 px-4 py-3 rounded-lg">
          {{ session('error') }}
        </div>
      @endif

      {{ $slot }}
    </main>

    <!-- Footer -->
    <!-- MINIMAL MODERN FOOTER -->
    <footer class="relative mt-16 border-t border-transparent bg-[#0C2B4E] text-gray-200 backdrop-blur-sm">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
    <div class="text-center text-sm tracking-wide">
      <p>
        &copy; {{ date('Y') }}
        <span class="text-white font-semibold hover:text-[#F8D57E] transition-colors duration-300">
          Shree Bhairavnath Gold Loan
        </span>.
        <span class="text-gray-500">All rights reserved.</span>
      </p>
    </div>
  </div>
</footer>

  </div>
</body>
</html>
