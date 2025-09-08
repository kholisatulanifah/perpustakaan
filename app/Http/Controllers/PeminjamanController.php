<?php

namespace App\Http\Controllers;

use App\Models\Peminjaman;
use App\Models\Book;
use App\Models\Member;
use Illuminate\Http\Request;

class PeminjamanController extends Controller
{
    public function index()
    {
        $data = Peminjaman::with(['book', 'member'])->get();
        return view('peminjaman.index', compact('data'));
    }

    public function create()
    {
        $books = Book::all();
        $members = Member::all();
        return view('peminjaman.create', compact('books', 'members'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'id_buku' => 'required|exists:books,id',
            'id_members' => 'required|exists:members,id',
            'tgl_peminjaman' => 'required|date',
            'tgl_pengembalian' => 'nullable|date|after_or_equal:tgl_peminjaman',
        ]);

        Peminjaman::create([
            'id_buku' => $request->id_buku,
            'id_members' => $request->id_members,
            'tgl_peminjaman' => $request->tgl_peminjaman,
            'tgl_pengembalian' => $request->tgl_pengembalian,
        ]);

        return redirect()->route('peminjaman.index')->with('success', 'Data berhasil ditambahkan!');
    }

    public function edit($id)
    {
        $peminjaman = Peminjaman::findOrFail($id);
        $books = Book::all();
        $members = Member::all();
        return view('peminjaman.edit', compact('peminjaman', 'books', 'members'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'id_buku' => 'required|exists:books,id',
            'id_members' => 'required|exists:members,id',
            'tgl_peminjaman' => 'required|date',
            'tgl_pengembalian' => 'nullable|date|after_or_equal:tgl_peminjaman',
        ]);

        $peminjaman = Peminjaman::findOrFail($id);
        $peminjaman->update([
            'id_buku' => $request->id_buku,
            'id_members' => $request->id_members,
            'tgl_peminjaman' => $request->tgl_peminjaman,
            'tgl_pengembalian' => $request->tgl_pengembalian,
        ]);

        return redirect()->route('peminjaman.index')->with('success', 'Data berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $peminjaman = Peminjaman::findOrFail($id);
        $peminjaman->delete();

        return redirect()->route('peminjaman.index')->with('success', 'Data berhasil dihapus!');
    }
}
