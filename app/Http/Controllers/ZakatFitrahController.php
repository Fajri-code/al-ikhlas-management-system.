<?php

namespace App\Http\Controllers;

use App\Models\ZakatFitrah;
use Carbon\Carbon;
use Illuminate\Http\Request;

class ZakatFitrahController extends Controller
{
    public function index(Request $request)
    {
        $year = $request->input('tahun', (string) now()->year);

        $query = ZakatFitrah::with('user');

        if ($year !== 'all' && $year !== '') {
            $query->whereYear('paid_at', (int) $year);
        }

        if ($request->filled('bentuk') && in_array($request->bentuk, ['beras', 'uang'], true)) {
            $query->where('type', $request->bentuk);
        }

        if ($request->filled('status') && in_array($request->status, ['terkumpul', 'disalurkan'], true)) {
            $query->where('status', $request->status);
        }

        if ($request->filled('cari')) {
            $search = $request->cari;
            $query->where(function ($q) use ($search) {
                $q->where('muzakki_name', 'like', "%{$search}%")
                  ->orWhere('receipt_number', 'like', "%{$search}%");
            });
        }

        $totalPeople = (clone $query)->sum('people_count');
        $totalRiceKg = (clone $query)->sum('rice_kg');
        $totalMoney = (clone $query)->sum('money_amount');
        $totalMuzakki = (clone $query)->count();

        $records = $query
            ->orderByDesc('paid_at')
            ->orderByDesc('id')
            ->paginate(15)
            ->withQueryString();

        return view('admin.zakat.index', compact(
            'records',
            'year',
            'totalPeople',
            'totalRiceKg',
            'totalMoney',
            'totalMuzakki'
        ));
    }

    public function create()
    {
        return view('admin.zakat.create');
    }

    public function store(Request $request)
    {
        $validated = $this->validateZakat($request);
        $validated['user_id'] = $request->user()->id;
        $validated['receipt_number'] = $this->generateReceiptNumber($validated['paid_at']);

        $zakat = ZakatFitrah::create($validated);

        return redirect()
            ->route('zakat-fitrah.index')
            ->with('success', "Zakat Fitrah {$zakat->muzakki_name} ({$zakat->receipt_number}) berhasil dicatat.")
            ->with('print_receipt_id', $zakat->id);
    }

    public function edit(ZakatFitrah $zakatFitrah)
    {
        return view('admin.zakat.edit', compact('zakatFitrah'));
    }

    public function update(Request $request, ZakatFitrah $zakatFitrah)
    {
        $validated = $this->validateZakat($request);

        $zakatFitrah->update($validated);

        return redirect()
            ->route('zakat-fitrah.index')
            ->with('success', "Data Zakat Fitrah {$zakatFitrah->receipt_number} berhasil diperbarui.");
    }

    public function destroy(ZakatFitrah $zakatFitrah)
    {
        $zakatFitrah->delete();

        return redirect()
            ->route('zakat-fitrah.index')
            ->with('success', 'Data Zakat Fitrah berhasil dihapus.');
    }

    public function toggleStatus(ZakatFitrah $zakatFitrah)
    {
        $newStatus = $zakatFitrah->status === 'terkumpul' ? 'disalurkan' : 'terkumpul';
        $zakatFitrah->update(['status' => $newStatus]);

        return redirect()
            ->back()
            ->with('success', "Status {$zakatFitrah->receipt_number} diubah menjadi " . ucfirst($newStatus) . '.');
    }

    public function receipt(ZakatFitrah $zakatFitrah)
    {
        $zakatFitrah->load('user');

        return view('admin.zakat.receipt', compact('zakatFitrah'));
    }

    private function validateZakat(Request $request): array
    {
        $rules = [
            'muzakki_name' => ['required', 'string', 'max:120'],
            'phone' => ['nullable', 'string', 'max:30'],
            'address' => ['nullable', 'string', 'max:255'],
            'people_count' => ['required', 'integer', 'min:1', 'max:100'],
            'type' => ['required', 'in:beras,uang'],
            'paid_at' => ['required', 'date'],
            'status' => ['required', 'in:terkumpul,disalurkan'],
            'notes' => ['nullable', 'string', 'max:255'],
        ];

        if ($request->input('type') === 'beras') {
            $rules['rice_kg'] = ['required', 'numeric', 'min:0.5'];
        } else {
            $rules['money_amount'] = ['required', 'integer', 'min:1000'];
        }

        $validated = $request->validate($rules);

        if ($validated['type'] === 'beras') {
            $validated['money_amount'] = 0;
        } else {
            $validated['rice_kg'] = 0;
        }

        return $validated;
    }

    private function generateReceiptNumber(string $paidAt): string
    {
        $year = Carbon::parse($paidAt)->year;
        $prefix = "ZF-{$year}-";

        $last = ZakatFitrah::where('receipt_number', 'like', "{$prefix}%")
            ->orderByDesc('id')
            ->value('receipt_number');

        $nextNumber = 1;
        if ($last) {
            $lastSeq = (int) substr($last, strlen($prefix));
            $nextNumber = $lastSeq + 1;
        }

        return $prefix . str_pad((string) $nextNumber, 4, '0', STR_PAD_LEFT);
    }
}
