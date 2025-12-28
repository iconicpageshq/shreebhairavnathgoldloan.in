<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\GoldLoan;
use App\Models\Ornament;
use App\Models\RepaymentSchedule;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade\Pdf;

class GoldLoanController extends Controller
{
    public function index()
    {
        $loans = GoldLoan::with('customer', 'user')->latest()->paginate(20);
        return view('gold-loans.index', compact('loans'));
    }

    public function create(Request $request)
    {
        $customer = null;
        if ($request->has('customer_id')) {
            $customer = Customer::with('nominees')->findOrFail($request->customer_id);
        }

        $customers = Customer::orderBy('name')->get();
        return view('gold-loans.create', compact('customer', 'customers'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'customer_id' => 'required|exists:customers,id',
        ]);

        $loan = GoldLoan::create([
            'customer_id' => $validated['customer_id'],
            'user_id' => auth()->id(),
            'total_loan_amount' => 0,
            'total_ornaments' => 0,
            'processing_fee' => 150.00,
            'tenure_months' => 12,
            'payment_method' => 'cash',
            'status' => 'draft',
        ]);

        return redirect()->route('gold-loans.ornaments', $loan)
            ->with('success', 'Gold loan created! Now add ornament details.');
    }

    public function ornaments(GoldLoan $goldLoan)
    {
        $goldLoan->load('customer', 'ornaments');
        return view('gold-loans.ornaments', compact('goldLoan'));
    }

