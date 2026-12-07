<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Setting;
use App\Models\Transaction;
use App\Models\ZakatFitrah;
use Carbon\Carbon;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index(Request $request)
    {
        $totalIncome = Transaction::where('type', 'income')->sum('amount');
        $totalExpense = Transaction::where('type', 'expense')->sum('amount');
        $balance = $totalIncome - $totalExpense;

        $query = Transaction::with('category');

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

        $transactions = $query
            ->orderByDesc('transaction_date')
            ->orderByDesc('id')
            ->paginate(10)
            ->withQueryString();

        // Zakat Fitrah: prioritaskan tahun ini; jika belum ada (di luar Ramadhan), cek arsip tahun terakhir
        $zakatYear = now()->year;
        $hasCurrentZakat = ZakatFitrah::whereYear('paid_at', $zakatYear)->exists();
        $isZakatArchive = false;

        if (!$hasCurrentZakat) {
            $latestPaidAt = ZakatFitrah::max('paid_at');
            if ($latestPaidAt) {
                $zakatYear = Carbon::parse($latestPaidAt)->year;
                $isZakatArchive = true;
            }
        }

        $zakatQuery = ZakatFitrah::whereYear('paid_at', $zakatYear);
        $zakatMuzakki = (clone $zakatQuery)->count();
        $zakatPeople = (clone $zakatQuery)->sum('people_count');
        $zakatRiceKg = (clone $zakatQuery)->sum('rice_kg');
        $zakatMoney = (clone $zakatQuery)->sum('money_amount');
        $zakatDisbursed = (clone $zakatQuery)->where('status', 'disalurkan')->count();

        $settings = Setting::allMosqueSettings();
        $incomeCategories = Category::where('type', 'income')->orderBy('name')->get();

        return view('home', compact(
            'totalIncome',
            'totalExpense',
            'balance',
            'transactions',
            'zakatYear',
            'isZakatArchive',
            'zakatMuzakki',
            'zakatPeople',
            'zakatRiceKg',
            'zakatMoney',
            'zakatDisbursed',
            'settings',
            'incomeCategories'
        ));
    }
}
