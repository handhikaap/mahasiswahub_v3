<?php
use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\AdminEventController;
use App\Http\Controllers\Admin\AdminKategoriController;
use App\Http\Controllers\Admin\AdminKontakController;
use App\Http\Controllers\Admin\AdminLowonganController;
use App\Http\Controllers\Admin\AdminPostController;
use App\Http\Controllers\Admin\AdminTestimonialController;
use App\Http\Controllers\Admin\AdminUserController;
use App\Http\Controllers\BookmarkController;
use App\Http\Controllers\CommentController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\LikeController;
use App\Http\Controllers\LowonganController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\PortfolioController;
use App\Http\Controllers\PostDashboardController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\SearchController;
use App\Http\Controllers\TestimonialController;
use App\Models\Categori;
use App\Models\Post;
use App\Models\Testimonial;
use App\Models\User;
use Illuminate\Support\Facades\Route;

// ── Public ────────────────────────────────────────────────────────────────
Route::get('/', function () {
    return view('home', [
        'totalMahasiswa' => User::where('role','user')->count(),
        'totalMagang'    => User::where('status','Magang')->count(),
        'totalBekerja'   => User::where('status','Bekerja')->count(),
        'totalAlumni'    => User::where('status','Alumni')->count(),
        'latestPosts'    => Post::with('images')->withCount('likes')->latest()->take(6)->get(),
        'popularPosts'   => Post::withCount('likes')->orderByDesc('likes_count')->take(3)->get(),
        'mahasiswas'     => User::where('role','user')->latest()->take(6)->get(),
        'angkatans'      => Categori::withCount('posts')->get(),
        'testimonials'   => Testimonial::where('is_approved',true)->with('user')->latest()->take(6)->get(),
    ]);
})->name('home');

Route::get('/about', function () {
    return view('about', [
        'stats'        => [
            'mahasiswa' => User::where('role','user')->count(),
            'magang'    => User::where('status','Magang')->count(),
            'bekerja'   => User::where('status','Bekerja')->count(),
            'alumni'    => User::where('status','Alumni')->count(),
            'artikel'   => Post::count(),
        ],
        'angkatans'    => Categori::withCount('posts')->get(),
        'testimonials' => Testimonial::where('is_approved',true)->with('user')->latest()->take(4)->get(),
    ]);
});

Route::get('/contact', fn() => view('contact', ['title'=>'Hubungi Kami']));
Route::post('/contact', [ContactController::class,'store'])->name('contact.store');

// Search
Route::get('/search', [SearchController::class,'index'])->name('search');
Route::get('/search/autocomplete', [SearchController::class,'autocomplete'])->name('search.autocomplete');

// Mahasiswa
Route::get('/mahasiswa', function () {
    return view('mahasiswa', [
        'mahasiswas' => User::where('role','user')->filter(request(['search','status','angkatan']))->latest()->paginate(12)->withQueryString(),
        'angkatans'  => ['2019','2020','2021','2022','2023','2024'],
    ]);
})->name('mahasiswa.index');

Route::get('/mahasiswa/{user:username}', function (User $user) {
    $user->load(['posts.likes','posts.comments','portfolios']);
    return view('mahasiswa-detail', compact('user'));
})->name('mahasiswa.show');

// Artikel
Route::get('/artikel', function () {
    $sort  = request('sort','latest');
    $query = Post::with('images')->withCount('likes')->filter(request(['search','categori','author','tag']));
    $query = $sort === 'popular'
        ? $query->withCount('likes')->orderByDesc('likes_count')
        : $query->latest();
    return view('posts', [
        'posts'     => $query->paginate(9)->withQueryString(),
        'kategoris' => Categori::all(),
        'sort'      => $sort,
    ]);
})->name('posts.index');

// ⚠️ Single post HARUS pakai where() bukan route model binding {slug:slug}
// supaya tidak bentrok dengan route lain
Route::get('/artikel/{slug}', function (string $slug) {
    $p = Post::where('slug', $slug)->firstOrFail();
    $p->increment('views');
    $related = Post::where('categori_id', $p->categori_id)
        ->where('id', '!=', $p->id)
        ->latest()->take(3)->get();
    return view('post', compact('p', 'related'));
})->name('posts.show');

Route::get('/topik/{slug}', function (string $slug) {
    $categori = Categori::where('slug', $slug)->firstOrFail();
    return view('posts', [
        'posts'          => $categori->posts()->with('images')->withCount('likes')->paginate(9),
        'kategoris'      => Categori::all(),
        'filterKategori' => $categori,
        'sort'           => 'latest',
    ]);
});

