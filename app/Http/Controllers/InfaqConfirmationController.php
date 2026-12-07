<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\InfaqConfirmation;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class InfaqConfirmationController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'donor_name' => ['nullable', 'string', 'max:120'],
            'amount' => ['required', 'integer', 'min:1000'],
            'category_id' => [
                'nullable',
                Rule::exists('categories', 'id')->where('type', 'income'),
            ],
            'notes' => ['nullable', 'string', 'max:255'],
            'proof' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        $proofPath = $request->file('proof')->store('infaq-proofs', 'local');

        InfaqConfirmation::create([
            'donor_name' => trim($validated['donor_name'] ?? '') ?: 'Hamba Allah',
            'amount' => $validated['amount'],
            'category_id' => $validated['category_id'] ?? null,
            'notes' => $validated['notes'] ?? null,
            'proof_path' => $proofPath,
            'status' => 'pending',
        ]);

        return redirect()
            ->route('home')
            ->with('infaq_success', 'Terima kasih, bukti transfer berhasil dikirim. Pengurus akan memverifikasi setelah mengecek mutasi rekening.');
    }

    public function index(Request $request)
    {
        $status = $request->input('status', 'pending');

        $query = InfaqConfirmation::with(['category', 'verifier']);

        if (in_array($status, ['pending', 'approved', 'rejected'], true)) {
            $query->where('status', $status);
        }

        $confirmations = $query
            ->orderByDesc('created_at')
            ->paginate(15)
            ->withQueryString();

        $pendingCount = InfaqConfirmation::where('status', 'pending')->count();

        return view('admin.infaq.index', compact('confirmations', 'status', 'pendingCount'));
    }

    public function proof(InfaqConfirmation $infaqConfirmation)
    {
        abort_if(
            !$infaqConfirmation->proof_path || !Storage::disk('local')->exists($infaqConfirmation->proof_path),
            404
        );

        return Storage::disk('local')->response($infaqConfirmation->proof_path);
    }

    public function approve(Request $request, InfaqConfirmation $infaqConfirmation)
    {
        if ($infaqConfirmation->status !== 'pending') {
            return redirect()
                ->back()
                ->with('error', 'Konfirmasi ini sudah diproses sebelumnya.');
        }

        $categoryId = $infaqConfirmation->category_id
            ?? Category::where('type', 'income')->value('id');

        if (!$categoryId) {
            return redirect()
                ->back()
                ->with('error', 'Belum ada kategori pemasukan. Silakan buat kategori pemasukan terlebih dahulu.');
        }

        DB::transaction(function () use ($request, $infaqConfirmation, $categoryId) {
            $receiptPath = null;
            if ($infaqConfirmation->proof_path && Storage::disk('local')->exists($infaqConfirmation->proof_path)) {
                $ext = pathinfo($infaqConfirmation->proof_path, PATHINFO_EXTENSION) ?: 'jpg';
                $receiptPath = 'receipts/' . uniqid('infaq_', true) . '.' . $ext;
                Storage::disk('local')->copy($infaqConfirmation->proof_path, $receiptPath);
            }

            $description = 'Infaq Transfer: ' . $infaqConfirmation->donor_name;
            if ($infaqConfirmation->notes) {
                $description .= ' (' . $infaqConfirmation->notes . ')';
            }

            $transaction = Transaction::create([
                'category_id' => $categoryId,
                'user_id' => $request->user()->id,
                'type' => 'income',
                'amount' => $infaqConfirmation->amount,
                'transaction_date' => now()->toDateString(),
                'description' => mb_substr($description, 0, 255),
                'receipt_path' => $receiptPath,
            ]);

            $infaqConfirmation->update([
                'status' => 'approved',
                'verified_by' => $request->user()->id,
                'verified_at' => now(),
                'transaction_id' => $transaction->id,
            ]);
        });

        return redirect()
            ->back()
            ->with('success', "Infaq dari {$infaqConfirmation->donor_name} disetujui dan otomatis dicatat ke Kas Masjid.");
    }

    public function reject(Request $request, InfaqConfirmation $infaqConfirmation)
    {
        if ($infaqConfirmation->status !== 'pending') {
            return redirect()
                ->back()
                ->with('error', 'Konfirmasi ini sudah diproses sebelumnya.');
        }

        $infaqConfirmation->update([
            'status' => 'rejected',
            'verified_by' => $request->user()->id,
            'verified_at' => now(),
        ]);

        return redirect()
            ->back()
            ->with('success', "Konfirmasi dari {$infaqConfirmation->donor_name} ditolak.");
    }

    public function destroy(InfaqConfirmation $infaqConfirmation)
    {
        if ($infaqConfirmation->proof_path) {
            Storage::disk('local')->delete($infaqConfirmation->proof_path);
        }

        $infaqConfirmation->delete();

        return redirect()
            ->back()
            ->with('success', 'Data konfirmasi berhasil dihapus.');
    }
}
