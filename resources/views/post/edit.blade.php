<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Edit Post</title>
    <link rel="icon" type="image/x-icon" href="/path/to/favicon.ico">
    <style>
        body {
          background-color: #F0F0F0;
          font-family: Arial, sans-serif;
        }
      
        h1 {
          color: #008800;
          text-align: center;
        }
      
        form {
          width: 50%;
          margin: auto;
          border: 1px solid #C0C0C0;
          padding: 20px;
          box-shadow: 2px 2px 5px #C0C0C0;
        }
      
        label {
          display: block;
          margin-bottom: 10px;
        }
      
        input, textarea {
          width: 100%;
          border: 1px solid #C0C0C0;
          padding: 5px;
        }
      
        input[type="date"] {
          width: 20%;
        }
      
        input[type="file"] {
          border: none;
        }
      
        .error {
          color: #C90111;
          font-weight: bold;
        }
      
        button {
          background-color: #008800;
          color: white;
          border: none;
          padding: 10px 20px;
          margin-top: 10px;
          cursor: pointer;
        }
        a{
            text-decoration: none;
            background-color: #C90111;
          color: white;
          border: none;
          padding: 10px 20px;
          margin-top: 10px;
          cursor: pointer;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>Edit Post</h2>

        @if(session('success'))
            <div class="alert alert-success" role="alert">
                {{ session('success') }}
            </div>
        @endif

        <form action="{{ route('post.update', $post->id) }}" method="post" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            <div class="form-group">
                <label for="title">Title:</label>
                <input type="text" name="title" class="form-control" value="{{ $post->title }}" required>
            </div>

            <div class="form-group">
                <label for="description">Description:</label>
                <textarea name="description" class="form-control" rows="5" required>{{ $post->description }}</textarea>
            </div>

        <div class="form-group">
            <label for="main_image">Image principale :</label>
            <input type="file" name="main_image" class="form-control-file" accept=".jpg,.jpeg,.png,.gif,.webp">
            <small>Importer un nouveau fichier remplacera l'image principale actuelle.</small>
            @if(!empty($post->image))
                <div style="margin-top:10px;">
                    <strong>Image principale actuelle :</strong><br>
                    <img src="{{ asset('storage/' . $post->image) }}" alt="{{ $post->title }}" style="max-width: 200px; border:1px solid #ddd; padding:4px; border-radius:6px;">
                </div>
            @endif
        </div>

            <div class="form-group">
            <label for="images">Autres images (jusqu'à 5 fichiers) :</label>
                <input type="file" name="images[]" class="form-control-file" accept=".jpg,.jpeg,.png,.gif,.webp" multiple>
                <small>Ajouter de nouvelles images remplacera les images existantes.</small>
                @php
                    $currentImages = array_values(array_filter([
                        $post->image,
                        $post->image1,
                        $post->image2,
                        $post->image3,
                        $post->image4,
                        $post->image5,
                    ]));
                @endphp
                @if(!empty($currentImages))
                    <div style="margin-top:10px;">
                        <strong>Images actuelles :</strong>
                        <div style="display:flex; gap:10px; flex-wrap:wrap; margin-top:8px;">
                            @foreach($currentImages as $img)
                                <img src="{{ asset('storage/' . $img) }}" alt="Image actuelle" style="max-width: 120px; border:1px solid #ddd; padding:4px; border-radius:6px;">
                            @endforeach
                        </div>
                    </div>
                @endif
            </div>
            <div class="form-group">
    <label for="video">Video:</label>
    <input type="file" name="video" class="form-control-file" accept="video/mp4,video/quicktime">
    @if($post->video)
        <div class="mt-2">
            <p>Current video:</p>
            <video width="320" height="240" controls>
                <source src="{{ asset('storage/' . $post->video) }}" type="video/mp4">
                
            </video>
        </div>
    @endif
</div>

            <div class="form-group">
                <label for="post_date">Post Date:</label>
                <input type="date" name="post_date" class="form-control" value="{{ $post->post_date }}" required>
            </div>

            <div class="form-group" style="margin-top:15px;">
                <input type="hidden" name="is_published" value="0">
                <label>
                    <input type="checkbox" name="is_published" value="1" {{ $post->is_published ? 'checked' : '' }}>
                    Publier (visible sur le site)
                </label>
            </div>

            <button type="submit" class="btn btn-primary">Update Post</button>
            <a href="{{ route('post.index') }}" class="btn btn-primary">Back</a>
        </form>
    </div>
</body>
</html>
