<?php 
use Intervention\Image\Laravel\Facades\Image;
use Illuminate\Support\Facades\File;

public function createPost(Request $request)
{
    $request->validate([
        'title' => 'required|unique:posts,title',
        'content' => 'required',
        'category' => 'required|exists:categories,id',
        'featured_image' => 'required|image|mimes:jpg,jpeg,png,webp|max:2048',
    ]);

    if ($request->hasFile('featured_image')) {
        $path = public_path('images/posts/');
        $thumb_path = public_path('images/posts/thumbs/');
        $resized_path = public_path('images/posts/resized/');

        $file = $request->file('featured_image');
        $new_filename = uniqid().'_'.$file->getClientOriginalName();

        if (!File::isDirectory($path)) File::makeDirectory($path, 0777, true);
        if (!File::isDirectory($thumb_path)) File::makeDirectory($thumb_path, 0777, true);
        if (!File::isDirectory($resized_path)) File::makeDirectory($resized_path, 0777, true);

        $file->move($path, $new_filename);

        // Thumbnail
        Image::read($path.$new_filename)
            ->cover(250, 250)
            ->save($thumb_path.'thumb_'.$new_filename);

        // Resized
        Image::read($path.$new_filename)
            ->cover(512, 320)
            ->save($resized_path.'resized_'.$new_filename);

        // Save DB (example)
        $post = new Post();
        $post->title = $request->title;
        $post->content = $request->content;
        $post->featured_image = $new_filename;
        $post->save();

        return response()->json(['status' => 1, 'msg' => 'Post created successfully']);
    }
}

?>