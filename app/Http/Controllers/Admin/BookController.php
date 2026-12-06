<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Book;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class BookController extends Controller
{
    public function index(): View
    {
        $books = Book::orderByDesc('id')->get();
        $categories = Book::query()
            ->select('kategori')
            ->distinct()
            ->orderBy('kategori')
            ->pluck('kategori')
            ->values()
            ->all();

        return view('admin.books', [
            'books' => $books,
            'categories' => $categories,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateBook($request);

        Book::create($validated);

        return redirect()
            ->route('admin.books')
            ->with('success', 'Data buku berhasil ditambahkan.');
    }

    public function update(Request $request, Book $book): RedirectResponse
    {
        $validated = $this->validateBook($request, $book);

        $book->update($validated);

        return redirect()
            ->route('admin.books')
            ->with('success', 'Data buku berhasil diperbarui.');
    }

    public function destroy(Book $book): RedirectResponse
    {
        if ($book->loans()->exists()) {
            return back()->withErrors([
                'book' => 'Buku tidak dapat dihapus karena masih memiliki riwayat transaksi peminjaman.',
            ]);
        }

        $book->delete();

        return redirect()
            ->route('admin.books')
            ->with('success', 'Data buku berhasil dihapus.');
    }

    private function validateBook(Request $request, ?Book $book = null): array
    {
        return $request->validate([
            'kode_buku' => [
                'required',
                'string',
                'max:40',
                Rule::unique('books', 'kode_buku')->ignore($book?->id),
            ],
            'isbn' => ['nullable', 'string', 'max:32'],
            'judul' => ['required', 'string', 'max:255'],
            'penulis' => ['required', 'string', 'max:255'],
            'penerbit' => ['nullable', 'string', 'max:255'],
            'tahun_terbit' => ['nullable', 'integer', 'min:1900', 'max:2100'],
            'kategori' => ['required', 'string', 'max:100'],
            'rak' => ['nullable', 'string', 'max:80'],
            'stok' => ['required', 'integer', 'min:0'],
            'ringkasan' => ['nullable', 'string'],
        ], [
            'kode_buku.required' => 'Kode buku wajib diisi.',
            'kode_buku.unique' => 'Kode buku sudah digunakan oleh buku lain.',
            'judul.required' => 'Judul buku wajib diisi.',
            'penulis.required' => 'Nama penulis wajib diisi.',
            'kategori.required' => 'Kategori buku wajib diisi.',
            'stok.required' => 'Stok buku wajib diisi.',
            'stok.min' => 'Stok tidak boleh kurang dari 0.',
        ]);
    }
}
