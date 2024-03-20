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
    <h2>Create a New Post</h2>


    @if(session('success'))
        <div class="alert alert-success" role="alert">
            {{ session('success') }}
        </div>
    @endif

    <form action="{{ route('post.store') }}" method="post" enctype="multipart/form-data">
        @csrf
        <div class="form-group">
            <label for="title">Title:</label>
            <input type="text" name="title" class="form-control" required>
        </div>

        <div class="form-group">
            <label for="description">Description:</label>
            <textarea name="description" class="form-control" rows="5" required></textarea>
        </div>

        <div class="form-group">
            <label for="image">Image:</label>
            <input type="file" name="image" class="form-control-file">
        </div>
       

        <div class="form-group">
            <label for="post_date">Post Date:</label>
            <input type="date" name="post_date" class="form-control" required>
        </div>

        <button type="submit" class="btn btn-primary">Créer un Post</button>
        <a href="{{ route('post.index') }}" class="btn btn-primary">back</a>
    </form>
</div>
</body>
</html>