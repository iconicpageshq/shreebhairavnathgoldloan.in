<x-layout :title="'Final Disbursement - Shree Bhairavnath Gold Loan'">
  <div class="w-full max-w-full sm:max-w-5xl mx-auto px-4 sm:px-6">
    <!-- Success Message -->
    <div class="bg-green-50 border border-green-200 rounded-xl p-4 sm:p-6 mb-4 sm:mb-6">
      <div class="flex flex-col sm:flex-row sm:items-center gap-3">
  <div class="text-3xl sm:text-4xl sm:mr-4"></div>
        <div>
          <h2 class="text-xl sm:text-2xl font-bold text-green-800">Loan Disbursed Successfully!</h2>
          <p class="text-green-700 mt-1">Loan Account Number: <span class="font-semibold">{{ $goldLoan->loan_account_number }}</span></p>
        </div>
      </div>
    </div>

    <!-- Final Disbursement Details -->
    <div class="bg-white rounded-xl shadow-lg p-4 sm:p-8 mb-6">
      <h1 class="text-2xl sm:text-3xl font-bold text-amber-800 mb-4 sm:mb-6">Final Gold Loan Disbursement</h1>

      <!-- Customer & Loan Details -->
      <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 sm:gap-6 mb-6 sm:mb-8 pb-6 sm:pb-8 border-b">
        <div>
          <h3 class="font-semibold text-gray-700 mb-2 sm:mb-3">Customer Details</h3>
          @php
            $photoUrl = null;
            $placeholder = 'data:image/svg+xml;utf8,' . urlencode('<svg xmlns="http://www.w3.org/2000/svg" width="160" height="192" viewBox="0 0 160 192"><rect width="100%" height="100%" fill="#f3f4f6"/><text x="50%" y="50%" dominant-baseline="middle" text-anchor="middle" fill="#9CA3AF" font-size="14">No Photo</text></svg>');
            try {
              if (!empty($goldLoan->customer->photo)) {
                // First try to embed the file as data URI (avoids /storage HTTP permission issues)
                $filePath = storage_path('app/public/' . ltrim($goldLoan->customer->photo, '/'));
                if (file_exists($filePath) && is_readable($filePath)) {
                  $type = pathinfo($filePath, PATHINFO_EXTENSION) ?: 'jpeg';
                  $data = base64_encode(file_get_contents($filePath));
                  $photoUrl = "data:image/{$type};base64,{$data}";
                } else {
                  // Fallback to public URL (if storage symlink is available)
                  if (\Illuminate\Support\Facades\Storage::disk('public')->exists($goldLoan->customer->photo)) {
                    $photoUrl = asset('storage/' . ltrim($goldLoan->customer->photo, '/'));
                  } elseif (\Illuminate\Support\Facades\Storage::exists($goldLoan->customer->photo)) {
                    $photoUrl = \Illuminate\Support\Facades\Storage::url($goldLoan->customer->photo);
                  }
                }
              }
            } catch (\Throwable $e) {
              // ignore and fallback to placeholder
            }
          @endphp
          <div class="mb-2 sm:mb-3">
            <img src="{{ $photoUrl ?? $placeholder }}" alt="{{ $goldLoan->customer->name }}"
                 onerror="this.onerror=null;this.src='{{ $placeholder }}'"
                 class="w-28 h-32 sm:w-32 sm:h-36 object-cover rounded-lg border-2 border-amber-500">
          </div>
          <div class="space-y-2 text-sm">
            <p><span class="text-gray-600">Name:</span> <span class="font-medium">{{ $goldLoan->customer->name }}</span></p>
            <p><span class="text-gray-600">Customer ID:</span> <span class="font-medium">{{ $goldLoan->customer->customer_id }}</span></p>
            <p><span class="text-gray-600">Mobile:</span> <span class="font-medium">{{ $goldLoan->customer->mobile_number }}</span></p>
            <p><span class="text-gray-600">Address:</span> <span class="font-medium">{{ $goldLoan->customer->address }}</span></p>
          </div>
        </div>
        <div class="sm:col-span-2">
          <h3 class="font-semibold text-gray-700 mb-2 sm:mb-3">Loan Details</h3>
          <div class="space-y-2 text-sm">
            <p><span class="text-gray-600">Loan Account:</span> <span class="font-semibold text-amber-700">{{ $goldLoan->loan_account_number }}</span></p>
            <p><span class="text-gray-600">Total Ornaments:</span> <span class="font-medium">{{ $goldLoan->total_ornaments }}</span></p>
            <p><span class="text-gray-600">Loan Amount:</span> <span class="font-semibold text-green-600">₹{{ number_format($goldLoan->total_loan_amount, 2) }}</span></p>
            <p><span class="text-gray-600">Processing Fee:</span> <span class="font-medium">₹{{ number_format($goldLoan->processing_fee, 2) }}</span></p>
            <p><span class="text-gray-600">Tenure:</span> <span class="font-medium">{{ $goldLoan->tenure_months }} Months</span></p>
            <p><span class="text-gray-600">Disbursed On:</span> <span class="font-medium">{{ $goldLoan->disbursed_at->format('d M Y, h:i A') }}</span></p>
          </div>
        </div>
      </div>

      <!-- 1. Terms and Conditions -->
      <div class="mb-8 pb-8 border-b">
        <h2 class="text-xl font-semibold text-gray-800 mb-4">1. Terms and Conditions</h2>
        <div class="bg-gray-50 rounded-lg p-6 text-sm space-y-2">
          <p>✓ The borrower agrees to repay the loan amount along with interest as per the repayment schedule.</p>
          <p>✓ The pledged gold ornaments will be stored securely in the lender's locker.</p>
          <p>✓ In case of default, the lender has the right to auction the pledged ornaments.</p>
          <p>✓ The borrower can repay the loan before the due date without any prepayment charges.</p>
          <p>✓ Interest will be calculated on a reducing balance basis.</p>
          <p>✓ The borrower must maintain the loan account in good standing.</p>
        </div>
      </div>

      <!-- 2. Repayment Schedule -->
      <div class="mb-8 pb-8 border-b">
        <h2 class="text-xl font-semibold text-gray-800 mb-4">2. Repayment Schedule</h2>
        <div class="overflow-x-auto">
          <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
              <tr>
                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Installment</th>
                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Due Date</th>
                <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase">Principal</th>
                <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase">Interest</th>
                <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase">Total Amount</th>
                <th class="px-4 py-3 text-center text-xs font-medium text-gray-500 uppercase">Status</th>
              </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
              @foreach($goldLoan->repaymentSchedules as $schedule)
                <tr>
                  <td class="px-4 py-3 text-sm font-medium text-gray-900">{{ $schedule->installment_number }}</td>
                  <td class="px-4 py-3 text-sm text-gray-600">{{ $schedule->due_date->format('d M Y') }}</td>
                  <td class="px-4 py-3 text-sm text-right text-gray-900">₹{{ number_format($schedule->principal_amount, 2) }}</td>
                  <td class="px-4 py-3 text-sm text-right text-gray-900">₹{{ number_format($schedule->interest_amount, 2) }}</td>
                  <td class="px-4 py-3 text-sm text-right font-semibold text-gray-900">₹{{ number_format($schedule->total_amount, 2) }}</td>
                  <td class="px-4 py-3 text-center">
                    <span class="px-2 py-1 text-xs rounded-full bg-yellow-100 text-yellow-800">{{ ucfirst($schedule->status) }}</span>
                  </td>
                </tr>
              @endforeach
            </tbody>
          </table>
        </div>
      </div>

      <!-- 3. Frequency of Repayment -->
      <div class="mb-6 sm:mb-8 pb-6 sm:pb-8 border-b">
        <h2 class="text-lg sm:text-xl font-semibold text-gray-800 mb-3 sm:mb-4">3. Frequency of Repayment</h2>
        <div class="bg-blue-50 border border-blue-200 rounded-lg p-3 sm:p-4">
          <p class="text-base sm:text-lg font-semibold text-blue-900">{{ ucfirst(str_replace('_', ' ', $goldLoan->repayment_frequency)) }}</p>
          <p class="text-sm text-blue-700 mt-1">Total Installments: {{ $goldLoan->repaymentSchedules->count() }}</p>
        </div>
      </div>

      <!-- 4. Borrower's Declaration -->
      <div class="mb-6 sm:mb-8">
        <h2 class="text-lg sm:text-xl font-semibold text-gray-800 mb-3 sm:mb-4">4. Borrower's Declaration</h2>
        <div class="bg-gray-50 rounded-lg p-4 sm:p-6 text-sm">
          <p class="mb-4">I, <strong>{{ $goldLoan->customer->name }}</strong>, hereby declare that:</p>
          <ul class="space-y-2 list-disc list-inside">
            <li>The gold ornaments pledged are my own property and are free from any encumbrance.</li>
            <li>I have read and understood all the terms and conditions of this gold loan.</li>
            <li>I agree to repay the loan amount as per the repayment schedule mentioned above.</li>
            <li>I authorize Shree Bhairavnath Gold Loan to store my ornaments securely.</li>
            <li>All information provided by me is true and correct to the best of my knowledge.</li>
          </ul>

          <div class="mt-6 sm:mt-8 pt-4 sm:pt-6 border-t border-gray-300">
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6 sm:gap-8">
              <div>
                <p class="text-xs text-gray-600 mb-6 sm:mb-8">Borrower's Signature</p>
                <div class="border-b border-gray-400 w-48"></div>
                <p class="text-sm font-medium mt-2">{{ $goldLoan->customer->name }}</p>
                <p class="text-xs text-gray-600">Date: {{ $goldLoan->disbursed_at->format('d M Y') }}</p>
              </div>
              <div class="sm:text-right">
                <p class="text-xs text-gray-600 mb-6 sm:mb-8">Authorized Signatory</p>
                <div class="border-b border-gray-400 w-48 sm:ml-auto"></div>
                <p class="text-sm font-medium mt-2">Shree Bhairavnath Gold Loan</p>
                <p class="text-xs text-gray-600">Date: {{ $goldLoan->disbursed_at->format('d M Y') }}</p>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Action Buttons -->
      <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 pt-4 sm:pt-6 border-t">
        <a href="{{ route('dashboard') }}" class="w-full sm:w-auto px-4 py-2 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50 transition text-center">
          Back to Dashboard
        </a>
        <div class="flex flex-col sm:flex-row gap-3 sm:space-x-4">
          <a href="{{ route('gold-loans.show', $goldLoan) }}" class="w-full sm:w-auto px-4 py-2 bg-[#1A3D64] text-white rounded-lg hover:bg-blue-700 transition text-center">
            View Loan Details
          </a>
          <a href="{{ route('gold-loans.receipt', $goldLoan) }}" class="w-full sm:w-auto px-4 py-2 bg-[#1A3D64] from-amber-600 to-orange-600 text-white rounded-lg hover:from-amber-700 hover:to-orange-700 font-medium transition shadow-lg text-center">
            📄 Download PDF Receipt
          </a>
        </div>
      </div>
    </div>
  </div>
</x-layout>

