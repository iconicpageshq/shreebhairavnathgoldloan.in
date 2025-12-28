<x-layout :title="'Register'">
  <div class="min-h-screen flex items-center justify-center bg-gradient-to-br from-white to-gray-50 px-4 py-12">

    <!-- Modern Card -->
    <div class="w-full max-w-md rounded-2xl border border-gray-200 bg-white/80 backdrop-blur-sm shadow-xl p-8 transition hover:shadow-2xl">
      <div class="text-center mb-6">
        <div class="inline-flex h-14 w-14 items-center justify-center rounded-2xl ">
           <div class="flex h-12 w-12 items-center justify-center rounded-2xl">
          <!-- Logo image (place your image at public/images/logo.png). If missing, fall back to emoji -->
          @if (file_exists(public_path('images/logo.png')))
            <img src="{{ asset('images/logo.png') }}" alt="Logo" class="h-25 w-25 object-contain drop-shadow-sm" />
          @else

          @endif
        </div>
        </div>
        <h1 class="mt-4 text-2xl font-bold text-gray-900 tracking-tight">Create account</h1>
        <p class="text-sm text-gray-500 mt-1">Join us and manage your account securely.</p>
      </div>

      @if ($errors->any())
        <div class="mb-4 text-sm text-red-600 bg-red-50 border border-red-200 rounded-md px-3 py-2">
          {{ $errors->first() }}
        </div>
      @endif

      <form method="POST" action="{{ url('/register') }}" class="space-y-5">
        @csrf

        <!-- Full name -->
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-1">Full name</label>
          <input name="name" type="text" value="{{ old('name') }}" required
            class="w-full rounded-lg border border-gray-300 bg-gray-50 px-3 py-2 text-gray-900
                   placeholder:text-gray-400 focus:outline-none focus:ring-2 focus:ring-amber-500 focus:border-amber-500 transition"
            placeholder="Your full name">
        </div>

        <!-- Email -->
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-1">Email</label>
          <input name="email" type="email" value="{{ old('email') }}" required
            class="w-full rounded-lg border border-gray-300 bg-gray-50 px-3 py-2 text-gray-900
                   placeholder:text-gray-400 focus:outline-none focus:ring-2 focus:ring-amber-500 focus:border-amber-500 transition"
            placeholder="you@example.com">
        </div>

        <!-- Passwords -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Password</label>
            <input name="password" type="password" required
              class="w-full rounded-lg border border-gray-300 bg-gray-50 px-3 py-2 text-gray-900
                     placeholder:text-gray-400 focus:outline-none focus:ring-2 focus:ring-amber-500 focus:border-amber-500 transition"
              placeholder="••••••••">
          </div>
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Confirm Password</label>
            <input name="password_confirmation" type="password" required
              class="w-full rounded-lg border border-gray-300 bg-gray-50 px-3 py-2 text-gray-900
                     placeholder:text-gray-400 focus:outline-none focus:ring-2 focus:ring-amber-500 focus:border-amber-500 transition"
              placeholder="••••••••">
          </div>
        </div>

        <!-- Submit -->
        <button
          class="w-full bg-[#1A3D64] hover:bg-[#163651] from-amber-600 to-amber-700 hover:from-amber-500 hover:to-amber-600
                 text-white font-semibold py-2.5 rounded-xl shadow-md shadow-amber-900/10 transition-all duration-200">
          Register
        </button>
      </form>

      <!-- Login link -->
      <p class="mt-6 text-center text-sm text-gray-600">
        Already registered?
        <a href="{{ route('login') }}" class="font-medium text-amber-600 hover:text-amber-700 underline-offset-4 hover:underline transition">
          Login
        </a>
      </p>
    </div>
  </div>
</x-layout>