    public function storeOrnament(Request $request, GoldLoan $goldLoan)
    {
        $validated = $request->validate([
            'ornament_type' => 'required|string|max:255',
            'quantity' => 'required|integer|min:1',
            'gross_weight' => 'required|numeric|min:0.001',
            'stone_weight' => 'required|numeric|min:0',
            'purity_percentage' => 'required|numeric|min:0|max:100',
            'ltv_rate' => 'required|numeric|min:0',
            'photos' => 'required|array|min:1',
            'photos.*' => 'required|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $photos = [];
        if ($request->hasFile('photos')) {
            foreach ($request->file('photos') as $photo) {
                $photos[] = $photo->store('ornaments', 'public');
            }
        }

        $validated['gold_loan_id'] = $goldLoan->id;
        $validated['photos'] = $photos;

        Ornament::create($validated);

        return redirect()->route('gold-loans.ornaments', $goldLoan)
            ->with('success', 'Ornament added successfully!');
    }

    public function deleteOrnament(GoldLoan $goldLoan, Ornament $ornament)
    {
        if ($ornament->gold_loan_id !== $goldLoan->id) {
            abort(403);
        }

        $ornament->delete();

        return redirect()->route('gold-loans.ornaments', $goldLoan)
            ->with('success', 'Ornament deleted successfully!');
    }

    public function disbursement(GoldLoan $goldLoan)
    {
        $goldLoan->load('customer', 'ornaments');

        if ($goldLoan->ornaments->count() === 0) {
            return redirect()->route('gold-loans.ornaments', $goldLoan)
                ->with('error', 'Please add at least one ornament before proceeding to disbursement.');
        }

        return view('gold-loans.disbursement', compact('goldLoan'));
    }

    public function processDisbursement(Request $request, GoldLoan $goldLoan)
    {
        $validated = $request->validate([
            'processing_fee' => 'required|numeric|min:0',
            'tenure_months' => 'required|integer|min:1|max:120',
            'tax_amount' => 'nullable|numeric|min:0',
            'payment_method' => 'required|in:cash,online',
            'account_number' => 'required_if:payment_method,online|nullable|string',
            'locker_number' => 'nullable|string|max:50',
            'is_verified' => 'nullable|boolean',
            'repayment_frequency' => 'required|in:monthly,quarterly,half_yearly,yearly',
        ]);

        DB::transaction(function () use ($goldLoan, $validated, $request) {
            $goldLoan->update([
                'processing_fee' => $validated['processing_fee'],
                'tenure_months' => $validated['tenure_months'],
                'tax_amount' => $validated['tax_amount'] ?? 0,
                'payment_method' => $validated['payment_method'],
                'account_number' => $validated['account_number'] ?? null,
                'locker_number' => $validated['locker_number'] ?? null,
                'is_verified' => $request->boolean('is_verified'),
                'verified_at' => $request->boolean('is_verified') ? now() : null,
                'verified_by' => $request->boolean('is_verified') ? auth()->id() : null,
                'repayment_frequency' => $validated['repayment_frequency'],
                'status' => 'disbursed',
                'disbursed_at' => now(),
            ]);

            // Generate repayment schedule
            $this->generateRepaymentSchedule($goldLoan);
        });

        return redirect()->route('gold-loans.final', $goldLoan)
            ->with('success', 'Loan disbursed successfully!');
    }

    public function final(GoldLoan $goldLoan)
    {
        $goldLoan->load('customer.nominees', 'ornaments', 'repaymentSchedules');
        return view('gold-loans.final', compact('goldLoan'));
    }

    public function downloadReceipt(GoldLoan $goldLoan)
    {
        $goldLoan->load('customer.nominees', 'ornaments', 'repaymentSchedules', 'user');

        // Embed images as data URIs so DomPDF can always include them regardless of web server permissions
        $embeddedCustomerPhoto = null;
        if ($goldLoan->customer && $goldLoan->customer->photo) {
            $custPath = storage_path('app/public/' . ltrim($goldLoan->customer->photo, '/'));
            if (file_exists($custPath)) {
                $type = pathinfo($custPath, PATHINFO_EXTENSION);
                $data = base64_encode(file_get_contents($custPath));
                $embeddedCustomerPhoto = "data:image/{$type};base64,{$data}";
            }
        }

        $embeddedOrnamentPhotos = [];
        foreach ($goldLoan->ornaments as $ornament) {
            $embeddedOrnamentPhotos[$ornament->id] = [];
            if (!empty($ornament->photos) && is_array($ornament->photos)) {
                foreach ($ornament->photos as $photo) {
                    $p = storage_path('app/public/' . ltrim($photo, '/'));
                    if (file_exists($p)) {
                        $type = pathinfo($p, PATHINFO_EXTENSION);
                        $data = base64_encode(file_get_contents($p));
                        $embeddedOrnamentPhotos[$ornament->id][] = "data:image/{$type};base64,{$data}";
                    }
                }
            }
        }

        $pdf = Pdf::loadView('gold-loans.receipt-pdf', compact('goldLoan', 'embeddedCustomerPhoto', 'embeddedOrnamentPhotos'));

        return $pdf->download('gold-loan-receipt-' . $goldLoan->loan_account_number . '.pdf');
    }

    private function generateRepaymentSchedule(GoldLoan $goldLoan)
    {
        // Delete existing schedules
        $goldLoan->repaymentSchedules()->delete();

        $loanAmount = $goldLoan->total_loan_amount;
        $interestRate = 1.5; // 1.5% per month (example - you can make this configurable)

        // Calculate number of installments based on frequency
        $installmentsPerYear = match($goldLoan->repayment_frequency) {
            'monthly' => 12,
            'quarterly' => 4,
            'half_yearly' => 2,
            'yearly' => 1,
        };

        $totalInstallments = ceil(($goldLoan->tenure_months / 12) * $installmentsPerYear);
        $monthsPerInstallment = 12 / $installmentsPerYear;

        $principalPerInstallment = $loanAmount / $totalInstallments;

        for ($i = 1; $i <= $totalInstallments; $i++) {
            $dueDate = now()->addMonths($i * $monthsPerInstallment);
            $interestAmount = ($loanAmount * $interestRate * $monthsPerInstallment) / 100;

            RepaymentSchedule::create([
                'gold_loan_id' => $goldLoan->id,
                'installment_number' => $i,
                'due_date' => $dueDate,
                'principal_amount' => $principalPerInstallment,
                'interest_amount' => $interestAmount,
                'total_amount' => $principalPerInstallment + $interestAmount,
                'status' => 'pending',
            ]);
        }
    }

    public function show(GoldLoan $goldLoan)
    {
        $goldLoan->load('customer.nominees', 'ornaments', 'repaymentSchedules', 'user');
        return view('gold-loans.show', compact('goldLoan'));
    }

    /**
     * Approve a pending repayment schedule (mark as paid).
     *
     * Assumption: "Approve" means mark the installment as paid. This method
     * will only operate on schedules with status 'pending' and will set
     * status => 'paid', paid_date => now(), paid_amount => total_amount.
     */
    public function approveRepaymentSchedule(RepaymentSchedule $schedule)
    {
        if ($schedule->status !== 'pending') {
            return back()->with('error', 'Only pending installments can be approved.');
        }

        $schedule->update([
            'status' => 'paid',
            'paid_date' => now(),
            'paid_amount' => $schedule->total_amount,
        ]);

        return back()->with('success', 'Installment approved and marked as paid.');
    }
}

