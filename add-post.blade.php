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
