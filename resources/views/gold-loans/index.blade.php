<x-layout :title="'Gold Loans - Shree Bhairavnath Gold Loan'">
  <div class="space-y-6">
    <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
      <div>
        <h1 class="text-2xl sm:text-3xl font-bold text-amber-800">Gold Loans</h1>
        <p class="text-sm sm:text-base text-gray-600 mt-1">Manage all gold loan accounts</p>
      </div>
      <a href="{{ route('gold-loans.create') }}" class="px-4 py-2 sm:px-6 sm:py-3 bg-[#1D546C] text-white rounded-lg hover:bg-[#163651] font-medium transition shadow-lg">
        + New Gold Loan
      </a>
    </div>

    <!-- Mobile: Card list -->
    <div class="sm:hidden space-y-4">
      @forelse($loans as $loan)
        <div class="bg-white rounded-lg shadow p-4">
          <div class="flex items-start justify-between">
            <div>
              <div class="text-sm text-gray-500">Loan Account</div>
              <div class="text-lg font-semibold text-amber-700">{{ $loan->loan_account_number }}</div>
            </div>
            <div class="text-right">
              <div class="text-sm text-gray-500">Amount</div>
              <div class="text-lg font-semibold text-green-600">₹{{ number_format($loan->total_loan_amount, 2) }}</div>
            </div>
          </div>

          <div class="mt-3 grid grid-cols-1 gap-2">
            <div class="text-sm text-gray-900 font-medium">{{ $loan->customer->name }}</div>
            <div class="text-xs text-gray-500">{{ $loan->customer->customer_id }}</div>
            <div class="flex items-center gap-2 mt-2">
              @php
                $statusColors = [
                  'draft' => 'bg-gray-100 text-gray-800',
                  'disbursed' => 'bg-green-100 text-green-800',
                  'active' => 'bg-blue-100 text-blue-800',
                  'closed' => 'bg-purple-100 text-purple-800',
                  'defaulted' => 'bg-red-100 text-red-800',
                ];
              @endphp
              <span class="px-2 py-1 text-xs rounded-full {{ $statusColors[$loan->status] ?? 'bg-gray-100 text-gray-800' }}">{{ ucfirst($loan->status) }}</span>
              <span class="text-sm text-gray-500 ml-auto">{{ $loan->created_at->format('d M Y') }}</span>
            </div>

            <div class="mt-3 flex gap-2">
              <a href="{{ route('gold-loans.show', $loan) }}" class="flex-1 text-center px-3 py-2 bg-blue-50 text-blue-600 rounded-lg">View</a>
              @if($loan->status === 'draft')
                <a href="{{ route('gold-loans.ornaments', $loan) }}" class="flex-1 text-center px-3 py-2 bg-amber-50 text-amber-600 rounded-lg">Continue</a>
              @endif
              @if($loan->status === 'disbursed' || $loan->status === 'active')
                <a href="{{ route('gold-loans.receipt', $loan) }}" class="flex-1 text-center px-3 py-2 bg-green-50 text-green-600 rounded-lg">Receipt</a>
              @endif
            </div>
          </div>
        </div>
      @empty
        <div class="bg-white rounded-xl shadow-md p-6 text-center text-gray-500">
          <div class="text-4xl mb-2">💰</div>
          <p>No gold loans found. Create your first gold loan to get started.</p>
        </div>
      @endforelse
    </div>

    <!-- Desktop / Tablet: Table -->
    <div class="hidden sm:block bg-white rounded-xl shadow-md overflow-hidden">
      <table class="min-w-full divide-y divide-gray-200">
        <thead class="bg-gray-50">
          <tr>
            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Loan Account</th>
            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Customer</th>
            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Loan Amount</th>
            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Ornaments</th>
            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Date</th>
            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
          </tr>
        </thead>
        <tbody class="bg-white divide-y divide-gray-200">
          @forelse($loans as $loan)
            <tr class="hover:bg-gray-50">
              <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-amber-700">{{ $loan->loan_account_number }}</td>
              <td class="px-6 py-4 whitespace-nowrap">
                <div class="text-sm font-medium text-gray-900">{{ $loan->customer->name }}</div>
                <div class="text-xs text-gray-500">{{ $loan->customer->customer_id }}</div>
              </td>
              <td class="px-6 py-4 whitespace-nowrap text-sm font-semibold text-green-600">₹{{ number_format($loan->total_loan_amount, 2) }}</td>
              <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">{{ $loan->total_ornaments }}</td>
              <td class="px-6 py-4 whitespace-nowrap">
                @php
                  $statusColors = [
                    'draft' => 'bg-gray-100 text-gray-800',
                    'disbursed' => 'bg-green-100 text-green-800',
                    'active' => 'bg-blue-100 text-blue-800',
                    'closed' => 'bg-purple-100 text-purple-800',
                    'defaulted' => 'bg-red-100 text-red-800',
                  ];
                @endphp
                <span class="px-2 py-1 text-xs rounded-full {{ $statusColors[$loan->status] ?? 'bg-gray-100 text-gray-800' }}">{{ ucfirst($loan->status) }}</span>
              </td>
              <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">{{ $loan->created_at->format('d M Y') }}</td>
              <td class="px-6 py-4 whitespace-nowrap text-sm space-x-2">
                <a href="{{ route('gold-loans.show', $loan) }}" class="text-blue-600 hover:text-blue-800">View</a>
                @if($loan->status === 'draft')
                  <a href="{{ route('gold-loans.ornaments', $loan) }}" class="text-amber-600 hover:text-amber-800">Continue</a>
                @endif
                @if($loan->status === 'disbursed' || $loan->status === 'active')
                  <a href="{{ route('gold-loans.receipt', $loan) }}" class="text-green-600 hover:text-green-800">Receipt</a>
                @endif
              </td>
            </tr>
          @empty
            <tr>
              <td colspan="7" class="px-6 py-12 text-center text-gray-500">
                <div class="text-4xl mb-2">💰</div>
                <p>No gold loans found. Create your first gold loan to get started.</p>
              </td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>

    @if($loans->hasPages())
      <div class="mt-4">
        {{ $loans->links() }}
      </div>
    @endif
  </div>
</x-layout>

