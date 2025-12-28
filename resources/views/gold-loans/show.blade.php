@php
  $ornPlaceholder = 'data:image/svg+xml;utf8,' . urlencode('<svg xmlns="http://www.w3.org/2000/svg" width="160" height="120" viewBox="0 0 160 120"><rect width="100%" height="100%" fill="#f3f4f6"/><text x="50%" y="50%" dominant-baseline="middle" text-anchor="middle" fill="#9CA3AF" font-size="12">No Image</text></svg>');
@endphp
<x-layout :title="'Loan Details - Shree Bhairavnath Gold Loan'">
  <div class="max-w-6xl mx-auto">
    <!-- Header -->
    <div class="bg-white rounded-xl shadow-md p-6 mb-6">
      <div class="flex items-center justify-between">
        <div>
          <h1 class="text-3xl font-bold text-amber-800">Loan Account Details</h1>
          <p class="text-lg text-gray-600 mt-1">{{ $goldLoan->loan_account_number }}</p>
        </div>
        <div>
          @php
            $statusColors = [
              'draft' => 'bg-gray-100 text-gray-800',
              'disbursed' => 'bg-green-100 text-green-800',
              'active' => 'bg-blue-100 text-blue-800',
              'closed' => 'bg-purple-100 text-purple-800',
              'defaulted' => 'bg-red-100 text-red-800',
            ];
          @endphp
          <span class="px-4 py-2 text-sm rounded-full {{ $statusColors[$goldLoan->status] ?? 'bg-gray-100 text-gray-800' }}">
            {{ ucfirst($goldLoan->status) }}
          </span>
        </div>
      </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
      <!-- Main Content -->
      <div class="lg:col-span-2 space-y-6">
        <!-- Customer Details -->
        <div class="bg-white rounded-xl shadow-md p-6">
          <h2 class="text-xl font-semibold text-gray-800 mb-4">Customer Information</h2>
          <div class="grid grid-cols-2 gap-4 text-sm">
            <div>
              <p class="text-gray-600">Name</p>
              <p class="font-semibold">{{ $goldLoan->customer->name }}</p>
            </div>
            <div>
              <p class="text-gray-600">Customer ID</p>
              <p class="font-semibold">{{ $goldLoan->customer->customer_id }}</p>
            </div>
            <div>
              <p class="text-gray-600">Mobile Number</p>
              <p class="font-semibold">{{ $goldLoan->customer->mobile_number }}</p>
            </div>
            <div>
              <p class="text-gray-600">Occupation</p>
              <p class="font-semibold">{{ $goldLoan->customer->occupation ?? 'N/A' }}</p>
            </div>
            <div class="col-span-2">
              <p class="text-gray-600">Address</p>
              <p class="font-semibold">{{ $goldLoan->customer->address }}</p>
            </div>
          </div>
        </div>

        <!-- Ornament Details -->
        <div class="bg-white rounded-xl shadow-md p-6">
          <h2 class="text-xl font-semibold text-gray-800 mb-4">Ornament Details</h2>
          <div class="space-y-4">
            @foreach($goldLoan->ornaments as $ornament)
              <div class="border border-gray-200 rounded-lg p-4">
                <h3 class="font-semibold text-gray-900 mb-3">{{ $ornament->ornament_type }}</h3>
                <div class="grid grid-cols-3 gap-4 text-sm mb-3">
                  <div>
                    <p class="text-gray-600">Quantity</p>
                    <p class="font-medium">{{ $ornament->quantity }}</p>
                  </div>
                  <div>
                    <p class="text-gray-600">Gross Weight</p>
                    <p class="font-medium">{{ number_format($ornament->gross_weight, 3) }}g</p>
                  </div>
                  <div>
                    <p class="text-gray-600">Stone Weight</p>
                    <p class="font-medium">{{ number_format($ornament->stone_weight, 3) }}g</p>
                  </div>
                  <div>
                    <p class="text-gray-600">Net Weight</p>
                    <p class="font-medium">{{ number_format($ornament->net_weight, 3) }}g</p>
                  </div>
                  <div>
                    <p class="text-gray-600">Purity</p>
                    <p class="font-medium">{{ number_format($ornament->purity_percentage, 2) }}%</p>
                  </div>
                  <div>
                    <p class="text-gray-600">Loan Amount</p>
                    <p class="font-semibold text-green-600">₹{{ number_format($ornament->loan_amount, 2) }}</p>
                  </div>
                </div>

                @if($ornament->photos && count($ornament->photos) > 0)
                  <div class="border-t pt-3 mt-3">
                    <p class="text-xs text-gray-600 mb-2">Ornament Photos:</p>
                    <div class="grid grid-cols-4 gap-2">
                      @foreach($ornament->photos as $photo)
                        @php
                            $path = storage_path('app/public/' . ltrim($photo, '/'));
                            if (file_exists($path)) {
                                $type = pathinfo($path, PATHINFO_EXTENSION);
                                $data = base64_encode(file_get_contents($path));
                                $src = "data:image/{$type};base64,{$data}";
                            } else {
                                $src = $ornPlaceholder;
                            }
                        @endphp
                        <a href="{{ $src }}" target="_blank" class="block">
                          <img src="{{ $src }}" alt="Ornament Photo"
                               class="w-full h-20 object-cover rounded border border-gray-300 hover:border-amber-500 transition">
                        </a>
                      @endforeach
                    </div>
                  </div>
                @endif
              </div>
            @endforeach
          </div>
        </div>

        <!-- Repayment Schedule -->
        @if($goldLoan->repaymentSchedules->count() > 0)
        <div class="bg-white rounded-xl shadow-md p-6">
          <h2 class="text-xl font-semibold text-gray-800 mb-4">Repayment Schedule</h2>
          <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
              <thead class="bg-gray-50">
                <tr>
                  <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">#</th>
                  <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Due Date</th>
                  <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase">Principal</th>
                  <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase">Interest</th>
                  <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase">Total</th>
                  <th class="px-4 py-3 text-center text-xs font-medium text-gray-500 uppercase">Status</th>
                </tr>
              </thead>
              <tbody class="bg-white divide-y divide-gray-200">
                @foreach($goldLoan->repaymentSchedules as $schedule)
                  <tr>
                    <td class="px-4 py-3 text-sm">{{ $schedule->installment_number }}</td>
                    <td class="px-4 py-3 text-sm">{{ $schedule->due_date->format('d M Y') }}</td>
                    <td class="px-4 py-3 text-sm text-right">₹{{ number_format($schedule->principal_amount, 2) }}</td>
                    <td class="px-4 py-3 text-sm text-right">₹{{ number_format($schedule->interest_amount, 2) }}</td>
                    <td class="px-4 py-3 text-sm text-right font-semibold">₹{{ number_format($schedule->total_amount, 2) }}</td>
                    <td class="px-4 py-3 text-center">
                      @php
                        $scheduleStatusColors = [
                          'pending' => 'bg-yellow-100 text-yellow-800',
                          'paid' => 'bg-green-100 text-green-800',
                          'overdue' => 'bg-red-100 text-red-800',
                        ];
                      @endphp
                      <div class="space-y-2">
                        <span class="px-2 py-1 text-xs rounded-full {{ $scheduleStatusColors[$schedule->status] ?? 'bg-gray-100 text-gray-800' }}">
                          {{ ucfirst($schedule->status) }}
                        </span>

                        @if($schedule->status === 'pending')
                          <form action="{{ route('repayment-schedules.approve', $schedule) }}" method="POST" onsubmit="return confirm('Approve this installment as paid?');">
                            @csrf
                            <button type="submit" class="mt-1 w-full inline-flex justify-center items-center px-3 py-1 text-xs font-medium rounded text-white bg-[#1A3D64] hover:bg-[#1D546C]">
                              Approve
                            </button>
                          </form>
                        @endif
                      </div>
                    </td>
                  </tr>
                @endforeach
              </tbody>
            </table>
          </div>
        </div>
        @endif
      </div>

      <!-- Sidebar -->
      <div class="space-y-6">
        <!-- Loan Summary -->
        <div class="bg-[#1A3D64] from-amber-500 to-orange-500 text-white rounded-xl shadow-lg p-6">
          <h3 class="text-lg font-semibold mb-4">Loan Summary</h3>
          <div class="space-y-3">
            <div>
              <p class="text-amber-100 text-sm">Total Loan Amount</p>
              <p class="text-3xl font-bold">₹{{ number_format($goldLoan->total_loan_amount, 2) }}</p>
            </div>
            <div class="pt-3 border-t border-amber-400">
              <p class="text-amber-100 text-sm">Total Ornaments</p>
              <p class="text-2xl font-bold">{{ $goldLoan->total_ornaments }}</p>
            </div>
            <div class="pt-3 border-t border-amber-400">
              <p class="text-amber-100 text-sm">Processing Fee</p>
              <p class="text-xl font-semibold">₹{{ number_format($goldLoan->processing_fee, 2) }}</p>
            </div>
          </div>
        </div>

        <!-- Loan Details -->
        <div class="bg-white rounded-xl shadow-md p-6">
          <h3 class="text-lg font-semibold text-gray-800 mb-4">Loan Details</h3>
          <div class="space-y-3 text-sm">
            <div>
              <p class="text-gray-600">Tenure</p>
              <p class="font-semibold">{{ $goldLoan->tenure_months }} Months</p>
            </div>
            <div>
              <p class="text-gray-600">Payment Method</p>
              <p class="font-semibold">{{ ucfirst($goldLoan->payment_method) }}</p>
            </div>
            @if($goldLoan->account_number)
            <div>
              <p class="text-gray-600">Account Number</p>
              <p class="font-semibold">{{ $goldLoan->account_number }}</p>
            </div>
            @endif
            <div>
              <p class="text-gray-600">Repayment Frequency</p>
              <p class="font-semibold">{{ ucfirst(str_replace('_', ' ', $goldLoan->repayment_frequency)) }}</p>
            </div>
            @if($goldLoan->disbursed_at)
            <div>
              <p class="text-gray-600">Disbursed On</p>
              <p class="font-semibold">{{ $goldLoan->disbursed_at->format('d M Y, h:i A') }}</p>
            </div>
            @endif
            <div>
              <p class="text-gray-600">Created By</p>
              <p class="font-semibold">{{ $goldLoan->user->name }}</p>
            </div>
          </div>
        </div>

        <!-- Actions -->
        <div class="bg-white rounded-xl shadow-md p-6">
          <h3 class="text-lg font-semibold text-gray-800 mb-4">Actions</h3>
          <div class="space-y-2">
            @if($goldLoan->status === 'disbursed' || $goldLoan->status === 'active')
              <a href="{{ route('gold-loans.receipt', $goldLoan) }}" class="block w-full px-4 py-2 bg-[#1A3D64] text-white text-center rounded-lg hover:bg-amber-700 transition">
                 Download Receipt
              </a>
            @endif
            <a href="{{ route('gold-loans.index') }}" class="block w-full px-4 py-2 border border-gray-300 text-gray-700 text-center rounded-lg hover:bg-gray-50 transition">
              Back to Loans
              </a>
          </div>
        </div>
      </div>
    </div>
  </div>
</x-layout>

