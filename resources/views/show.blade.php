@extends('layout.file')
@section('form')


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>{{ $recipe->name }}</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<style>
    body {
        background-color: #F2EFE6; /* بيج دافئ ومريح للعين */
        font-family: "Poppins", Arial, sans-serif;
        color: #37433C; /* رمادي مائل للأخضر */
        margin: 0;
        padding: 0;
    }

    .container {
        max-width: 900px;
        margin: 50px auto;
        padding: 30px;
        background-color: #FFFFFF;
        border-radius: 20px;
        box-shadow: 0 6px 16px rgba(0, 0, 0, 0.08);
    }

    .recipe-image {
        width: 100%;
        height: auto;
        border-radius: 20px;
        margin-bottom: 25px;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
    }

    h1 {
        color: #6B705C; /* زيتوني غامق */
        text-align: center;
        margin-bottom: 25px;
        font-size: 32px;
        font-weight: 700;
    }

    h3 {
        color: #6B705C;
        margin-top: 25px;
        font-size: 22px;
    }

    ul {
        padding-left: 25px;
        margin-top: 10px;
    }

    ul li {
        margin-bottom: 8px;
        line-height: 1.7;
        color: #37433C;
    }

    p.step {
        margin-bottom: 12px;
        line-height: 1.8;
        color: #37433C;
    }

    .back-button {
        display: inline-block;
        padding: 12px 28px;
        font-size: 15px;
        background-color: #A8C686; /* ماتشا ناعم */
        color: #fff;
        text-decoration: none;
        border-radius: 30px;
        font-weight: 600;
        margin-top: 25px;
        transition: all 0.3s ease;
        box-shadow: 0 4px 10px rgba(168, 198, 134, 0.4);
    }

    .back-button:hover {
        background-color: #9AB77A;
        transform: translateY(-2px);
        box-shadow: 0 6px 14px rgba(168, 198, 134, 0.5);
    }

    .recipe-video {
        margin-top: 35px;
        width: 100%;
        max-height: 500px;
        border-radius: 15px;
        box-shadow: 0 6px 16px rgba(0, 0, 0, 0.1);
    }

    .youtube-button-container {
        display: flex;
        justify-content: center;
        margin-top: 30px;
    }

    .youtube-button {
        display: inline-block;
        width: 65px;
        height: 65px;
        background-color: #E53935; /* أحمر يوتيوب ناعم */
        border-radius: 50%;
        text-align: center;
        line-height: 65px;
        color: #fff;
        font-size: 30px;
        transition: all 0.3s;
        box-shadow: 0 6px 15px rgba(229, 57, 53, 0.3);
    }

    .youtube-button:hover {
        transform: scale(1.12);
        background-color: #C62828; /* أحمر أغمق عند الـ hover */
        box-shadow: 0 10px 20px rgba(229, 57, 53, 0.4);
    }
</style>

</head>

<body>

    <div class="container">
        <h1>{{ $recipe->name }}</h1>
        <img src="{{ $recipe->image }}" alt="{{ $recipe->name }}" class="recipe-image">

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

        @if($recipe->video)
        <div class="youtube-button-container">
            <a href="{{ $recipe->video }}" target="_blank" class="youtube-button">
                <i class="fab fa-youtube"></i>
            </a>
        </div>
        @endif



        <a href="/Chef" class="back-button">Back</a>
    </div>

</body>

</html>








@endsection