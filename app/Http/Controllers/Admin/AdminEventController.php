<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\Event;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class AdminEventController extends Controller
{
    public function index()
    {
        $events = Event::with('user')
            ->when(request('search'), fn($q,$s) => $q->where('judul','like',"%$s%"))
            ->when(request('tipe'), fn($q,$t) => $q->where('tipe',$t))
            ->latest()->paginate(15);
        return view('admin.events.index', compact('events'));
    }

    public function create()
    {
        return view('admin.events.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'judul'          => 'required|min:5|max:200',
            'deskripsi'      => 'required|min:20',
            'tipe'           => 'required|in:Seminar,Webinar,Lomba,Workshop,Pameran,Lainnya',
            'tanggal_mulai'  => 'required|date',
            'tanggal_selesai'=> 'nullable|date|after_or_equal:tanggal_mulai',
            'lokasi'         => 'nullable|max:200',
            'penyelenggara'  => 'nullable|max:150',
            'link_daftar'    => 'nullable|url|max:255',
            'poster'         => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $data = $request->except('poster');
        $data['user_id']      = Auth::id();
        $data['is_published'] = $request->boolean('is_published');

        if ($request->hasFile('poster')) {
            $data['poster'] = 'storage/' . $request->file('poster')->store('events','public');
        }

        Event::create($data);
        return redirect('/admin/events')->with('success','Event berhasil ditambahkan!');
    }

    public function edit(Event $event)
    {
        return view('admin.events.edit', compact('event'));
    }

    public function update(Request $request, Event $event)
    {
        $request->validate([
            'judul'          => 'required|min:5|max:200',
            'deskripsi'      => 'required|min:20',
            'tipe'           => 'required|in:Seminar,Webinar,Lomba,Workshop,Pameran,Lainnya',
            'tanggal_mulai'  => 'required|date',
            'tanggal_selesai'=> 'nullable|date|after_or_equal:tanggal_mulai',
            'lokasi'         => 'nullable|max:200',
            'penyelenggara'  => 'nullable|max:150',
            'link_daftar'    => 'nullable|url|max:255',
            'poster'         => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $data = $request->except('poster');
        $data['is_published'] = $request->boolean('is_published');

        if ($request->hasFile('poster')) {
            if ($event->poster) Storage::disk('public')->delete(str_replace('storage/','',$event->poster));
            $data['poster'] = 'storage/' . $request->file('poster')->store('events','public');
        }

        $event->update($data);
        return redirect('/admin/events')->with('success','Event berhasil diperbarui!');
    }

    public function toggle(Event $event)
    {
        $event->update(['is_published' => !$event->is_published]);
        return back()->with('success', $event->is_published ? 'Event dipublikasikan!' : 'Event disembunyikan!');
    }

    public function destroy(Event $event)
    {
        if ($event->poster) Storage::disk('public')->delete(str_replace('storage/','',$event->poster));
        $event->delete();
        return back()->with('success','Event dihapus!');
    }
}
