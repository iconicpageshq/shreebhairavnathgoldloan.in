<x-layout :title="'New Customer - Shree Bhairavnath Gold Loan'">
  <div class="max-w-5xl mx-auto px-4 sm:px-6">
    <div class="bg-white rounded-xl shadow-lg p-4 sm:p-8">
      <div class="mb-8">
        <h1 class="text-3xl font-bold text-amber-800 mb-2">Customer Registration</h1>
        <p class="text-gray-600">Enter customer details to create a new account</p>
      </div>

      @if ($errors->any())
        <div class="mb-6 bg-red-50 border border-red-200 text-red-800 px-4 py-3 rounded-lg">
          <ul class="list-disc list-inside">
            @foreach ($errors->all() as $error)
              <li>{{ $error }}</li>
            @endforeach
          </ul>
        </div>
      @endif

      <form method="POST" action="{{ route('customers.store') }}" enctype="multipart/form-data" class="space-y-6">
        @csrf

        <!-- Personal Details -->
        <div class="border-b pb-6">
          <h2 class="text-xl font-semibold text-gray-800 mb-4">1. Personal Details</h2>
          <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 sm:gap-6">
            <div>
              <label class="block text-sm font-medium text-gray-700 mb-2">Name <span class="text-red-500">*</span></label>
              <input type="text" name="name" value="{{ old('name') }}" required
                     class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-amber-500 focus:border-transparent">
            </div>
            <div>
              <label class="block text-sm font-medium text-gray-700 mb-2">Mobile Number <span class="text-red-500">*</span></label>
              <input type="text" name="mobile_number" value="{{ old('mobile_number') }}" required
                     class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-amber-500 focus:border-transparent">
            </div>
            <div class="sm:col-span-2">
              <label class="block text-sm font-medium text-gray-700 mb-2">Customer Photo <span class="text-red-500">*</span></label>
              <input type="file" name="photo" accept="image/*" required
                     class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-amber-500 focus:border-transparent">
              <p class="text-xs text-gray-500 mt-1">Upload customer's passport-size photo (JPG, PNG - Max 2MB)</p>
            </div>
          </div>
        </div>

        <!-- Address Details -->
        <div class="border-b pb-6">
          <h2 class="text-xl font-semibold text-gray-800 mb-4">2. Address Details</h2>
          <div class="space-y-4">
            <div>
              <label class="block text-sm font-medium text-gray-700 mb-2">Current Address <span class="text-red-500">*</span></label>
              <textarea name="address" rows="3" required
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-amber-500 focus:border-transparent">{{ old('address') }}</textarea>
            </div>
            <div>
              <label class="block text-sm font-medium text-gray-700 mb-2">Permanent Address <span class="text-red-500">*</span></label>
              <textarea name="permanent_address" rows="3" required
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-amber-500 focus:border-transparent">{{ old('permanent_address') }}</textarea>
            </div>
          </div>
        </div>

        <!-- KYC Details -->
        <div class="border-b pb-6">
          <h2 class="text-xl font-semibold text-gray-800 mb-4">3. KYC Details</h2>

          <!-- PAN Card -->
          <div class="mb-6 p-4 bg-gray-50 rounded-lg">
            <h3 class="font-medium text-gray-700 mb-3">a) PAN Card</h3>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
              <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">PAN Number</label>
                <input type="text" name="pan_card" value="{{ old('pan_card') }}" maxlength="10"
                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-amber-500 focus:border-transparent">
              </div>
              <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Upload PAN Card</label>
                <input type="file" name="pan_card_file" accept=".pdf,.jpg,.jpeg,.png"
                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-amber-500 focus:border-transparent">
              </div>
            </div>
          </div>

          <!-- Aadhaar Card -->
          <div class="mb-6 p-4 bg-gray-50 rounded-lg">
            <h3 class="font-medium text-gray-700 mb-3">b) Aadhaar Card</h3>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
              <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Aadhaar Number</label>
                <input type="text" name="adhaar_card" value="{{ old('adhaar_card') }}" maxlength="12"
                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-amber-500 focus:border-transparent">
              </div>
              <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Upload Aadhaar Card</label>
                <input type="file" name="adhaar_card_file" accept=".pdf,.jpg,.jpeg,.png"
                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-amber-500 focus:border-transparent">
              </div>
            </div>
          </div>

          <!-- Driving License -->
          <div class="p-4 bg-gray-50 rounded-lg">
            <h3 class="font-medium text-gray-700 mb-3">c) Driving License (Optional)</h3>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
              <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">License Number</label>
                <input type="text" name="driving_license" value="{{ old('driving_license') }}"
                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-amber-500 focus:border-transparent">
              </div>
              <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Upload Driving License</label>
                <input type="file" name="driving_license_file" accept=".pdf,.jpg,.jpeg,.png"
                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-amber-500 focus:border-transparent">
              </div>
            </div>
          </div>
        </div>

        <!-- Nominee Details -->
        <div class="border-b pb-6">
          <h2 class="text-xl font-semibold text-gray-800 mb-4">4. Nominee Details</h2>
          <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 sm:gap-6">
            <div>
              <label class="block text-sm font-medium text-gray-700 mb-2">a) Nominee Name</label>
              <input type="text" name="nominee_name" value="{{ old('nominee_name') }}"
                     class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-amber-500 focus:border-transparent">
            </div>
            <div>
              <label class="block text-sm font-medium text-gray-700 mb-2">b) Nominee Mobile Number</label>
              <input type="text" name="nominee_mobile" value="{{ old('nominee_mobile') }}"
                     class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-amber-500 focus:border-transparent">
            </div>
            <div>
              <label class="block text-sm font-medium text-gray-700 mb-2">c) Relationship</label>
              <input type="text" name="nominee_relationship" value="{{ old('nominee_relationship') }}"
                     class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-amber-500 focus:border-transparent">
            </div>
            <div>
              <label class="block text-sm font-medium text-gray-700 mb-2">d) Nominee Address</label>
              <textarea name="nominee_address" rows="2"
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-amber-500 focus:border-transparent">{{ old('nominee_address') }}</textarea>
            </div>
          </div>
        </div>

        <!-- Additional Details -->
        <div class="border-b pb-6">
          <h2 class="text-xl font-semibold text-gray-800 mb-4">5. Additional Details</h2>
          <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-4 sm:gap-6">
            <div>
              <label class="block text-sm font-medium text-gray-700 mb-2">6. Occupation</label>
              <input type="text" name="occupation" value="{{ old('occupation') }}"
                     class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-amber-500 focus:border-transparent">
            </div>
            <div>
              <label class="block text-sm font-medium text-gray-700 mb-2">7. Income (₹)</label>
              <input type="number" name="income" value="{{ old('income') }}" step="0.01"
                     class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-amber-500 focus:border-transparent">
            </div>
            <div>
              <label class="block text-sm font-medium text-gray-700 mb-2">8. Marital Status</label>
              <select name="marital_status"
                      class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-amber-500 focus:border-transparent">
                <option value="">Select Status</option>
                <option value="single" {{ old('marital_status') == 'single' ? 'selected' : '' }}>Single</option>
                <option value="married" {{ old('marital_status') == 'married' ? 'selected' : '' }}>Married</option>
                <option value="divorced" {{ old('marital_status') == 'divorced' ? 'selected' : '' }}>Divorced</option>
                <option value="widowed" {{ old('marital_status') == 'widowed' ? 'selected' : '' }}>Widowed</option>
              </select>
            </div>
          </div>
        </div>

        <!-- Submit Buttons -->
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 pt-6">
          <a href="{{ route('customers.index') }}" class="w-full sm:w-auto px-6 py-3 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50 transition text-center">
            Cancel
          </a>
          <button type="submit" class="w-full sm:w-auto px-6 py-3 bg-[#1A3D64] hover:bg-[#163651] text-white rounded-lg font-medium transition shadow-lg">
            Create Customer & Continue to Loan
          </button>
        </div>
      </form>
    </div>
  </div>
</x-layout>

