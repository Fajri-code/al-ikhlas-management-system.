<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Setting;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;

class TransactionController extends Controller
{
    public function index(Request $request)
    {
        $query = Transaction::with(['category', 'user']);

        if ($request->filled('jenis') && in_array($request->jenis, ['income', 'expense'], true)) {
            $query->where('type', $request->jenis);
        }

        if ($request->filled('bulan')) {
            $query->whereMonth('transaction_date', (int) $request->bulan);
        }

        if ($request->filled('tahun')) {
            $query->whereYear('transaction_date', (int) $request->tahun);
        }

        if ($request->filled('cari')) {
            $search = $request->cari;
            $query->where('description', 'like', "%{$search}%");
        }

        $filteredIncome = (clone $query)->where('type', 'income')->sum('amount');
        $filteredExpense = (clone $query)->where('type', 'expense')->sum('amount');

        $transactions = $query
            ->orderByDesc('transaction_date')
            ->orderByDesc('id')
            ->paginate(15)
            ->withQueryString();

        return view('admin.transactions.index', compact(
            'transactions',
            'filteredIncome',
            'filteredExpense'
        ));
    }

    public function create()
    {
        $categories = Category::orderBy('name')->get();

        return view('admin.transactions.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $validated = $this->validateTransaction($request);
        $validated['user_id'] = $request->user()->id;

        if ($request->hasFile('receipt')) {
            $validated['receipt_path'] = $request->file('receipt')->store('receipts', 'local');
        }

        Transaction::create($validated);

        return redirect()
            ->route('transactions.index')
            ->with('success', 'Transaksi berhasil dicatat.');
    }

    public function edit(Transaction $transaction)
    {
        $categories = Category::orderBy('name')->get();

        return view('admin.transactions.edit', compact('transaction', 'categories'));
    }

    public function update(Request $request, Transaction $transaction)
    {
        $validated = $this->validateTransaction($request);

        if ($request->boolean('remove_receipt') && $transaction->receipt_path) {
            Storage::disk('local')->delete($transaction->receipt_path);
            $validated['receipt_path'] = null;
        }

        if ($request->hasFile('receipt')) {
            if ($transaction->receipt_path) {
                Storage::disk('local')->delete($transaction->receipt_path);
            }
            $validated['receipt_path'] = $request->file('receipt')->store('receipts', 'local');
        }

        $transaction->update($validated);

        return redirect()
            ->route('transactions.index')
            ->with('success', 'Transaksi berhasil diperbarui.');
    }

    public function destroy(Transaction $transaction)
    {
        if ($transaction->receipt_path) {
            Storage::disk('local')->delete($transaction->receipt_path);
        }

        $transaction->delete();

        return redirect()
            ->route('transactions.index')
            ->with('success', 'Transaksi berhasil dihapus.');
    }

    public function receipt(Transaction $transaction)
    {
        abort_if(
            !$transaction->receipt_path || !Storage::disk('local')->exists($transaction->receipt_path),
            404
        );

        return Storage::disk('local')->response($transaction->receipt_path);
    }

    public function report(Request $request)
    {
        [$month, $year, $transactions] = $this->getReportData($request);

        $periodIncome = $transactions->where('type', 'income')->sum('amount');
        $periodExpense = $transactions->where('type', 'expense')->sum('amount');
        $periodBalance = $periodIncome - $periodExpense;

        $totalBalance = Transaction::where('type', 'income')->sum('amount')
            - Transaction::where('type', 'expense')->sum('amount');

        $categorySummary = $transactions
            ->groupBy('category_id')
            ->map(function ($items) {
                $first = $items->first();

                return [
                    'name' => $first->category->name,
                    'type' => $first->type,
                    'count' => $items->count(),
                    'total' => $items->sum('amount'),
                ];
            })
            ->sortBy([
                ['type', 'asc'],
                ['total', 'desc'],
            ])
            ->values();

        $settings = Setting::allMosqueSettings();

        return view('admin.reports.index', compact(
            'transactions',
            'month',
            'year',
            'periodIncome',
            'periodExpense',
            'periodBalance',
            'totalBalance',
            'categorySummary',
            'settings'
        ));
    }

    public function exportCsv(Request $request)
    {
        [$month, $year, $transactions] = $this->getReportData($request);
        $periodLabel = $month === 'all' ? "tahun-{$year}" : sprintf('%04d-%02d', $year, (int) $month);
        $filename = "laporan-kas-al-ikhlas-{$periodLabel}.csv";

        return response()->streamDownload(function () use ($transactions) {
            $handle = fopen('php://output', 'w');
            // UTF-8 BOM agar Microsoft Excel membaca karakter & format dengan benar
            fwrite($handle, "\xEF\xBB\xBF");

            fputcsv($handle, ['No', 'Tanggal', 'Jenis', 'Kategori', 'Keterangan', 'Pemasukan (Rp)', 'Pengeluaran (Rp)']);

            foreach ($transactions as $index => $trx) {
                fputcsv($handle, [
                    $index + 1,
                    $trx->transaction_date->format('d/m/Y'),
                    $trx->type === 'income' ? 'Pemasukan' : 'Pengeluaran',
                    $trx->category->name,
                    $trx->description,
                    $trx->type === 'income' ? $trx->amount : 0,
                    $trx->type === 'expense' ? $trx->amount : 0,
                ]);
            }

            fclose($handle);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    private function getReportData(Request $request): array
    {
        $month = $request->input('bulan', now()->month);
        $year = (int) $request->input('tahun', now()->year);

        $query = Transaction::with('category')
            ->whereYear('transaction_date', $year);

        if ($month !== 'all') {
            $query->whereMonth('transaction_date', (int) $month);
        }

        $transactions = $query
            ->orderBy('transaction_date')
            ->orderBy('id')
            ->get();

        return [$month, $year, $transactions];
    }

    private function validateTransaction(Request $request): array
    {
        $validated = $request->validate([
            'type' => ['required', 'in:income,expense'],
            'category_id' => ['required', 'exists:categories,id'],
            'amount' => ['required', 'integer', 'min:1'],
            'transaction_date' => ['required', 'date'],
            'description' => ['required', 'string', 'max:255'],
            'receipt' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        $category = Category::findOrFail($validated['category_id']);
        if ($category->type !== $validated['type']) {
            throw ValidationException::withMessages([
                'category_id' => 'Kategori yang dipilih tidak sesuai dengan jenis transaksi.',
            ]);
        }

        return $validated;
    }
}
