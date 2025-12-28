<x-layout :title="'Login'">
  <div class="min-h-screen flex items-center justify-center bg-gradient-to-br from-white to-gray-50 px-4 py-12">

    <!-- Modern Card -->
    <div class="w-full max-w-md rounded-2xl border border-gray-200 bg-white/80 backdrop-blur-sm shadow-xl p-8 transition hover:shadow-2xl">
      <div class="text-center ">
        <div class="inline-flex h-14 w-14 items-center justify-center rounded-2xl ">
        <div class="flex h-12 w-12 items-center justify-center rounded-2xl">
          <!-- Logo image (place your image at public/images/logo.png). If missing, fall back to emoji -->
          @if (file_exists(public_path('images/logo.png')))
            <img src="{{ asset('images/logo.png') }}" alt="Logo" class="h-25 w-25 object-contain drop-shadow-sm" />
          @else

          @endif
        </div>
        </div>
        <h1 class="mt-4 text-2xl font-bold text-gray-900 tracking-tight">Sign in</h1>
        <p class="text-sm text-gray-500 mt-1">Welcome back! Please login to your account.</p>
      </div>

      @if ($errors->any())
        <div class="mb-4 text-sm text-red-600 bg-red-50 border border-red-200 rounded-md px-3 py-2">
          {{ $errors->first() }}
        </div>
      @endif

      <form method="POST" action="{{ url('/login') }}" class="space-y-5">
        @csrf

        <!-- Email -->
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-1">Email</label>
          <input name="email" type="email" value="{{ old('email') }}" required
            class="w-full rounded-lg border border-gray-300 bg-gray-50 px-3 py-2 text-gray-900
                   placeholder:text-gray-400 focus:outline-none focus:ring-2 focus:ring-amber-500 focus:border-amber-500 transition"
            placeholder="you@example.com">
        </div>

        <!-- Password -->
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-1">Password</label>
          <input name="password" type="password" required
            class="w-full rounded-lg border border-gray-300 bg-gray-50 px-3 py-2 text-gray-900
                   placeholder:text-gray-400 focus:outline-none focus:ring-2 focus:ring-amber-500 focus:border-amber-500 transition"
            placeholder="••••••••">
        </div>

        <!-- Remember -->
        <div class="flex items-center gap-2">
          <input type="checkbox" name="remember" id="remember"
            class="h-4 w-4 rounded border-gray-300 text-amber-600 focus:ring-amber-500">
          <label for="remember" class="text-sm text-gray-700">Remember me</label>
        </div>

        <!-- Button -->
        <button
          class="w-full bg-[#1A3D64] hover:bg-[#163651] text-white font-semibold py-2.5 rounded-xl shadow-md shadow-black/20 transition-all duration-200">
          Login
        </button>
      </form>

      <!-- Register -->
      <p class="mt-6 text-center text-sm text-gray-600">
        No account?
        <a href="{{ route('register') }}" class="font-medium text-amber-600 hover:text-amber-700 underline-offset-4 hover:underline transition">
          Register
        </a>
      </p>
    </div>
  </div>
</x-layout>
