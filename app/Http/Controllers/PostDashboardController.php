<?php
namespace App\Http\Controllers;
use App\Models\Post;
use App\Models\PostImage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class PostDashboardController extends Controller
{
    public function index()
    {
        $posts = Post::with(['images','categori'])
            ->withCount(['likes','comments'])
            ->where('author_id', Auth::id())
            ->when(request('keywoard'), fn($q,$s) => $q->where('title','like',"%$s%"))
            ->latest()->paginate(10)->withQueryString();
        return view('dashboard.index', compact('posts'));
    }

    public function create() { return view('dashboard.create'); }

    public function store(Request $request)
    {
        $request->validate([
            'title'       => 'required|min:4|max:255|unique:posts,title',
            'categori_id' => 'required',
            'body'        => 'required|min:20',
            'cover_image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'gallery.*'   => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $data = [
            'title'       => $request->title,
            'author_id'   => Auth::id(),
            'categori_id' => $request->categori_id,
            'body'        => $request->body,
            'slug'        => Str::slug($request->title).'-'.Str::random(5),
        ];

        if ($request->hasFile('cover_image')) {
            $data['cover_image'] = 'storage/'.$request->file('cover_image')->store('covers','public');
        }

        $post = Post::create($data);

        if ($request->hasFile('gallery')) {
            foreach ($request->file('gallery') as $i => $img) {
                PostImage::create([
                    'post_id'    => $post->id,
                    'image_path' => 'storage/'.$img->store('gallery','public'),
                    'caption'    => $request->captions[$i] ?? null,
                    'order'      => $i,
                ]);
            }
        }

        return redirect('/dashboard')->with('success','Artikel berhasil dipublikasikan! 🎉');
    }

    public function show(Post $post)
    {
        $post->load(['images','comments.user','tags']);
        return view('dashboard.show', compact('post'));
    }

    public function edit(Post $post)
    {
        $post->load('images');
        return view('dashboard.edit', compact('post'));
    }

    public function update(Request $request, Post $post)
    {
        $request->validate([
            'title'       => 'required|min:4|max:255|unique:posts,title,'.$post->id,
            'categori_id' => 'required',
            'body'        => 'required|min:20',
            'cover_image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'gallery.*'   => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $data = [
            'title'       => $request->title,
            'categori_id' => $request->categori_id,
            'body'        => $request->body,
            'slug'        => Str::slug($request->title).'-'.Str::random(5),
        ];

        if ($request->hasFile('cover_image')) {
            if ($post->cover_image) Storage::disk('public')->delete(str_replace('storage/','',$post->cover_image));
            $data['cover_image'] = 'storage/'.$request->file('cover_image')->store('covers','public');
        }

        $post->update($data);

        if ($request->hasFile('gallery')) {
            foreach ($request->file('gallery') as $i => $img) {
                PostImage::create([
                    'post_id'    => $post->id,
                    'image_path' => 'storage/'.$img->store('gallery','public'),
                    'caption'    => $request->captions[$i] ?? null,
                    'order'      => $post->images()->count() + $i,
                ]);
            }
        }

        return redirect('/dashboard')->with('success','Artikel berhasil diperbarui! ✅');
    }

    public function destroy(Post $post)
    {
        if ($post->cover_image) Storage::disk('public')->delete(str_replace('storage/','',$post->cover_image));
        foreach ($post->images as $img) {
            Storage::disk('public')->delete(str_replace('storage/','',$img->image_path));
        }
        $post->delete();
        return redirect('/dashboard')->with('success','Artikel berhasil dihapus.');
    }

    public function destroyImage(PostImage $image)
    {
        Storage::disk('public')->delete(str_replace('storage/','',$image->image_path));
        $image->delete();
        return back()->with('success','Gambar dihapus.');
    }
}
