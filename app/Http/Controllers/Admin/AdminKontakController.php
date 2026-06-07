<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\Contact;

class AdminKontakController extends Controller
{
    public function index()
    {
        $kontaks = Contact::latest()->paginate(20);
        return view('admin.kontak.index', compact('kontaks'));
    }

    public function show(Contact $contact)
    {
        $contact->update(['is_read' => true]);
        return view('admin.kontak.show', compact('contact'));
    }

    public function destroy(Contact $contact)
    {
        $contact->delete();
        return back()->with('success', 'Pesan dihapus!');
    }
}
