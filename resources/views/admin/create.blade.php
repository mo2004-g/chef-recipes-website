@extends('layout.admin')
@section('form')


<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Create Recipe</title>
  <style>
    body {
      display: flex;
      height: 100vh;
      margin: 0;
      font-family: Arial, sans-serif;
      background: #EFE4DC;
    }

    
    .main {
      flex: 1;
      padding: 40px;
    }

    .main h1 {
      margin-bottom: 20px;
      color: #243D67;
      font-size: 28px;
      font-weight: bold;
    }

    .form-container {
      background: white;
      padding: 25px;
      border-radius: 10px;
      max-width: 600px;
      margin: auto;
      box-shadow: 0 0 10px rgba(0,0,0,0.1);
    }

    .form-group {
      margin-bottom: 15px;
    }

    .form-group label {
      display: block;
      font-weight: bold;
      margin-bottom: 6px;
      color: #243D67;
    }

    .form-group input,
    .form-group textarea,
    .form-group select {
      width: 100%;
      padding: 10px;
      border-radius: 6px;
      border: 1px solid #ccc;
      font-size: 14px;
    }

    .form-group textarea {
      resize: vertical;
      min-height: 80px;
    }

    /* Error messages */
    .error-message {
      color: #dc3545;
      font-size: 13px;
      margin-top: 4px;
    }

    /* Buttons */
    .btn {
      padding: 10px 18px;
      border: none;
      border-radius: 6px;
      cursor: pointer;
      font-weight: bold;
      color: white;
      margin-right: 10px;
      transition: transform 0.2s;
    }

    .btn:hover {
      transform: scale(1.05);
    }

    .btn-create { background: #28a745; }
    .btn-create:hover { background: #218838; }

    .btn-cancel { background: #6c757d; }
    .btn-cancel:hover { background: #5a6268; }
  </style>
</head>
<body>

  <div class="main">
    <h1>Create Recipe</h1>
    <div class="form-container">
      <form action="/Admin" method="POST" enctype="multipart/form-data">
        @csrf
        
        <div class="form-group">
          <label for="name">Recipe Name</label>
          <input type="text" id="name" name="name" value="{{ old('name') }}" required>
          @error('name')
            <div class="error-message">{{ $message }}</div>
          @enderror
        </div>

        <div class="form-group">
          <label for="type">Type</label>
          <select id="type" name="type" required>
            <option value="">-- Select Type --</option>
            <option value="food" {{ old('type') == 'food' ? 'selected' : '' }}>Food</option>
            <option value="dessert" {{ old('type') == 'dessert' ? 'selected' : '' }}>Dessert</option>
            <option value="juice" {{ old('type') == 'juice' ? 'selected' : '' }}>Juice</option>
          </select>
          @error('type')
            <div class="error-message">{{ $message }}</div>
          @enderror
        </div>

        <div class="form-group">
          <label for="ingredients">Ingredients</label>
          <textarea id="ingredients" name="ingredients" required>{{ old('ingredients') }}</textarea>
          @error('ingredients')
            <div class="error-message">{{ $message }}</div>
          @enderror
        </div>

        <div class="form-group">
          <label for="steps">Steps</label>
          <textarea id="steps" name="steps" required>{{ old('steps') }}</textarea>
          @error('steps')
            <div class="error-message">{{ $message }}</div>
          @enderror
        </div>

        
        <div class="form-group">
          <label for="image">Image URL </label>
          <input type="url" id="image" name="image" value="{{ old('image') }}">
          @error('image')
            <div class="error-message">{{ $message }}</div>
          @enderror
        </div>

       

        <div class="form-group">
          <label for="video">Video URL</label>
          <input type="url" id="video" name="video" value="{{ old('video') }}">
          @error('video')
            <div class="error-message">{{ $message }}</div>
          @enderror
        </div>

        <button type="submit" class="btn btn-create">✅ Create</button>
       
      </form>
    </div>
  </div>

</body>
</html>


@endsection