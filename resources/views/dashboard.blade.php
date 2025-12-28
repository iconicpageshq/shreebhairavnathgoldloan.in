<x-layout :title="'Dashboard - Shree Bhairavnath Gold Loan'">
  <div class="space-y-4 sm:space-y-6">
    <div class="bg-white p-4 sm:p-8 rounded-xl shadow-md">
      <h1 class="text-3xl font-bold mb-2 text-[#1D546C]">Welcome, {{ auth()->user()->name }}</h1>
      <p class="text-gray-600">Manage your gold loan operations efficiently</p>
    </div>

    <!-- Quick Actions -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4 sm:gap-6">
      <a href="{{ route('customers.create') }}" class="bg-[#1D546C] text-white p-4 sm:p-6 rounded-xl shadow-lg hover:shadow-xl transition transform hover:-translate-y-1">
        <div class="flex items-center justify-between h-full">
          <div>
            <h3 class="text-lg font-semibold mb-2">New Customer</h3>
            <p class="text-sm text-blue-100">Register a new customer</p>
          </div>
          <svg class="w-10 h-10 sm:w-12 sm:h-12 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
            <path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd"></path>
          </svg>
        </div>
      </a>

      <a href="{{ route('gold-loans.create') }}" class="bg-[#1D546C] text-white p-4 sm:p-6 rounded-xl shadow-lg hover:shadow-xl transition transform hover:-translate-y-1">
        <div class="flex items-center justify-between h-full">
          <div>
            <h3 class="text-lg font-semibold mb-2">New Gold Loan</h3>
            <p class="text-sm text-amber-100">Create a new loan</p>
          </div>
          <svg class="w-10 h-10 sm:w-12 sm:h-12 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
            <path d="M8.433 7.418c.155-.103.346-.196.567-.267v1.698a2.305 2.305 0 01-.567-.267C8.07 8.34 8 8.114 8 8c0-.114.07-.34.433-.582zM11 12.849v-1.698c.22.071.412.164.567.267.364.243.433.468.433.582 0 .114-.07.34-.433.582a2.305 2.305 0 01-.567.267z"></path>
            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-13a1 1 0 10-2 0v.092a4.535 4.535 0 00-1.676.662C6.602 6.234 6 7.009 6 8c0 .99.602 1.765 1.324 2.246.48.32 1.054.545 1.676.662v1.941c-.391-.127-.68-.317-.843-.504a1 1 0 10-1.51 1.31c.562.649 1.413 1.076 2.353 1.253V15a1 1 0 102 0v-.092a4.535 4.535 0 001.676-.662C13.398 13.766 14 12.991 14 12c0-.99-.602-1.765-1.324-2.246A4.535 4.535 0 0011 9.092V7.151c.391.127.68.317.843.504a1 1 0 101.511-1.31c-.563-.649-1.413-1.076-2.354-1.253V5z" clip-rule="evenodd"></path>
          </svg>
        </div>
      </a>

      <a href="{{ route('gold-loans.index') }}" class="bg-[#ddcf0d] text-black p-4 sm:p-6 rounded-xl shadow-lg hover:shadow-xl transition transform hover:-translate-y-1">
        <div class="flex items-center justify-between h-full">
          <div>
            <h3 class="text-lg font-semibold mb-2">View Loans</h3>
            <p class="text-sm text-black">Manage existing loans</p>
          </div>
          <svg class="w-10 h-10 sm:w-12 sm:h-12 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
            <path d="M9 2a1 1 0 000 2h2a1 1 0 100-2H9z"></path>
            <path fill-rule="evenodd" d="M4 5a2 2 0 012-2 3 3 0 003 3h2a3 3 0 003-3 2 2 0 012 2v11a2 2 0 01-2 2H6a2 2 0 01-2-2V5zm3 4a1 1 0 000 2h.01a1 1 0 100-2H7zm3 0a1 1 0 000 2h3a1 1 0 100-2h-3zm-3 4a1 1 0 100 2h.01a1 1 0 100-2H7zm3 0a1 1 0 100 2h3a1 1 0 100-2h-3z" clip-rule="evenodd"></path>
          </svg>
        </div>
      </a>
    </div>

    <!-- Statistics -->
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-6">
      <div class="bg-white p-4 sm:p-6 rounded-xl shadow-md">
        <div class="text-sm text-gray-600 mb-1">Total Customers</div>
        <div class="text-2xl sm:text-3xl font-bold text-[#1D546C]">{{ \App\Models\Customer::count() }}</div>
      </div>
      <div class="bg-white p-4 sm:p-6 rounded-xl shadow-md">
        <div class="text-sm text-gray-600 mb-1">Active Loans</div>
        <div class="text-2xl sm:text-3xl font-bold text-[#1D546C]">{{ \App\Models\GoldLoan::where('status', 'active')->count() }}</div>
      </div>
      <div class="bg-white p-4 sm:p-6 rounded-xl shadow-md">
        <div class="text-sm text-gray-600 mb-1">Disbursed Today</div>
        <div class="text-2xl sm:text-3xl font-bold text-[#1D546C]">{{ \App\Models\GoldLoan::whereDate('disbursed_at', today())->count() }}</div>
      </div>
      <div class="bg-white p-4 sm:p-6 rounded-xl shadow-md">
        <div class="text-sm text-gray-600 mb-1">Total Ornaments</div>
        <div class="text-2xl sm:text-3xl font-bold text-[#1D546C]">{{ \App\Models\Ornament::count() }}</div>
      </div>
    </div>
  </div>
</x-layout>