Route::get('/tag/{slug}', function (string $slug) {
    $tag = \App\Models\Tag::where('slug', $slug)->firstOrFail();
    return view('posts', [
        'posts'     => $tag->posts()->with('images')->withCount('likes')->paginate(9),
        'kategoris' => Categori::all(),
        'filterTag' => $tag,
        'sort'      => 'latest',
    ]);
});

// Lowongan
Route::get('/lowongan', [LowonganController::class,'index'])->name('lowongan.index');
Route::get('/lowongan/{lowongan}', [LowonganController::class,'show'])->name('lowongan.show');



// Filter per Kampus
Route::get('/kampus/{kampus}', function (string $kampus) {
    $mahasiswas = \App\Models\User::where('role','user')
        ->where('kampus', $kampus)
        ->filter(request(['search','status','angkatan']))
        ->latest()->paginate(12)->withQueryString();
    $angkatans  = ['2019','2020','2021','2022','2023','2024'];
    $kampusList = \App\Models\User::where('role','user')->whereNotNull('kampus')->distinct()->pluck('kampus');
    return view('mahasiswa', compact('mahasiswas','angkatans','kampusList') + ['filterKampus' => $kampus]);
})->name('kampus.show');

// Event
Route::get('/event', [EventController::class,'index'])->name('event.index');
Route::get('/event/{event}', [EventController::class,'show'])->name('event.show');

// ── Auth Protected ────────────────────────────────────────────────────────
Route::middleware(['auth'])->group(function () {

    // Dashboard - URUTAN PENTING: spesifik dulu, wildcard belakang
    Route::get('/dashboard',                  [PostDashboardController::class,'index'])->name('dashboard');
    Route::get('/dashboard/create',           [PostDashboardController::class,'create'])->name('dashboard.create');
    Route::get('/dashboard/bookmarks',        [BookmarkController::class,'index'])->name('bookmarks');
    Route::post('/dashboard',                 [PostDashboardController::class,'store']);

    // Image delete - HARUS sebelum {post:slug}
    Route::delete('/dashboard/image/{image}', [PostDashboardController::class,'destroyImage'])->name('post.image.destroy');

    // Wildcard post routes - PALING BAWAH
    Route::get('/dashboard/{post:slug}/edit', [PostDashboardController::class,'edit']);
    Route::patch('/dashboard/{post:slug}',    [PostDashboardController::class,'update']);
    Route::delete('/dashboard/{post:slug}',   [PostDashboardController::class,'destroy']);
    Route::get('/dashboard/{post:slug}',      [PostDashboardController::class,'show']);

    // Notifikasi
    Route::get('/notifikasi',                     [NotificationController::class,'index'])->name('notifications');
    Route::get('/notifikasi/count',               [NotificationController::class,'count'])->name('notifications.count');
    Route::get('/notifikasi/{notification}/baca', [NotificationController::class,'markRead'])->name('notifications.read');

    // Like & Bookmark (AJAX)
    Route::post('/like/{post}',               [LikeController::class,'toggle'])->name('like.toggle');
    Route::post('/bookmark/{post}',           [BookmarkController::class,'toggle'])->name('bookmark.toggle');

    // Komentar
    Route::post('/artikel/{post}/komentar',   [CommentController::class,'store'])->name('comments.store');
    Route::delete('/komentar/{comment}',      [CommentController::class,'destroy'])->name('comments.destroy');

    // Lowongan
    Route::get('/lowongan/buat/form',         [LowonganController::class,'create'])->name('lowongan.create');
    Route::post('/lowongan',                  [LowonganController::class,'store'])->name('lowongan.store');
    Route::delete('/lowongan/{lowongan}',     [LowonganController::class,'destroy'])->name('lowongan.destroy');

    // Portfolio
    Route::post('/portfolio',                 [PortfolioController::class,'store'])->name('portfolio.store');
    Route::patch('/portfolio/{portfolio}',    [PortfolioController::class,'update'])->name('portfolio.update');
    Route::delete('/portfolio/{portfolio}',   [PortfolioController::class,'destroy'])->name('portfolio.destroy');

    // Testimoni
    Route::post('/testimoni',                 [TestimonialController::class,'store'])->name('testimoni.store');

    // Profile
    Route::get('/profile',                    [ProfileController::class,'edit'])->name('profile.edit');
    Route::patch('/profile',                  [ProfileController::class,'update'])->name('profile.update');
    Route::delete('/profile',                 [ProfileController::class,'destroy'])->name('profile.destroy');
    Route::post('/upload',                    [ProfileController::class,'upload']);
});

