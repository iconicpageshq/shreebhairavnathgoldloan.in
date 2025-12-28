<x-layout :title="'Customers - Shree Bhairavnath Gold Loan'">
  <div class="space-y-4 sm:space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 sm:gap-6">
      <div>
        <h1 class="text-2xl sm:text-3xl font-bold text-[#1D546C]">Customers</h1>
        <p class="text-gray-600 mt-1">Manage customer information</p>
      </div>
      <a href="{{ route('customers.create') }}" class="px-4 sm:px-6 py-2 sm:py-3 bg-[#1D546C] text-white rounded-lg hover:bg-[#1A4D61] font-medium transition shadow-lg text-center">
        + New Customer
      </a>
    </div>

    <!-- Mobile View (Cards) -->
    <div class="sm:hidden space-y-4">
      @forelse($customers as $customer)
        <div class="bg-white rounded-xl shadow-md p-4 space-y-3">
          <div class="flex justify-between items-start">
            <div>
              <div class="font-medium text-[#1D546C]">{{ $customer->customer_id }}</div>
              <div class="text-lg font-semibold text-gray-900">{{ $customer->name }}</div>
            </div>
            <div class="flex gap-2">
              <a href="{{ route('customers.show', $customer) }}"
                 class="px-3 py-1 text-sm bg-blue-50 text-blue-600 rounded-lg hover:bg-blue-100">View</a>
              <a href="{{ route('gold-loans.create', ['customer_id' => $customer->id]) }}"
                 class="px-3 py-1 text-sm bg-green-50 text-green-600 rounded-lg hover:bg-green-100">New Loan</a>
            </div>
          </div>
          <div class="space-y-1 text-sm">
            <div class="flex justify-between">
              <span class="text-gray-500">Mobile:</span>
              <span class="text-gray-900">{{ $customer->mobile_number }}</span>
            </div>
            <div class="flex justify-between">
              <span class="text-gray-500">Occupation:</span>
              <span class="text-gray-900">{{ $customer->occupation ?? 'N/A' }}</span>
            </div>
            <div class="flex justify-between">
              <span class="text-gray-500">Created:</span>
              <span class="text-gray-900">{{ $customer->created_at->format('d M Y') }}</span>
            </div>
          </div>
        </div>
      @empty
        <div class="bg-white rounded-xl shadow-md p-8 text-center text-gray-500">
          <div class="text-4xl mb-2">
            <svg class="w-16 h-16 mx-auto text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
            </svg>
          </div>
          <p>No customers found. Create your first customer to get started.</p>
        </div>
      @endforelse
    </div>

    <!-- Desktop View (Table) -->
    <div class="hidden sm:block bg-white rounded-xl shadow-md overflow-x-auto">
      <table class="min-w-full divide-y divide-gray-200">
        <thead class="bg-gray-50">
          <tr>
            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Customer ID</th>
            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Name</th>
            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Mobile</th>
            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Occupation</th>
            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Created</th>
            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
          </tr>
        </thead>
        <tbody class="bg-white divide-y divide-gray-200">
          @forelse($customers as $customer)
            <tr class="hover:bg-gray-50">
              <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-[#1D546C]">{{ $customer->customer_id }}</td>
              <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $customer->name }}</td>
              <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">{{ $customer->mobile_number }}</td>
              <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">{{ $customer->occupation ?? 'N/A' }}</td>
              <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">{{ $customer->created_at->format('d M Y') }}</td>
              <td class="px-6 py-4 whitespace-nowrap text-sm space-x-2">
                <a href="{{ route('customers.show', $customer) }}"
                   class="inline-flex px-3 py-1 bg-blue-50 text-blue-600 rounded-lg hover:bg-blue-100">View</a>
                <a href="{{ route('gold-loans.create', ['customer_id' => $customer->id]) }}"
                   class="inline-flex px-3 py-1 bg-green-50 text-[#1D546C] rounded-lg hover:bg-green-100">New Loan</a>
              </td>
            </tr>
          @empty
            <tr>
              <td colspan="6" class="px-6 py-12 text-center text-gray-500">
                <div class="text-4xl mb-2">
                  <svg class="w-16 h-16 mx-auto text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
                  </svg>
                </div>
                <p>No customers found. Create your first customer to get started.</p>
              </td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>

    @if($customers->hasPages())
      <div class="mt-4">
        {{ $customers->links() }}
      </div>
    @endif
  </div>
</x-layout>

