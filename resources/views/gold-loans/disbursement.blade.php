<x-layout :title="'Disbursement - Shree Bhairavnath Gold Loan'">
  <div class="w-full max-w-full sm:max-w-5xl mx-auto px-4 sm:px-6">
    <!-- Loan Summary Header -->
    <div class="bg-white rounded-xl shadow-md p-4 sm:p-6 mb-4 sm:mb-6">
      <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 sm:gap-6">
        <div>
          <p class="text-sm text-gray-600">Customer</p>
          <p class="text-lg font-semibold text-gray-900">{{ $goldLoan->customer->name }}</p>
          <p class="text-sm text-gray-600">{{ $goldLoan->customer->customer_id }}</p>
        </div>
        <div>
          <p class="text-sm text-gray-600">Loan Account</p>
          <p class="text-lg font-semibold text-amber-700">{{ $goldLoan->loan_account_number }}</p>
        </div>
        <div class="text-left sm:text-right">
          <p class="text-sm text-gray-600">Total Ornaments</p>
          <p class="text-2xl font-bold text-gray-900">{{ $goldLoan->total_ornaments }}</p>
        </div>
      </div>
    </div>

    <!-- Disbursement Form -->
    <div class="bg-white rounded-xl shadow-lg p-4 sm:p-8">
      <h1 class="text-2xl sm:text-3xl font-bold text-amber-800 mb-4 sm:mb-6">Loan Disbursement</h1>

      <form method="POST" action="{{ route('gold-loans.disbursement.process', $goldLoan) }}" class="space-y-6 sm:space-y-8">
        @csrf

        <!-- 1. Loan Amount Summary -->
        <div class="bg-[#1D546C] from-amber-500 to-orange-500 text-white rounded-lg p-4 sm:p-6">
          <h2 class="text-lg sm:text-xl font-semibold mb-3">1. Total Loan Amount</h2>
          <div class="text-3xl sm:text-4xl font-bold">₹{{ number_format($goldLoan->total_loan_amount, 2) }}</div>
          <p class="text-sm text-amber-100 mt-2">Based on {{ $goldLoan->total_ornaments }} ornament(s)</p>
        </div>

        <!-- 2. Two Step Verification (Optional) -->
        <div class="border-b pb-4 sm:pb-6">
          <h2 class="text-lg sm:text-xl font-semibold text-gray-800 mb-3">2. Two Step Verification (Optional)</h2>
          <div class="flex items-start sm:items-center flex-col sm:flex-row gap-2 sm:gap-3">
            <input type="checkbox" name="is_verified" id="is_verified" value="1"
                   class="w-5 h-5 text-amber-600 border-gray-300 rounded focus:ring-amber-500">
            <label for="is_verified" class="ml-0 sm:ml-3 text-gray-700">
              I have verified all ornament details and customer information
            </label>
          </div>
        </div>

        <!-- 3. Processing Fee -->
        <div class="border-b pb-4 sm:pb-6">
          <h2 class="text-lg sm:text-xl font-semibold text-gray-800 mb-3">3. Processing Fee</h2>
          <div class="w-full sm:max-w-xs">
            <label class="block text-sm font-medium text-gray-700 mb-2">Processing Fee (₹) <span class="text-red-500">*</span></label>
            <input type="number" name="processing_fee" value="150" required step="0.01" min="0"
                   class="w-full text-sm px-3 py-2 sm:px-4 sm:py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-amber-500 focus:border-transparent">
            <p class="text-xs text-gray-500 mt-1">Default: ₹150</p>
          </div>
        </div>

        <!-- 4. Tenure -->
        <div class="border-b pb-4 sm:pb-6">
          <h2 class="text-lg sm:text-xl font-semibold text-gray-800 mb-3">4. Tenure (In Months)</h2>
          <div class="w-full sm:max-w-xs">
            <label class="block text-sm font-medium text-gray-700 mb-2">Loan Tenure <span class="text-red-500">*</span></label>
            <select name="tenure_months" required
                    class="w-full text-sm px-3 py-2 sm:px-4 sm:py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-amber-500 focus:border-transparent">
              <option value="3">3 Months</option>
              <option value="6">6 Months</option>
              <option value="12" selected>12 Months (1 Year)</option>
              <option value="18">18 Months</option>
              <option value="24">24 Months (2 Years)</option>
              <option value="36">36 Months (3 Years)</option>
            </select>
          </div>
        </div>

        <!-- 5. Tax -->
        <div class="border-b pb-4 sm:pb-6">
          <h2 class="text-lg sm:text-xl font-semibold text-gray-800 mb-3">5. Tax (If Applicable)</h2>
          <div class="w-full sm:max-w-xs">
            <label class="block text-sm font-medium text-gray-700 mb-2">Tax Amount (₹)</label>
            <input type="number" name="tax_amount" value="0" step="0.01" min="0"
                   class="w-full text-sm px-3 py-2 sm:px-4 sm:py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-amber-500 focus:border-transparent">
          </div>
        </div>

        <!-- 6. Payment Method -->
        <div class="border-b pb-4 sm:pb-6">
          <h2 class="text-lg sm:text-xl font-semibold text-gray-800 mb-3">6. Payment Method / Type</h2>
          <div class="space-y-3">
            <div class="flex flex-col sm:flex-row sm:items-center sm:space-x-6 space-y-2 sm:space-y-0">
              <label class="flex items-center">
                <input type="radio" name="payment_method" value="cash" checked onchange="toggleAccountNumber()"
                       class="w-4 h-4 text-amber-600 border-gray-300 focus:ring-amber-500">
                <span class="ml-2 text-gray-700">Cash</span>
              </label>
              <label class="flex items-center">
                <input type="radio" name="payment_method" value="online" onchange="toggleAccountNumber()"
                       class="w-4 h-4 text-amber-600 border-gray-300 focus:ring-amber-500">
                <span class="ml-2 text-gray-700">Online</span>
              </label>
            </div>

            <div id="account_number_field" class="hidden w-full sm:max-w-md">
              <label class="block text-sm font-medium text-gray-700 mb-2">a) Account Number</label>
              <input type="text" name="account_number" id="account_number"
                     class="w-full text-sm px-3 py-2 sm:px-4 sm:py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-amber-500 focus:border-transparent">
            </div>
          </div>
        </div>

        <!-- 7. Locker Details (For Branch Only) -->
        <div class="border-b pb-4 sm:pb-6">
          <h2 class="text-lg sm:text-xl font-semibold text-gray-800 mb-3">7. Locker Details (For Branch Use Only)</h2>
          <div class="w-full sm:max-w-md">
            <label class="block text-sm font-medium text-gray-700 mb-2">Locker Number</label>
            <input type="text" name="locker_number" placeholder="e.g., L-101"
                   class="w-full text-sm px-3 py-2 sm:px-4 sm:py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-amber-500 focus:border-transparent">
            <p class="text-xs text-gray-500 mt-1">This information is for internal use only and will not be shown to customers</p>
          </div>
        </div>

        <!-- Repayment Frequency -->
        <div class="border-b pb-4 sm:pb-6">
          <h2 class="text-lg sm:text-xl font-semibold text-gray-800 mb-3">Repayment Frequency</h2>
          <div class="w-full sm:max-w-xs">
            <label class="block text-sm font-medium text-gray-700 mb-2">Frequency <span class="text-red-500">*</span></label>
            <select name="repayment_frequency" required
                    class="w-full text-sm px-3 py-2 sm:px-4 sm:py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-amber-500 focus:border-transparent">
              <option value="monthly" selected>Monthly</option>
              <option value="quarterly">Quarterly</option>
              <option value="half_yearly">Half Yearly</option>
              <option value="yearly">Yearly</option>
            </select>
          </div>
        </div>

        <!-- Submit Buttons -->
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 pt-4 sm:pt-6">
          <a href="{{ route('gold-loans.ornaments', $goldLoan) }}" class="w-full sm:w-auto px-4 py-2 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50 transition text-center">
            ← Back to Ornaments
          </a>
          <button type="submit" class="w-full sm:w-auto px-4 py-2 bg-[#1A3D64] from-green-600 to-green-700 text-white rounded-lg hover:from-green-700 hover:to-green-800 font-medium transition shadow-lg text-center">
            Proceed to Final Disbursement →
          </button>
        </div>
      </form>
    </div>
  </div>

  <script>
    function toggleAccountNumber() {
      const paymentMethod = document.querySelector('input[name="payment_method"]:checked').value;
      const accountField = document.getElementById('account_number_field');
      const accountInput = document.getElementById('account_number');

      if (paymentMethod === 'online') {
        accountField.classList.remove('hidden');
        accountInput.required = true;
      } else {
        accountField.classList.add('hidden');
        accountInput.required = false;
      }
    }
  </script>
</x-layout>

