<x-layout :title="'Ornament Details - Shree Bhairavnath Gold Loan'">
  <div class="w-full max-w-full sm:max-w-6xl mx-auto px-4 sm:px-6">
    @php
      $ornPlaceholder = 'data:image/svg+xml;utf8,' . urlencode('<svg xmlns="http://www.w3.org/2000/svg" width="160" height="120" viewBox="0 0 160 120"><rect width="100%" height="100%" fill="#f3f4f6"/><text x="50%" y="50%" dominant-baseline="middle" text-anchor="middle" fill="#9CA3AF" font-size="12">No Image</text></svg>');
    @endphp
    <!-- Customer Info Header -->
    <div class="bg-white rounded-xl shadow-md p-4 sm:p-6 mb-4 sm:mb-6">
      <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
        <div>
          <h2 class="text-lg sm:text-xl font-semibold text-gray-800">{{ $goldLoan->customer->name }}</h2>
          <p class="text-sm text-gray-600">Customer ID: {{ $goldLoan->customer->customer_id }}</p>
        </div>
        <div class="text-right">
          <p class="text-sm text-gray-600">Loan Account</p>
          <p class="text-lg font-semibold text-amber-700">{{ $goldLoan->loan_account_number }}</p>
        </div>
      </div>
    </div>

    <!-- Ornament Entry Form -->
    <div class="bg-white rounded-xl shadow-lg p-4 sm:p-8 mb-6">
      <h1 class="text-xl sm:text-2xl font-bold text-amber-800 mb-4 sm:mb-6">Add Ornament Details</h1>

      <form method="POST" action="{{ route('gold-loans.ornaments.store', $goldLoan) }}" enctype="multipart/form-data" class="space-y-4 sm:space-y-6">
        @csrf

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 sm:gap-6">
          <!-- Ornament Type -->
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">1. Ornament Type (Name) <span class="text-red-500">*</span></label>
            <input type="text" name="ornament_type" required placeholder="e.g., Gold Ring, Necklace, Bangle"
                   class="w-full text-sm px-3 py-2 sm:px-4 sm:py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-amber-500 focus:border-transparent">
          </div>

          <!-- Quantity -->
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">2. Quantity <span class="text-red-500">*</span></label>
            <input type="number" name="quantity" required min="1" value="1"
                   class="w-full text-sm px-3 py-2 sm:px-4 sm:py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-amber-500 focus:border-transparent">
          </div>
        </div>

        <!-- Weight Details -->
        <div class="border-t pt-6">
          <h3 class="text-base sm:text-lg font-semibold text-gray-800 mb-4">3. Weight Details (in grams)</h3>
          <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 sm:gap-6">
            <div>
              <label class="block text-sm font-medium text-gray-700 mb-2">a) Gross Weight <span class="text-red-500">*</span></label>
              <input type="number" name="gross_weight" id="gross_weight" required step="0.001" min="0.001"
                     class="w-full text-sm px-3 py-2 sm:px-4 sm:py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-amber-500 focus:border-transparent"
                     onchange="calculateNetWeight()">
            </div>
            <div>
              <label class="block text-sm font-medium text-gray-700 mb-2">b) Stone Weight</label>
              <input type="number" name="stone_weight" id="stone_weight" step="0.001" min="0" value="0"
                     class="w-full text-sm px-3 py-2 sm:px-4 sm:py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-amber-500 focus:border-transparent"
                     onchange="calculateNetWeight()">
            </div>
            <div>
              <label class="block text-sm font-medium text-gray-700 mb-2">c) Net Weight</label>
              <input type="number" name="net_weight" id="net_weight" readonly step="0.001"
                     class="w-full text-sm px-3 py-2 sm:px-4 sm:py-2 border border-gray-300 rounded-lg bg-gray-100 text-gray-700 font-semibold">
            </div>
          </div>
        </div>

        <!-- Purity & LTV -->
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 sm:gap-6">
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">4. Purity (%) <span class="text-red-500">*</span></label>
            <input type="number" name="purity_percentage" id="purity_percentage" required step="0.01" min="0" max="100" placeholder="e.g., 91.60, 99.99"
                   class="w-full text-sm px-3 py-2 sm:px-4 sm:py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-amber-500 focus:border-transparent"
                   onchange="calculateLoanAmount()">
            <p class="text-xs text-gray-500 mt-1">Common: 91.6% (22K), 75% (18K), 99.9% (24K)</p>
          </div>
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">LTV Rate (₹/gram) <span class="text-red-500">*</span></label>
            <input type="number" name="ltv_rate" id="ltv_rate" required step="0.01" min="0" placeholder="e.g., 5000"
                   class="w-full text-sm px-3 py-2 sm:px-4 sm:py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-amber-500 focus:border-transparent"
                   onchange="calculateLoanAmount()">
          </div>
        </div>

        <!-- Calculated Loan Amount -->
        <div class="bg-amber-50 border border-amber-200 rounded-lg p-3 sm:p-4">
          <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <div>
              <p class="text-sm text-gray-600">Calculated Loan Amount for this Ornament</p>
              <p class="text-xs text-gray-500 mt-1">Formula: (LTV × Net Weight × Purity%) = Loan Amount</p>
            </div>
            <div class="text-right">
              <p class="text-2xl sm:text-3xl font-bold text-amber-700">₹<span id="calculated_amount">0.00</span></p>
            </div>
          </div>
        </div>

        <!-- Photos -->
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-2">5. Add Ornament Photos <span class="text-red-500">*</span></label>
          <input type="file" name="photos[]" multiple accept="image/*" required
                 class="w-full text-sm px-3 py-2 sm:px-4 sm:py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-amber-500 focus:border-transparent">
          <p class="text-xs text-gray-500 mt-1">Upload clear photos of the ornament (JPG, PNG - Max 2MB each, multiple photos allowed)</p>
        </div>

        <!-- Submit Button -->
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-end gap-3 pt-4 sm:pt-6 border-t">
          <button type="submit" class="w-full sm:w-auto px-4 py-2 bg-[#1A3D64] hover:bg-[#163651] text-white rounded-lg font-medium transition shadow-lg">
            + Add Ornament
          </button>
        </div>
      </form>
    </div>
    <!-- Ornaments List -->
    <div class="bg-white rounded-xl shadow-lg p-4 sm:p-8">
      <h2 class="text-lg sm:text-2xl font-bold text-gray-800 mb-4 sm:mb-6">Added Ornaments</h2>

      @if($goldLoan->ornaments->count() > 0)
        <div class="space-y-4 mb-6">
          @foreach($goldLoan->ornaments as $ornament)
            <div class="border border-gray-200 rounded-lg p-3 sm:p-4 hover:shadow-md transition">
              <div class="flex flex-col sm:flex-row sm:items-start sm:justify-between gap-3">
                <div class="flex-1">
                  <h3 class="font-semibold text-gray-900">{{ $ornament->ornament_type }}</h3>
                  <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 mt-3 text-sm">
                    <div>
                      <span class="text-gray-600">Quantity:</span>
                      <span class="font-medium ml-1">{{ $ornament->quantity }}</span>
                    </div>
                    <div>
                      <span class="text-gray-600">Net Weight:</span>
                      <span class="font-medium ml-1">{{ number_format($ornament->net_weight, 3) }}g</span>
                    </div>
                    <div>
                      <span class="text-gray-600">Purity:</span>
                      <span class="font-medium ml-1">{{ number_format($ornament->purity_percentage, 2) }}%</span>
                    </div>
                    <div>
                      <span class="text-gray-600">Loan Amount:</span>
                      <span class="font-semibold text-green-600 ml-1">₹{{ number_format($ornament->loan_amount, 2) }}</span>
                    </div>
                  </div>
                </div>
                  @if($ornament->photos && count($ornament->photos) > 0)
                    <div class="w-full sm:w-40 mt-3 sm:mt-0 sm:ml-4">
                      <p class="text-xs text-gray-600 mb-2">Photos</p>
                      <div class="grid grid-cols-2 gap-2">
                      @foreach($ornament->photos as $photo)
                        @php
                            $path = storage_path('app/public/' . ltrim($photo, '/'));
                            $type = pathinfo($path, PATHINFO_EXTENSION);
                            if (file_exists($path)) {
                                $data = base64_encode(file_get_contents($path));
                                $src = "data:image/{$type};base64,{$data}";
                            } else {
                                $src = $ornPlaceholder;
                            }
                        @endphp
                        <a href="javascript:void(0)" onclick="window.open('{{ $src }}', '_blank')" class="block">
                            <img src="{{ $src }}" alt="Ornament Photo"
                                 class="w-full h-20 object-cover rounded border border-gray-300 hover:border-amber-500 transition">
                        </a>
                      @endforeach
                      </div>
                    </div>
                  @endif
                <form method="POST" action="{{ route('gold-loans.ornaments.delete', [$goldLoan, $ornament]) }}" onsubmit="return confirm('Are you sure you want to delete this ornament?')">
                  @csrf
                  @method('DELETE')
                  <button type="submit" class="text-red-600 hover:text-red-800 ml-0 sm:ml-4">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                    </svg>
                  </button>
                </form>
              </div>
            </div>
          @endforeach
        </div>

        <!-- Total Summary -->
        <div class="bg-[#1D546C] from-amber-500 to-orange-500 text-white rounded-lg p-4 sm:p-6 mb-4">
          <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
              <p class="text-amber-100 text-sm">Total Ornaments</p>
              <p class="text-2xl sm:text-3xl font-bold">{{ $goldLoan->total_ornaments }}</p>
            </div>
            <div class="text-right">
              <p class="text-amber-100 text-sm">Total Loan Amount</p>
              <p class="text-2xl sm:text-3xl font-bold">₹{{ number_format($goldLoan->total_loan_amount, 2) }}</p>
            </div>
          </div>
        </div>

        <!-- Continue Button -->
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 mt-4 pt-4 sm:pt-6 border-t">
          <a href="{{ route('gold-loans.index') }}" class="w-full sm:w-auto px-4 py-2 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50 transition text-center">
            Save as Draft
          </a>
          <a href="{{ route('gold-loans.disbursement', $goldLoan) }}" class="w-full sm:w-auto px-4 py-2 bg-[#1A3D64] from-amber-600 to-orange-600 text-white rounded-lg hover:from-amber-700 hover:to-orange-700 font-medium transition shadow-lg text-center">
            Continue to Disbursement →
          </a>
        </div>
      @else
        <div class="text-center py-8 sm:py-12 text-gray-500">
          <svg class="w-14 h-14 sm:w-16 sm:h-16 mx-auto mb-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v13m0-13V6a2 2 0 112 2h-2zm0 0V5.5A2.5 2.5 0 109.5 8H12zm-7 4h14M5 12a2 2 0 110-4h14a2 2 0 110 4M5 12v7a2 2 0 002 2h10a2 2 0 002-2v-7"></path>
          </svg>
          <p>No ornaments added yet. Add your first ornament above.</p>
        </div>
      @endif
    </div>
  </div>

  <script>
    function calculateNetWeight() {
      const grossWeight = parseFloat(document.getElementById('gross_weight').value) || 0;
      const stoneWeight = parseFloat(document.getElementById('stone_weight').value) || 0;
      const netWeight = grossWeight - stoneWeight;
      document.getElementById('net_weight').value = netWeight.toFixed(3);
      calculateLoanAmount();
    }

    function calculateLoanAmount() {
      const netWeight = parseFloat(document.getElementById('net_weight').value) || 0;
      const purity = parseFloat(document.getElementById('purity_percentage').value) || 0;
      const ltv = parseFloat(document.getElementById('ltv_rate').value) || 0;

      const loanAmount = (ltv * netWeight * purity) / 100;
      document.getElementById('calculated_amount').textContent = loanAmount.toFixed(2);
    }
  </script>
</x-layout>

