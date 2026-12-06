<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AssistantSearchLog;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class LlmHistoryController extends Controller
{
    public function index(): View
    {
        $history = AssistantSearchLog::orderByDesc('tanggal')
            ->orderByDesc('id')
            ->get()
            ->map(fn (AssistantSearchLog $log) => [
                'id' => $log->id,
                'tanggal' => $log->tanggal?->toDateString(),
                'pertanyaan' => $log->pertanyaan,
                'kata_kunci' => $log->kata_kunci ?? '-',
                'hasil_fisik' => $log->hasil_fisik,
                'alternatif_ebook' => $log->alternatif_ebook ?? 'Tidak tersedia',
                'status' => $log->status_tindak_lanjut,
                'catatan_petugas' => $log->catatan_petugas ?? '',
            ]);

        return view('admin.llm-history', [
            'history' => $history,
        ]);
    }

    public function update(Request $request, AssistantSearchLog $assistantSearchLog): RedirectResponse
    {
        $validated = $request->validate([
            'status_tindak_lanjut' => ['required', Rule::in(['Belum ditindaklanjuti', 'Sudah ditindaklanjuti'])],
            'catatan_petugas' => ['nullable', 'string'],
        ]);

        $assistantSearchLog->update($validated);

        return redirect()
            ->route('admin.llm-history')
            ->with('success', 'Status tindak lanjut pencarian asisten berhasil disimpan.');
    }
}
