<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\PostComment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class PostController extends Controller
{
    public function index()
    {
        $posts = Post::orderBy('post_date', 'desc')
            ->when(!Auth::check(), fn ($query) => $query->published())
            ->get();
        return view('post.index', compact('posts'));
    }

    public function create()
    {
        return view('post.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'main_image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            'images' => 'nullable|array',
            'images.*' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            'video' => 'nullable|mimetypes:video/mp4,video/quicktime|max:20480', // 20MB max
            'post_date' => 'required|date',
            'is_published' => 'nullable|boolean',
        ], [
            'title.required' => 'Le titre est obligatoire.',
            'description.required' => 'La description est obligatoire.',
            'post_date.required' => 'La date du post est obligatoire.',
            'post_date.date' => 'La date du post doit être une date valide.',
            'main_image.image' => 'L\'image principale doit être une image valide.',
            'main_image.mimes' => 'L\'image principale doit être au format jpeg, jpg, png, gif ou webp.',
            'main_image.max' => 'L\'image principale ne doit pas dépasser 2 Mo.',
            'images.array' => 'Vous pouvez envoyer jusqu\'à 5 images supplémentaires.',
            'images.*.image' => 'Chaque fichier doit être une image valide.',
            'images.*.mimes' => 'Chaque image doit être au format jpeg, jpg, png, gif ou webp.',
            'images.*.max' => 'Chaque image ne doit pas dépasser 2 Mo.',
            'video.mimetypes' => 'La vidéo doit être au format MP4 ou QuickTime.',
            'video.max' => 'La vidéo ne doit pas dépasser 20 Mo.',
        ]);

        $uploadedImages = array_values(array_filter($request->file('images', [])));
        if (count($uploadedImages) > 5) {
            return back()
                ->withErrors(['images' => 'Vous pouvez télécharger au maximum 5 images supplémentaires.'])
                ->withInput();
        }

        $data = $request->only([
            'title',
            'description',
            'post_date',
        ]);

        $primaryImagePath = null;
        if ($request->hasFile('main_image')) {
            $primaryImagePath = $request->file('main_image')->store('images', 'public');
        }

        if ($request->hasFile('video')) {
            $data['video'] = $request->file('video')->store('videos', 'public');
        }

        $storedImages = [];
        foreach (array_slice($uploadedImages, 0, 5) as $file) {
            $storedImages[] = $file->store('images', 'public');
        }

        if (!$primaryImagePath && !empty($storedImages)) {
            $primaryImagePath = array_shift($storedImages);
        }

        $storedImages = array_values($storedImages);
        $additionalSlots = array_pad($storedImages, 5, null);

        $data['is_published'] = $request->boolean('is_published', true);
        $data['views_count'] = 0;
        $data['image'] = $primaryImagePath;
        $data['image1'] = $additionalSlots[0];
        $data['image2'] = $additionalSlots[1];
        $data['image3'] = $additionalSlots[2];
        $data['image4'] = $additionalSlots[3];
        $data['image5'] = $additionalSlots[4];

        Post::create($data);

        return redirect()->route('post.index')->with('success', 'Post created successfully.');
    }

    public function show(Post $post)
    {
        $isPublishedRaw = $post->getRawOriginal('is_published');

        if ($isPublishedRaw === 0 && !Auth::check()) {
            abort(404);
        }

        if (!Auth::check()) {
            $post->increment('views_count');
        }

        return view('post.show', compact('post'));
    }

    public function edit($id)
    {
        $post = Post::findOrFail($id);
        return view('post.edit', compact('post'));
    }

    public function update(Request $request, Post $post)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'main_image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            'images' => 'nullable|array',
            'images.*' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            'video' => 'nullable|mimetypes:video/mp4,video/quicktime|max:20480', // 20MB max
            'post_date' => 'required|date',
            'is_published' => 'nullable|boolean',
        ], [
            'title.required' => 'Le titre est obligatoire.',
            'description.required' => 'La description est obligatoire.',
            'post_date.required' => 'La date du post est obligatoire.',
            'post_date.date' => 'La date du post doit être une date valide.',
            'main_image.image' => 'L\'image principale doit être une image valide.',
            'main_image.mimes' => 'L\'image principale doit être au format jpeg, jpg, png, gif ou webp.',
            'main_image.max' => 'L\'image principale ne doit pas dépasser 2 Mo.',
            'images.array' => 'Vous pouvez envoyer jusqu\'à 5 images supplémentaires.',
            'images.*.image' => 'Chaque fichier doit être une image valide.',
            'images.*.mimes' => 'Chaque image doit être au format jpeg, jpg, png, gif ou webp.',
            'images.*.max' => 'Chaque image ne doit pas dépasser 2 Mo.',
            'video.mimetypes' => 'La vidéo doit être au format MP4 ou QuickTime.',
            'video.max' => 'La vidéo ne doit pas dépasser 20 Mo.',
        ]);

        $uploadedImages = array_values(array_filter($request->file('images', [])));
        if (count($uploadedImages) > 5) {
            return back()
                ->withErrors(['images' => 'Vous pouvez télécharger au maximum 5 images supplémentaires.'])
                ->withInput();
        }

        $data = $request->only([
            'title',
            'description',
            'post_date',
        ]);

        $primaryImagePath = $post->image;
        if ($request->hasFile('main_image')) {
            if ($post->image) {
                Storage::disk('public')->delete($post->image);
            }
            $primaryImagePath = $request->file('main_image')->store('images', 'public');
        }

        if ($request->hasFile('video')) {
            if ($post->video) {
                Storage::disk('public')->delete($post->video);
            }
            $data['video'] = $request->file('video')->store('videos', 'public');
        }

        if (!empty($uploadedImages)) {
            $existingAdditional = [
                $post->image1,
                $post->image2,
                $post->image3,
                $post->image4,
                $post->image5,
            ];

            foreach ($existingAdditional as $path) {
                if ($path) {
                    Storage::disk('public')->delete($path);
                }
            }

            $storedImages = [];
            foreach (array_slice($uploadedImages, 0, 5) as $file) {
                $storedImages[] = $file->store('images', 'public');
            }
        } else {
            $storedImages = array_values(array_filter([
                $post->image1,
                $post->image2,
                $post->image3,
                $post->image4,
                $post->image5,
            ]));
        }

        if (!$primaryImagePath && !empty($storedImages)) {
            $primaryImagePath = array_shift($storedImages);
        }

        $storedImages = array_values($storedImages);
        $additionalSlots = array_pad($storedImages, 5, null);

        $data['is_published'] = $request->boolean('is_published', $post->is_published);
        $data['image'] = $primaryImagePath;
        $data['image1'] = $additionalSlots[0];
        $data['image2'] = $additionalSlots[1];
        $data['image3'] = $additionalSlots[2];
        $data['image4'] = $additionalSlots[3];
        $data['image5'] = $additionalSlots[4];

        $post->update($data);

        return redirect()->route('post.index')->with('success', 'Post updated successfully.');
    }

    public function destroy($id)
    {
        $post = Post::findOrFail($id);
        
        $imagesToDelete = [
            $post->image,
            $post->image1,
            $post->image2,
            $post->image3,
            $post->image4,
            $post->image5,
        ];

        foreach ($imagesToDelete as $path) {
            if ($path) {
                Storage::disk('public')->delete($path);
            }
        }

        if ($post->video) {
            Storage::disk('public')->delete($post->video);
        }
        
        $post->delete();

        return redirect()->route('post.index')->with('success', 'Post deleted successfully.');
    }

    public function showCommentForm($postId)
    {
        $post = Post::findOrFail($postId);
        return view('posts.comment_form', compact('post'));
    }

    public function submitComment(Request $request, $postId)
    {
        $request->validate([
            'username' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'comment' => 'required|string',
        ]);

        $postComment = new PostComment([
            'username' => $request->input('username'),
            'email' => $request->input('email'),
            'comment' => $request->input('comment'),
        ]);
        $postComment->date = now();
        
        $post = Post::findOrFail($postId);
        $post->comments()->save($postComment);

        return redirect()->route('posts.show', $postId)->with('success', 'Comment added successfully.');
    }
    public function __construct()
{
    $this->middleware('auth')->except('submitComment','showCommentForm','show','index');
}
}