@extends('layout.admin')

@section('form')

<title>Edit Recipe </title>
<style>
    .edit-container {
        max-width: 800px;
        margin: 50px auto;
        padding: 25px;
        background: #fff;
        border-radius: 15px;
        box-shadow: 0 8px 16px rgba(0,0,0,0.1);
        font-family: Arial, sans-serif;
    }

    .edit-container h1 {
        text-align: center;
        color: #243D67;
        margin-bottom: 25px;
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
    .form-group select,
    .form-group textarea {
        width: 100%;
        padding: 10px;
        border-radius: 6px;
        border: 1px solid #ccc;
        font-size: 14px;
        box-sizing: border-box;
    }

    .form-group textarea {
        resize: vertical;
        min-height: 80px;
    }

    .error {
        color: #dc3545;
        font-size: 13px;
        margin-top: 5px;
    }

    .buttons {
        display: flex;
        gap: 10px;
        justify-content: flex-start;
        margin-top: 20px;
    }

    .btn {
        padding: 10px 18px;
        border: none;
        border-radius: 6px;
        font-weight: bold;
        cursor: pointer;
        color: white;
        transition: all 0.2s;
        text-decoration: none;
        display: inline-block;
        text-align: center;
    }

    .btn-update { background: #28a745; }
    .btn-update:hover { background: #218838; }

    .btn-cancel { background: #6c757d; }
    .btn-cancel:hover { background: #5a6268; }

</style>

<div class="edit-container">
    <h1>Edit Recipe</h1>

    <form action="/Admin/{{ $recipe->id }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        
        <div class="form-group">
            <label for="name">Recipe Name</label>
            <input type="text" id="name" name="name" value="{{ old('name', $recipe->name) }}">
            @error('name')
                <div class="error">{{ $message }}</div>
            @enderror
        </div>

       
        <div class="form-group">
            <label for="type">Type</label>
            <select id="type" name="type">
                <option value="">-- Select Type --</option>
                <option value="food" {{ old('type', $recipe->type) == 'food' ? 'selected' : '' }}>Food</option>
                <option value="dessert" {{ old('type', $recipe->type) == 'dessert' ? 'selected' : '' }}>Dessert</option>
                <option value="juice" {{ old('type', $recipe->type) == 'juice' ? 'selected' : '' }}>Juice</option>
            </select>
            @error('type')
                <div class="error">{{ $message }}</div>
            @enderror
        </div>

       
        <div class="form-group">
            <label for="ingredients">Ingredients</label>
            <textarea id="ingredients" name="ingredients">{{ old('ingredients', $recipe->ingredients) }}</textarea>
            @error('ingredients')
                <div class="error">{{ $message }}</div>
            @enderror
        </div>


        <div class="form-group">
            <label for="steps">Steps</label>
            <textarea id="steps" name="steps">{{ old('steps', $recipe->steps) }}</textarea>
            @error('steps')
                <div class="error">{{ $message }}</div>
            @enderror
        </div>

        
        <div class="form-group">
            <label for="image">Image URL</label>
            <input type="url" id="image" name="image" value="{{ old('image', $recipe->image) }}">
            @error('image')
                <div class="error">{{ $message }}</div>
            @enderror
        </div>

       

        
        <div class="form-group">
            <label for="video">Video URL</label>
            <input type="url" id="video" name="video" value="{{ old('video', $recipe->video) }}">
            @error('video')
                <div class="error">{{ $message }}</div>
            @enderror
        </div>

       
        <div class="form-group buttons">
            <button type="submit" class="btn btn-update">Update Recipe</button>
         
        </div>

    </form>
</div>



@endsection