// ── Admin ─────────────────────────────────────────────────────────────────
Route::middleware(['auth','admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [AdminDashboardController::class,'index'])->name('dashboard');

    // Kategori
    Route::get('/kategori',              [AdminKategoriController::class,'index'])->name('kategori.index');
    Route::post('/kategori',             [AdminKategoriController::class,'store'])->name('kategori.store');
    Route::patch('/kategori/{kategori}', [AdminKategoriController::class,'update'])->name('kategori.update');
    Route::delete('/kategori/{kategori}',[AdminKategoriController::class,'destroy'])->name('kategori.destroy');

    // Users
    Route::get('/users',                        [AdminUserController::class,'index'])->name('users.index');
    Route::get('/users/{user}',                 [AdminUserController::class,'show'])->name('users.show');
    Route::get('/users/{user}/edit',            [AdminUserController::class,'edit'])->name('users.edit');
    Route::patch('/users/{user}',               [AdminUserController::class,'update'])->name('users.update');
    Route::delete('/users/{user}',              [AdminUserController::class,'destroy'])->name('users.destroy');
    Route::patch('/users/{user}/toggle-role',   [AdminUserController::class,'toggleRole'])->name('users.toggle-role');

    // Posts
    Route::get('/posts',         [AdminPostController::class,'index'])->name('posts.index');
    Route::delete('/posts/{post}',[AdminPostController::class,'destroy'])->name('posts.destroy');

    // Lowongan CRUD - spesifik dulu
    Route::get('/lowongan/tambah',              [AdminLowonganController::class,'create'])->name('lowongan.create');
    Route::post('/lowongan',                    [AdminLowonganController::class,'store'])->name('lowongan.store');
    Route::get('/lowongan',                     [AdminLowonganController::class,'index'])->name('lowongan.index');
    Route::get('/lowongan/{lowongan}/edit',     [AdminLowonganController::class,'edit'])->name('lowongan.edit');
    Route::patch('/lowongan/{lowongan}',        [AdminLowonganController::class,'update'])->name('lowongan.update');
    Route::patch('/lowongan/{lowongan}/toggle', [AdminLowonganController::class,'toggle'])->name('lowongan.toggle');
    Route::delete('/lowongan/{lowongan}',       [AdminLowonganController::class,'destroy'])->name('lowongan.destroy');

    // Testimoni CRUD - spesifik dulu
    Route::get('/testimoni/tambah',                  [AdminTestimonialController::class,'create'])->name('testimoni.create');
    Route::post('/testimoni',                        [AdminTestimonialController::class,'store'])->name('testimoni.store');
    Route::get('/testimoni',                         [AdminTestimonialController::class,'index'])->name('testimoni.index');
    Route::get('/testimoni/{testimonial}/edit',      [AdminTestimonialController::class,'edit'])->name('testimoni.edit');
    Route::patch('/testimoni/{testimonial}',         [AdminTestimonialController::class,'update'])->name('testimoni.update');
    Route::patch('/testimoni/{testimonial}/approve', [AdminTestimonialController::class,'approve'])->name('testimoni.approve');
    Route::delete('/testimoni/{testimonial}',        [AdminTestimonialController::class,'destroy'])->name('testimoni.destroy');


    // Events CRUD - spesifik dulu
    Route::get('/events/tambah',          [AdminEventController::class,'create'])->name('events.create');
    Route::post('/events',                [AdminEventController::class,'store'])->name('events.store');
    Route::get('/events',                 [AdminEventController::class,'index'])->name('events.index');
    Route::get('/events/{event}/edit',    [AdminEventController::class,'edit'])->name('events.edit');
    Route::patch('/events/{event}',       [AdminEventController::class,'update'])->name('events.update');
    Route::patch('/events/{event}/toggle',[AdminEventController::class,'toggle'])->name('events.toggle');
    Route::delete('/events/{event}',      [AdminEventController::class,'destroy'])->name('events.destroy');

    // Kontak
    Route::get('/kontak',            [AdminKontakController::class,'index'])->name('kontak.index');
    Route::get('/kontak/{contact}',  [AdminKontakController::class,'show'])->name('kontak.show');
    Route::delete('/kontak/{contact}',[AdminKontakController::class,'destroy'])->name('kontak.destroy');
});

require __DIR__.'/auth.php';
