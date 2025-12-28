<x-layout :title="'New Gold Loan - Shree Bhairavnath Gold Loan'">
  <div class="w-full max-w-full sm:max-w-4xl mx-auto px-4 sm:px-6">
    <div class="bg-white rounded-xl shadow-lg p-4 sm:p-8">
      <div class="mb-6">
        <h1 class="text-2xl sm:text-3xl font-bold text-amber-800 mb-2">Create New Gold Loan</h1>
        <p class="text-sm sm:text-base text-gray-600">Select a customer to start the loan process</p>
      </div>

      <form method="POST" action="{{ route('gold-loans.store') }}" class="space-y-4 sm:space-y-6">
        @csrf

        <div>
          <label class="block text-sm font-medium text-gray-700 mb-2">Select Customer <span class="text-red-500">*</span></label>

          @if($customer)
            <!-- Pre-selected customer -->
            <div class="p-3 sm:p-4 bg-amber-50 border border-amber-200 rounded-lg">
              <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                <div>
                  <p class="font-semibold text-gray-900">{{ $customer->name }}</p>
                  <p class="text-sm text-gray-600">Customer ID: {{ $customer->customer_id }}</p>
                  <p class="text-sm text-gray-600">Mobile: {{ $customer->mobile_number }}</p>
                </div>
                <div class="sm:text-right">
                  <a href="{{ route('gold-loans.create') }}" class="text-sm text-blue-600 hover:text-blue-800">Change</a>
                </div>
              </div>
            </div>
            <input type="hidden" name="customer_id" value="{{ $customer->id }}">
          @else
            <!-- Customer selection -->
            <select name="customer_id" required
                    class="w-full text-sm px-3 py-2 sm:px-4 sm:py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-amber-500 focus:border-transparent">
              <option value="">-- Select Customer --</option>
              @foreach($customers as $cust)
                <option value="{{ $cust->id }}">{{ $cust->customer_id }} - {{ $cust->name }} ({{ $cust->mobile_number }})</option>
              @endforeach
            </select>

            <p class="mt-2 text-sm text-gray-600">
              Don't see the customer?
              <a href="{{ route('customers.create') }}" class="text-amber-600 hover:text-amber-800 font-medium">Create New Customer</a>
            </p>
          @endif
        </div>

        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 pt-4 sm:pt-6 border-t">
          <a href="{{ route('gold-loans.index') }}" class="w-full sm:w-auto px-4 py-2 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50 transition text-center">
            Cancel
          </a>
          <button type="submit" class="w-full sm:w-auto px-4 py-2 bg-[#1D546C] hover:bg-[#163651] text-white rounded-lg font-medium transition shadow-lg">
            Continue to Ornament Details
          </button>
        </div>
      </form>
    </div>
  </div>
</x-layout>

