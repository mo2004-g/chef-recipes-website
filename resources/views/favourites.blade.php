@extends('layout.file')
@section('form')

<title>My Favourite Recipes</title>

<style>
    body {
        background-color: #F6F4EC; /* بيج فاتح */
        font-family: "Poppins", Arial, sans-serif;
        color: #243D67; /* أزرق داكن */
    }

    .recipes {
        display: flex;
        flex-wrap: wrap;
        gap: 30px;
        justify-content: center;
        margin-bottom: 60px;
    }

    .recipe-card {
        width: 280px;
        border-radius: 20px;
        overflow: hidden;
        background: linear-gradient(145deg, #A8C686, #C2D6A8); /* تدرج ماتشا */
        box-shadow: 0 10px 20px rgba(0, 0, 0, 0.15);
        transition: all 0.3s;
        position: relative;
    }

    .recipe-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 15px 25px rgba(0, 0, 0, 0.25);
    }

    .recipe-card img {
        width: 100%;
        height: 200px;
        object-fit: cover;
        display: block;
        border-top-left-radius: 20px;
        border-top-right-radius: 20px;
    }

    .recipe-card h4 {
        font-size: 22px;
        margin: 15px;
        color: #243D67;
        text-align: center;
        font-weight: bold;
    }

    .recipe-card button {
        background-color: #243D67; /* أزرق داكن */
        color: #F6F4EC; /* بيج فاتح */
        border: none;
        padding: 12px 0;
        margin: 0 15px 15px 15px;
        border-radius: 30px;
        font-weight: bold;
        cursor: pointer;
        width: calc(100% - 30px);
        transition: all 0.3s;
    }

    .recipe-card button:hover {
        background-color: #1B2A50;
        transform: translateY(-3px);
        box-shadow: 0 6px 12px rgba(0, 0, 0, 0.25);
    }

    .section-title {
        text-align: center;
        font-size: 30px;
        font-weight: bold;
        color: #243D67;
        background-color: #A8C686; /* ماتشا */
        display: inline-block;
        padding: 15px 35px;
        border-radius: 25px;
        margin: 40px auto 30px auto;
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.15);
    }

    p.empty-message {
        color: #555;
        font-size: 18px;
        text-align: center;
        margin-top: 40px;
    }
</style>

<h2 class="section-title">My Favourite Recipes</h2>

<div class="recipes">
    @forelse($favourites as $fav)
        <div class="recipe-card">
            <img src="{{ $fav->recipe->image }}" alt="{{ $fav->recipe->name }}">
            <h4>{{ $fav->recipe->name }}</h4>
            <a href="/Chef/{{ $fav->recipe->id }}"><button>View Recipe</button></a>
        </div>
    @empty
        <p class="empty-message">You have no favourite recipes yet.</p>
    @endforelse
</div>

@endsection
