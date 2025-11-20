<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Association al amal</title>
    <link rel="icon" type="image/x-icon" href="/410911147_337654015684335_287555602970584103_n (2).jpg">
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
    <h2>Creeer Un Nouveau Post</h2>


    @if($errors->any())
        <div class="alert alert-danger" role="alert" style="margin-bottom:20px;">
            <strong>Veuillez corriger les erreurs suivantes :</strong>
            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('post.store') }}" method="post" enctype="multipart/form-data">
        @csrf
        <div class="form-group">
            <label for="title">Titre:</label>
            <input type="text" name="title" class="form-control" value="{{ old('title') }}" required>
        </div>

        <div class="form-group">
            <label for="description">Description:</label>
            <textarea name="description" class="form-control" rows="5" required>{{ old('description') }}</textarea>
        </div>

        <div class="form-group">
            <label for="main_image">Image principale :</label>
            <input type="file" name="main_image" class="form-control-file" accept=".jpg,.jpeg,.png,.gif,.webp">
            <small>Affichée sur la page d'accueil et dans la liste des actualités.</small>
        </div>

        <div class="form-group">
            <label for="images">Autres images (jusqu'à 5 fichiers) :</label>
            <input type="file" name="images[]" class="form-control-file" accept=".jpg,.jpeg,.png,.gif,.webp" multiple>
            <small>Ces images s'afficheront dans la galerie de l'actualité.</small>
        </div>
       
       <div class="form-group">
    <label for="video">Video</label>
    <input type="file" class="form-control-file" id="video" name="video">
    </div>

        <div class="form-group">
            <label for="post_date"> Date Du Post:</label>
            <input type="date" name="post_date" class="form-control" value="{{ old('post_date') }}" required>
        </div>

        <div class="form-group" style="margin-top:15px;">
            <input type="hidden" name="is_published" value="0">
            <label>
                <input type="checkbox" name="is_published" value="1" {{ old('is_published', 1) ? 'checked' : '' }}>
                Publier immédiatement
            </label>
        </div>

        <button type="submit" class="btn btn-primary">Créer un Post</button>
        <a href="{{ route('post.index') }}" class="btn btn-primary">back</a>
    </form>
</div>
</body>
</html>