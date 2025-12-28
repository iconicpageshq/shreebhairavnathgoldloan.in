<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Nominee;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class CustomerController extends Controller
{
    public function index()
    {
        $customers = Customer::with('nominees')->latest()->paginate(20);
        return view('customers.index', compact('customers'));
    }

    public function create()
    {
        return view('customers.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'photo' => 'required|image|mimes:jpg,jpeg,png|max:2048',
            'name' => 'required|string|max:255',
            'mobile_number' => 'required|string|max:15',
            'address' => 'required|string',
            'permanent_address' => 'required|string',
            'pan_card' => 'nullable|string|max:10',
            'pan_card_file' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:2048',
            'adhaar_card' => 'nullable|string|max:12',
            'adhaar_card_file' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:2048',
            'driving_license' => 'nullable|string|max:20',
            'driving_license_file' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:2048',
            'occupation' => 'nullable|string|max:255',
            'income' => 'nullable|numeric|min:0',
            'marital_status' => 'nullable|in:single,married,divorced,widowed',

            // Nominee details
            'nominee_name' => 'nullable|string|max:255',
            'nominee_mobile' => 'nullable|string|max:15',
            'nominee_relationship' => 'nullable|string|max:100',
            'nominee_address' => 'nullable|string',
        ]);

        // Handle file uploads
        if ($request->hasFile('photo')) {
            $validated['photo'] = $request->file('photo')->store('customers/photos', 'public');
        }
        if ($request->hasFile('pan_card_file')) {
            $validated['pan_card_file'] = $request->file('pan_card_file')->store('kyc/pan', 'public');
        }
        if ($request->hasFile('adhaar_card_file')) {
            $validated['adhaar_card_file'] = $request->file('adhaar_card_file')->store('kyc/adhaar', 'public');
        }
        if ($request->hasFile('driving_license_file')) {
            $validated['driving_license_file'] = $request->file('driving_license_file')->store('kyc/driving_license', 'public');
        }

        $customer = Customer::create($validated);

        // Create nominee if provided
        if ($request->filled('nominee_name')) {
            Nominee::create([
                'customer_id' => $customer->id,
                'name' => $request->nominee_name,
                'mobile_number' => $request->nominee_mobile,
                'relationship' => $request->nominee_relationship,
                'address' => $request->nominee_address,
            ]);
        }

        return redirect()->route('gold-loans.create', ['customer_id' => $customer->id])
            ->with('success', 'Customer created successfully! Customer ID: ' . $customer->customer_id);
    }

    public function show(Customer $customer)
    {
        $customer->load('nominees', 'goldLoans');
        return view('customers.show', compact('customer'));
    }

    public function edit(Customer $customer)
    {
        $customer->load('nominees');
        return view('customers.edit', compact('customer'));
    }

    public function update(Request $request, Customer $customer)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'mobile_number' => 'required|string|max:15',
            'address' => 'required|string',
            'permanent_address' => 'required|string',
            'pan_card' => 'nullable|string|max:10',
            'pan_card_file' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:2048',
            'adhaar_card' => 'nullable|string|max:12',
            'adhaar_card_file' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:2048',
            'driving_license' => 'nullable|string|max:20',
            'driving_license_file' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:2048',
            'occupation' => 'nullable|string|max:255',
            'income' => 'nullable|numeric|min:0',
            'marital_status' => 'nullable|in:single,married,divorced,widowed',
        ]);

        // Handle file uploads
        if ($request->hasFile('pan_card_file')) {
            if ($customer->pan_card_file) {
                Storage::disk('public')->delete($customer->pan_card_file);
            }
            $validated['pan_card_file'] = $request->file('pan_card_file')->store('kyc/pan', 'public');
        }
        if ($request->hasFile('adhaar_card_file')) {
            if ($customer->adhaar_card_file) {
                Storage::disk('public')->delete($customer->adhaar_card_file);
            }
            $validated['adhaar_card_file'] = $request->file('adhaar_card_file')->store('kyc/adhaar', 'public');
        }
        if ($request->hasFile('driving_license_file')) {
            if ($customer->driving_license_file) {
                Storage::disk('public')->delete($customer->driving_license_file);
            }
            $validated['driving_license_file'] = $request->file('driving_license_file')->store('kyc/driving_license', 'public');
        }

        $customer->update($validated);

        return redirect()->route('customers.show', $customer)
            ->with('success', 'Customer updated successfully!');
    }
}

