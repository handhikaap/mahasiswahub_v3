<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\Categori;
use App\Models\Comment;
use App\Models\Contact;
use App\Models\Event;
use App\Models\Lowongan;
use App\Models\Post;
use App\Models\Testimonial;
use App\Models\User;

class AdminDashboardController extends Controller
{
    public function index()
    {
        return view('admin.dashboard', [
            'stats' => [
                'users'         => User::count(),
                'mahasiswa'     => User::where('role','user')->count(),
                'admin'         => User::where('role','admin')->count(),
                'magang'        => User::where('status','Magang')->count(),
                'bekerja'       => User::where('status','Bekerja')->count(),
                'alumni'        => User::where('status','Alumni')->count(),
                'posts'         => Post::count(),
                'comments'      => Comment::count(),
                'lowongan'      => Lowongan::where('is_active',true)->count(),
                'events'        => Event::where('is_published',true)->count(),
                'kontak'        => Contact::where('is_read',false)->count(),
                'testi_pending' => Testimonial::where('is_approved',false)->count(),
                'kategoris'     => Categori::count(),
            ],
            'latestUsers'  => User::latest()->take(5)->get(),
            'latestPosts'  => Post::with('author','categori')->latest()->take(5)->get(),
            'latestKontak' => Contact::latest()->take(5)->get(),
        ]);
    }
}
