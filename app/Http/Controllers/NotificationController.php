<?php
namespace App\Http\Controllers;
use App\Models\NotificationCustom;
use Illuminate\Support\Facades\Auth;

class NotificationController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        if (request('json') || request()->header('X-Requested-With') === 'XMLHttpRequest') {
            $notifs = $user->notifications_custom()->take(10)->get();
            $user->notifications_custom()->where('is_read',false)->update(['is_read'=>true]);
            return response()->json(['data' => $notifs]);
        }

        $notifications = $user->notifications_custom()->paginate(20);
        $user->notifications_custom()->where('is_read',false)->update(['is_read'=>true]);
        return view('dashboard.notifications', compact('notifications'));
    }

    public function markRead(NotificationCustom $notification)
    {
        if ($notification->user_id === Auth::id()) {
            $notification->update(['is_read' => true]);
        }
        return redirect($notification->url ?? '/dashboard');
    }

    public function count()
    {
        if (!Auth::check()) {
            return response()->json(['count' => 0]);
        }
        return response()->json(['count' => Auth::user()->unreadNotificationsCount()]);
    }
}
