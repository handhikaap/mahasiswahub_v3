<?php
namespace App\Http\Controllers;
use App\Models\Event;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class EventController extends Controller
{
    public function index()
    {
        $upcoming = Event::where('is_published',true)
            ->where('tanggal_mulai','>=',now())
            ->when(request('tipe'), fn($q,$t) => $q->where('tipe',$t))
            ->when(request('search'), fn($q,$s) => $q->where('judul','like',"%$s%")
                ->orWhere('penyelenggara','like',"%$s%"))
            ->orderBy('tanggal_mulai')->paginate(9,'*','upcoming_page');

        $past = Event::where('is_published',true)
            ->where('tanggal_mulai','<',now())
            ->orderByDesc('tanggal_mulai')->take(6)->get();

        return view('events.index', compact('upcoming','past'));
    }

    public function show(Event $event)
    {
        abort_if(!$event->is_published && !Auth::user()?->isAdmin(), 404);
        return view('events.show', compact('event'));
    }
}
