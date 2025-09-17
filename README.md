# 📌 Laravel Post Upload with Image Resizing & Thumbnail

This demo shows how to create a simple blog post system in Laravel with
**featured image upload**, including **original image**, **thumbnail**,
and **resized version** using [Intervention
Image](https://github.com/Intervention/image-laravel).

------------------------------------------------------------------------

## ⚡ Installation

1.  Install Intervention Image for Laravel:

``` bash
composer require intervention/image-laravel
```

2.  Publish the config:

``` bash
php artisan vendor:publish --provider="Intervention\Image\Laravel\ServiceProvider"
```

------------------------------------------------------------------------

## 📂 File Structure

    resources/views/back/pages/add-post.blade.php   # Post form with preview
    app/Http/Controllers/PostController.php         # Controller with upload logic
    public/images/posts/                            # Original uploads
    public/images/posts/thumbs/                     # Thumbnails (250x250)
    public/images/posts/resized/                    # Resized images (512x320)

------------------------------------------------------------------------

## 🖼️ Example Blade File (`add-post.blade.php`)

``` blade
<form action="{{ route('admin.create_post') }}" method="POST" enctype="multipart/form-data" id="addPostForm">
    @csrf
    <input type="text" name="title" placeholder="Title">
    <textarea name="content"></textarea>
    <input type="file" name="featured_image" id="featured_image">
    <button type="submit">Create Post</button>
</form>

<img id="featured_image_preview" style="max-width:250px; display:none;">

<script>
document.getElementById('featured_image').addEventListener('change', function(event) {
    let file = event.target.files[0];
    let preview = document.getElementById('featured_image_preview');
    if (file) {
        let reader = new FileReader();
        reader.onload = e => {
            preview.src = e.target.result;
            preview.style.display = 'block';
        }
        reader.readAsDataURL(file);
    }
});
</script>
```

------------------------------------------------------------------------

## 📝 Example Controller (`PostController.php`)

``` php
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
```

------------------------------------------------------------------------

## ✅ Supported Formats

-   JPG\
-   JPEG\
-   PNG\
-   WEBP

------------------------------------------------------------------------

## 🚀 Usage

-   Upload an image as a featured image.\
-   The system will store:
    -   **Original** → `/images/posts/`\
    -   **Thumbnail (250x250)** → `/images/posts/thumbs/`\
    -   **Resized (512x320)** → `/images/posts/resized/`
