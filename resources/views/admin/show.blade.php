@extends('layout.admin')

@section('form')

<style>
    .recipe-container {
        max-width: 900px;
        margin: 50px auto;
        padding: 25px;
        background: #fff;
        border-radius: 15px;
        box-shadow: 0 8px 16px rgba(0,0,0,0.1);
        font-family: Arial, sans-serif;
    }

    .recipe-container h1 {
        color: #243D67;
        text-align: center;
        margin-bottom: 20px;
    }

    .recipe-image {
        text-align: center;
        margin-bottom: 20px;
    }

    .recipe-image img {
        max-width: 100%;
        max-height: 400px;
        border-radius: 15px;
        object-fit: cover;
    }

    .recipe-details {
        margin-bottom: 20px;
    }

    .recipe-details h3 {
        color: #243D67;
        margin-top: 20px;
    }

    .recipe-details ul {
        padding-left: 20px;
        line-height: 1.6;
    }

    .recipe-details ul li {
        margin-bottom: 5px;
    }

    .step {
        margin-bottom: 10px;
        line-height: 1.6;
    }

    .youtube-button-container {
        display: flex;
        justify-content: center;
        margin-top: 30px;
    }

    .youtube-button {
        display: inline-block;
        width: 80px;
        height: 80px;
        background-color: #FF0000;
        border-radius: 50%;
        text-align: center;
        line-height: 80px;
        color: white;
        font-size: 36px;
        font-weight: bold;
        box-shadow: 0 4px 10px rgba(0,0,0,0.3);
        transition: all 0.3s;
    }

    .youtube-button:hover {
        transform: scale(1.2);
        box-shadow: 0 8px 16px rgba(0,0,0,0.3);
    }

    .back-button-container {
        text-align: center;
        margin-top: 30px;
    }

    .back-button {
        display: inline-block;
        padding: 12px 25px;
        background: #243D67;
        color: white;
        border-radius: 25px;
        font-weight: bold;
        text-decoration: none;
        transition: all 0.2s;
    }

    .back-button:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 10px rgba(0,0,0,0.2);
    }

</style>



<div class="recipe-container">

    <h1>{{ $recipe->name }}</h1>

    @if($recipe->image)
    <div class="recipe-image">
        <img src="{{ $recipe->image }}" alt="{{ $recipe->name }}">
    </div>
    @endif

    <div class="recipe-details">
        <p><strong>Type:</strong> {{ $recipe->type }}</p>

        <h3>Ingredients:</h3>
        <ul>
            @foreach(explode("\n", $recipe->ingredients) as $ingredient)
            <li>{{ $ingredient }}</li>
            @endforeach
        </ul>

        <h3>Steps:</h3>
        @foreach(explode("\n", $recipe->steps) as $step)
        <p class="step">{{ $step }}</p>
        @endforeach
    </div>

   

    <div class="back-button-container">
        <a href="/Admin" class="back-button">⬅ Back</a>
    </div>

</div>




@endsection
