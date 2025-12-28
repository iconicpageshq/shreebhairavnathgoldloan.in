<x-layout :title="'Edit Customer - Shree Bhairavnath Gold Loan'">
    <div class="max-w-4xl mx-auto">
        <div class="bg-white rounded-xl shadow-md p-8">
            <h1 class="text-2xl font-bold text-amber-800 mb-6">Edit Customer</h1>

            <form action="{{ route('customers.update', $customer) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                @csrf
                @method('PUT')

                <!-- Personal Details -->
                <div class="border-b pb-6">
                    <h2 class="text-lg font-semibold text-gray-700 mb-4">Personal Details</h2>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label for="name" class="block text-sm font-medium text-gray-700">Name</label>
                            <input type="text" name="name" id="name" value="{{ old('name', $customer->name) }}" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-amber-500 focus:ring-amber-500 sm:text-sm">
                        </div>
                        <div>
                            <label for="mobile_number" class="block text-sm font-medium text-gray-700">Mobile Number</label>
                            <input type="text" name="mobile_number" id="mobile_number" value="{{ old('mobile_number', $customer->mobile_number) }}" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-amber-500 focus:ring-amber-500 sm:text-sm">
                        </div>
                        <div>
                            <label for="occupation" class="block text-sm font-medium text-gray-700">Occupation</label>
                            <input type="text" name="occupation" id="occupation" value="{{ old('occupation', $customer->occupation) }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-amber-500 focus:ring-amber-500 sm:text-sm">
                        </div>
                        <div>
                            <label for="income" class="block text-sm font-medium text-gray-700">Income</label>
                            <input type="number" name="income" id="income" value="{{ old('income', $customer->income) }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-amber-500 focus:ring-amber-500 sm:text-sm">
                        </div>
                        <div>
                            <label for="marital_status" class="block text-sm font-medium text-gray-700">Marital Status</label>
                            <select name="marital_status" id="marital_status" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-amber-500 focus:ring-amber-500 sm:text-sm">
                                <option value="single" @selected(old('marital_status', $customer->marital_status) == 'single')>Single</option>
                                <option value="married" @selected(old('marital_status', $customer->marital_status) == 'married')>Married</option>
                                <option value="divorced" @selected(old('marital_status', $customer->marital_status) == 'divorced')>Divorced</option>
                                <option value="widowed" @selected(old('marital_status', $customer->marital_status) == 'widowed')>Widowed</option>
                            </select>
                        </div>
                    </div>
                </div>

                <!-- Address Details -->
                <div class="border-b pb-6">
                    <h2 class="text-lg font-semibold text-gray-700 mb-4">Address Details</h2>
                    <div class="space-y-4">
                        <div>
                            <label for="address" class="block text-sm font-medium text-gray-700">Current Address</label>
                            <textarea name="address" id="address" rows="3" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-amber-500 focus:ring-amber-500 sm:text-sm">{{ old('address', $customer->address) }}</textarea>
                        </div>
                        <div>
                            <label for="permanent_address" class="block text-sm font-medium text-gray-700">Permanent Address</label>
                            <textarea name="permanent_address" id="permanent_address" rows="3" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-amber-500 focus:ring-amber-500 sm:text-sm">{{ old('permanent_address', $customer->permanent_address) }}</textarea>
                        </div>
                    </div>
                </div>

                <!-- Photo Upload -->
                <div>
                    <h2 class="text-lg font-semibold text-gray-700 mb-4">Customer Photo</h2>
                    <div class="flex items-center space-x-6">
                        @php
                            $photoUrl = 'https://ui-avatars.com/api/?name=' . urlencode($customer->name) . '&color=7F9CF5&background=EBF4FF';
                            if ($customer->photo && Storage::disk('public')->exists($customer->photo)) {
                                $photoData = base64_encode(Storage::disk('public')->get($customer->photo));
                                $photoUrl = 'data:image/jpeg;base64,' . $photoData;
                            }
                        @endphp
                        <img src="{{ $photoUrl }}" alt="{{ $customer->name }}" class="w-24 h-24 rounded-lg object-cover border">
                        <input type="file" name="photo" id="photo" class="block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-amber-50 file:text-amber-700 hover:file:bg-amber-100">
                    </div>
                </div>

                <div class="flex justify-end space-x-4">
                    <a href="{{ route('customers.show', $customer) }}" class="px-4 py-2 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 transition">Cancel</a>
                    <button type="submit" class="px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition">Update Customer</button>
                </div>
            </form>
        </div>
    </div>
</x-layout>