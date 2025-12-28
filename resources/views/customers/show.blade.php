<x-layout :title="'Customer Details - Shree Bhairavnath Gold Loan'">
  <div class="max-w-6xl mx-auto">
    <!-- Header -->
    <div class="bg-white rounded-xl shadow-md p-6 mb-6">
      <div class="flex items-center justify-between">
        <div class="flex items-center space-x-4">
          @php
            $photoUrl = 'https://ui-avatars.com/api/?name=' . urlencode($customer->name) . '&color=7F9CF5&background=EBF4FF';
            if ($customer->photo && Storage::disk('public')->exists($customer->photo)) {
                $photoData = base64_encode(Storage::disk('public')->get($customer->photo));
                $photoUrl = 'data:image/jpeg;base64,' . $photoData;
            }
          @endphp
          <img src="{{ $photoUrl }}" alt="{{ $customer->name }}"
               class="w-24 h-24 rounded-lg object-cover border-2 border-amber-500">
          <div>
            <h1 class="text-3xl font-bold text-amber-800">{{ $customer->name }}</h1>
            <p class="text-lg text-gray-600 mt-1">Customer ID: {{ $customer->customer_id }}</p>
          </div>
        </div>
        <div class="space-x-3">
          <a href="{{ route('customers.edit', $customer) }}" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition">
            Edit Customer
          </a>
          <a href="{{ route('gold-loans.create', ['customer_id' => $customer->id]) }}" class="px-4 py-2 bg-gradient-to-r from-amber-600 to-orange-600 text-white rounded-lg hover:from-amber-700 hover:to-orange-700 transition">
            + New Loan
          </a>
        </div>
      </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
      <!-- Main Content -->
      <div class="lg:col-span-2 space-y-6">
        <!-- Personal Details -->
        <div class="bg-white rounded-xl shadow-md p-6">
          <h2 class="text-xl font-semibold text-gray-800 mb-4">Personal Details</h2>
          <div class="grid grid-cols-2 gap-4 text-sm">
            <div>
              <p class="text-gray-600">Name</p>
              <p class="font-semibold">{{ $customer->name }}</p>
            </div>
            <div>
              <p class="text-gray-600">Mobile Number</p>
              <p class="font-semibold">{{ $customer->mobile_number }}</p>
            </div>
            <div>
              <p class="text-gray-600">Occupation</p>
              <p class="font-semibold">{{ $customer->occupation ?? 'N/A' }}</p>
            </div>
            <div>
              <p class="text-gray-600">Income</p>
              <p class="font-semibold">{{ $customer->income ? '₹' . number_format($customer->income, 2) : 'N/A' }}</p>
            </div>
            <div>
              <p class="text-gray-600">Marital Status</p>
              <p class="font-semibold">{{ $customer->marital_status ? ucfirst($customer->marital_status) : 'N/A' }}</p>
            </div>
          </div>
        </div>

        <!-- Address Details -->
        <div class="bg-white rounded-xl shadow-md p-6">
          <h2 class="text-xl font-semibold text-gray-800 mb-4">Address Details</h2>
          <div class="space-y-3 text-sm">
            <div>
              <p class="text-gray-600">Current Address</p>
              <p class="font-semibold">{{ $customer->address }}</p>
            </div>
            <div>
              <p class="text-gray-600">Permanent Address</p>
              <p class="font-semibold">{{ $customer->permanent_address }}</p>
            </div>
          </div>
        </div>

        <!-- KYC Details -->
        <div class="bg-white rounded-xl shadow-md p-6">
          <h2 class="text-xl font-semibold text-gray-800 mb-4">KYC Details</h2>
          <div class="space-y-4 text-sm">
            @if($customer->pan_card)
            <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
              <div>
                <p class="text-gray-600">PAN Card</p>
                <p class="font-semibold">{{ $customer->pan_card }}</p>
              </div>
              @if($customer->pan_card_file)
                <a href="{{ Storage::url($customer->pan_card_file) }}" target="_blank" class="text-blue-600 hover:text-blue-800">View File</a>
              @endif
            </div>
            @endif

            @if($customer->adhaar_card)
            <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
              <div>
                <p class="text-gray-600">Aadhaar Card</p>
                <p class="font-semibold">{{ $customer->adhaar_card }}</p>
              </div>
              @if($customer->adhaar_card_file)
                <a href="{{ Storage::url($customer->adhaar_card_file) }}" target="_blank" class="text-blue-600 hover:text-blue-800">View File</a>
              @endif
            </div>
            @endif

            @if($customer->driving_license)
            <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
              <div>
                <p class="text-gray-600">Driving License</p>
                <p class="font-semibold">{{ $customer->driving_license }}</p>
              </div>
              @if($customer->driving_license_file)
                <a href="{{ Storage::url($customer->driving_license_file) }}" target="_blank" class="text-blue-600 hover:text-blue-800">View File</a>
              @endif
            </div>
            @endif

            @if(!$customer->pan_card && !$customer->adhaar_card && !$customer->driving_license)
              <p class="text-gray-500 text-center py-4">No KYC documents uploaded</p>
            @endif
          </div>
        </div>

        <!-- Nominee Details -->
        @if($customer->nominees->count() > 0)
        <div class="bg-white rounded-xl shadow-md p-6">
          <h2 class="text-xl font-semibold text-gray-800 mb-4">Nominee Details</h2>
          @foreach($customer->nominees as $nominee)
            <div class="border border-gray-200 rounded-lg p-4">
              <div class="grid grid-cols-2 gap-4 text-sm">
                <div>
                  <p class="text-gray-600">Name</p>
                  <p class="font-semibold">{{ $nominee->name }}</p>
                </div>
                <div>
                  <p class="text-gray-600">Mobile Number</p>
                  <p class="font-semibold">{{ $nominee->mobile_number }}</p>
                </div>
                <div>
                  <p class="text-gray-600">Relationship</p>
                  <p class="font-semibold">{{ $nominee->relationship }}</p>
                </div>
                <div class="col-span-2">
                  <p class="text-gray-600">Address</p>
                  <p class="font-semibold">{{ $nominee->address }}</p>
                </div>
              </div>
            </div>
          @endforeach
        </div>
        @endif
      </div>

      <!-- Sidebar -->
      <div class="space-y-6">
        <!-- Quick Stats -->
        <div class="bg-gradient-to-br from-amber-500 to-orange-500 text-white rounded-xl shadow-lg p-6">
          <h3 class="text-lg font-semibold mb-4">Loan Statistics</h3>
          <div class="space-y-3">
            <div>
              <p class="text-amber-100 text-sm">Total Loans</p>
              <p class="text-3xl font-bold">{{ $customer->goldLoans->count() }}</p>
            </div>
            <div class="pt-3 border-t border-amber-400">
              <p class="text-amber-100 text-sm">Active Loans</p>
              <p class="text-2xl font-bold">{{ $customer->goldLoans->where('status', 'active')->count() }}</p>
            </div>
          </div>
        </div>

        <!-- Recent Loans -->
        <div class="bg-white rounded-xl shadow-md p-6">
          <h3 class="text-lg font-semibold text-gray-800 mb-4">Recent Loans</h3>
          @if($customer->goldLoans->count() > 0)
            <div class="space-y-3">
              @foreach($customer->goldLoans->take(5) as $loan)
                <a href="{{ route('gold-loans.show', $loan) }}" class="block p-3 bg-gray-50 rounded-lg hover:bg-gray-100 transition">
                  <p class="font-semibold text-amber-700 text-sm">{{ $loan->loan_account_number }}</p>
                  <div class="flex items-center justify-between mt-1">
                    <p class="text-xs text-gray-600">₹{{ number_format($loan->total_loan_amount, 2) }}</p>
                    <span class="px-2 py-1 text-xs rounded-full bg-{{ $loan->status === 'active' ? 'green' : 'gray' }}-100 text-{{ $loan->status === 'active' ? 'green' : 'gray' }}-800">
                      {{ ucfirst($loan->status) }}
                    </span>
                  </div>
                </a>
              @endforeach
            </div>
          @else
            <p class="text-gray-500 text-sm text-center py-4">No loans yet</p>
          @endif
        </div>

        <!-- Actions -->
        <div class="bg-white rounded-xl shadow-md p-6">
          <h3 class="text-lg font-semibold text-gray-800 mb-4">Actions</h3>
          <div class="space-y-2">
            <a href="{{ route('customers.index') }}" class="block w-full px-4 py-2 border border-gray-300 text-gray-700 text-center rounded-lg hover:bg-gray-50 transition">
              Back to Customers
            </a>
          </div>
        </div>
      </div>
    </div>
  </div>
</x-layout>

