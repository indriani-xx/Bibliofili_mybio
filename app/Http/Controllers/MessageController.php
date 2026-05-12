<?php
// app/Http/Controllers/MessageController.php

namespace App\Http\Controllers;

use App\Models\Message;
use Illuminate\Http\Request;

class MessageController extends Controller
{
    // Menampilkan halaman home dengan messages
    public function home()
    {
        $messages = Message::latest()->take(3)->get();
        return view('welcome', compact('messages'));
    }

    public function index()
{
    $messages = Message::latest()->get();
    return view('guestbook.index', compact('messages'));
}

    // Menyimpan message baru
    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'isi_pesan' => 'required|string'
        ]);

        Message::create([
            'nama' => $request->nama,
            'isi_pesan' => $request->isi_pesan
        ]);

        return redirect()->route('guestbook.index')
                         ->with('success', 'Pesan berhasil ditambahkan!');
    }

        public function destroy($id)
    {
        $message = Message::findOrFail($id);
        $message->delete();
        
        return redirect()->route('guestbook.index')
                        ->with('success', 'Pesan berhasil dihapus!');
    }

    public function edit($id)
    {
        $message = Message::findOrFail($id);
        return view('guestbook.edit', compact('message'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'isi_pesan' => 'required|string'
        ]);

        $message = Message::findOrFail($id);
        $message->update($request->all()); 

        return redirect()->route('guestbook.index')
                         ->with('success', 'Pesan berhasil diperbarui!');
    }
}