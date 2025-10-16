@extends('layout.file')
@section('form')

<title>Chef </title>

<style>
    /* ===== ABOUT CHEF SECTION ===== */
    .about-chef {
        display: flex;
        align-items: center;
        gap: 30px;
        background-color: #A8C686; /* Matcha */
        padding: 20px;
        border-radius: 15px;
        box-shadow: 0 8px 16px rgba(0, 0, 0, 0.1);
    }

    .about-chef img {
        width: 300px;
        height: auto;
        border-radius: 15px;
    }

    .chef-text h2 {
        font-size: 32px;
        margin: 0 0 15px 0;
        color: #2F2F2F; /* نص غامق وواضح */
    }

    .chef-text p {
        font-size: 18px;
        line-height: 1.6;
        color: #2F2F2F;
    }

    /* ===== SOCIAL SECTION ===== */
    .social-section {
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 20px;
        margin: 40px 0;
    }

    .social-section h4 {
        font-size: 24px;
        color: #2F2F2F;
        background-color: #A8C686; /* Matcha */
        padding: 10px 25px;
        border-radius: 12px;
        text-align: center;
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.15);
    }

    .social-icons {
        display: flex;
        gap: 40px;
        justify-content: center;
    }

    .social-icons a {
        display: flex;
        flex-direction: column;
        align-items: center;
        text-decoration: none;
        color: #2F2F2F;
        transition: transform 0.3s, color 0.3s;
    }

    .social-icons a:hover {
        transform: translateY(-5px);
        color: #6B705C; /* Olive */
    }

    .social-icons img {
        width: 50px;
        height: 50px;
        margin-bottom: 8px;
    }

    .social-icons span {
        font-size: 14px;
        font-weight: bold;
    }

    /* ===== RECIPES ===== */
    .recipes {
        display: flex;
        flex-wrap: wrap;
        gap: 30px;
        justify-content: center;
    }

    .recipe-card {
        background-color: #A8C686; /* Matcha */
        border-radius: 20px;
        overflow: hidden;
        width: 300px;
        box-shadow: 0 8px 16px rgba(0, 0, 0, 0.1);
        transition: all 0.3s;
        position: relative;
    }

    .recipe-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 12px 24px rgba(0, 0, 0, 0.2);
    }

    .recipe-card img {
        width: 100%;
        height: 200px;
        object-fit: cover;
    }

    .recipe-card h4 {
        font-size: 20px;
        margin: 15px;
        color: #2F2F2F;
    }

    /* ===== BUTTON INSIDE RECIPE CARD ===== */
    .recipe-card button {
        background-color: #6B705C; /* Olive */
        color: #fff;
        border: none;
        padding: 10px 15px;
        margin: 0 15px 15px 15px;
        border-radius: 25px;
        font-weight: bold;
        cursor: pointer;
        width: calc(100% - 30px);
        transition: all 0.3s;
    }

    .recipe-card button:hover {
        background-color: #55614A;
        transform: translateY(-2px);
        box-shadow: 0 4px 10px rgba(0, 0, 0, 0.2);
    }

    /* ===== SECTION TITLES ===== */
    .section-title {
        text-align: center;
        font-size: 28px;
        font-weight: bold;
        color: #2F2F2F;
        background-color: #F3EED9; /* Beige */
        display: block;
        width: 100%;
        padding: 20px 0;
        border-radius: 15px;
        margin: 40px 0 20px 0;
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
    }

    /* ===== IMAGE CONTAINER ===== */
    .image-container {
        position: relative;
        width: 100%;
        height: 200px;
    }

    .image-container img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        display: block;
    }

    /* ===== RESPONSIVE ===== */
    @media(max-width: 768px) {
        .about-chef {
            flex-direction: column;
            text-align: center;
        }

        .about-chef img {
            width: 100%;
        }
    }
</style>

<div class="container">


    <div class="about-chef" id="about">
        <img src="/image/images.jpeg" alt="Chef">
        <div class="chef-text">
            <h2> Fatma Abu Haty</h2>
            <p>
                Fatma Abu Haty is a renowned Egyptian chef, known for her expertise in traditional Egyptian dishes and international cuisine. She started her journey by sharing recipes on social media to help her family, and quickly became a favorite among food lovers across the Arab world.
                Her cooking style combines simplicity with creativity, making it easy for anyone to recreate her delicious meals at home. Through her program "Al Ezouma" and online presence, she continues to inspire millions with unique recipes, cooking tips, and mouth-watering dishes.
            </p>

        </div>
    </div>


    <div class="social-section" id="social">
        <h4>Social Media</h4>
        <div class="social-icons">
            <a href="https://web.facebook.com/cheffatmabuhaty/?_rdc=1&_rdr#">
                <img src="https://cdn-icons-png.flaticon.com/512/733/733547.png" alt="Facebook">
                <span>Facebook</span>
            </a>
            <a href="https://www.instagram.com/cheffatmabuhaty/?hl=ar">
                <img src="https://cdn-icons-png.flaticon.com/512/2111/2111463.png" alt="Instagram">
                <span>Instagram</span>
            </a>
            <a href="https://www.youtube.com/@ChefFatmAbuHaty/search">
                <img src="https://cdn-icons-png.flaticon.com/512/1384/1384060.png" alt="YouTube">
                <span>YouTube</span>
            </a>
            <a href="https://www.tiktok.com/@cheffatmabuhaty?lang=ar">
                <img src="https://cdn-icons-png.flaticon.com/512/3046/3046122.png" alt="TikTok">
                <span>TikTok</span>
            </a>
        </div>
    </div>


    <div id="recipes">

        <h2 id="food" class="section-title">Food</h2>

        <div class="recipes">
            @foreach($recipes as $recipe)
            @if(strtolower(trim($recipe->type)) == 'food')
            <div class="recipe-card" style="position: relative;">

                <img src="{{ $recipe->image }}" alt="{{ $recipe->name }}">

                <h4 style="text-align:center; margin-top:10px;">
                    {{ $recipe->name }}
                </h4>

                <a href="/Chef/{{ $recipe->id }}">
                    <button>View Recipe</button>
                </a>


                @if(auth()->check())
                <form action="{{ route('recipes.favourite', $recipe->id) }}"
                    method="POST" class="favourite-form"
                    data-recipe="{{ $recipe->id }}"
                    style="position: absolute; top: 10px; right: 10px;">
                    @csrf
                    <button type="submit" class="fav-btn"
                        style="background:none; border:none; cursor:pointer; font-size:22px;">
                        @if(auth()->user()->favourites()->where('recipe_id', $recipe->id)->exists())
                        <span class="heart">❤️</span>
                        @else
                        <span class="heart">🤍</span>
                        @endif
                    </button>
                </form>
                @else
                <a href="{{ route('chef.login') }}"
                    style="position: absolute; top: 10px; right: 10px; font-size:22px; text-decoration:none;">
                    🤍
                </a>
                @endif


            </div>
            @endif
            @endforeach
        </div>



        <h2 id="dessert" class="section-title">Dessert</h2>
        <div class="recipes">
            @foreach($recipes as $recipe)
            @if(strtolower(trim($recipe->type)) == 'dessert')
            <div class="recipe-card" style="position: relative;">
                <img src="{{ $recipe->image }}" alt="{{ $recipe->name }}">


                <h4 style="text-align:center; margin-top:10px;">{{ $recipe->name }}</h4>


                <a href="/Chef/{{ $recipe->id }}">
                    <button>View Recipe</button>
                </a>


                @if(auth()->check())
                <form action="{{ route('recipes.favourite', $recipe->id) }}"
                    method="POST" class="favourite-form"
                    data-recipe="{{ $recipe->id }}"
                    style="position: absolute; top: 10px; right: 10px;">
                    @csrf
                    <button type="submit" class="fav-btn"
                        style="background:none; border:none; cursor:pointer; font-size:22px;">
                        @if(auth()->user()->favourites()->where('recipe_id', $recipe->id)->exists())
                        <span class="heart">❤️</span>
                        @else
                        <span class="heart">🤍</span>
                        @endif
                    </button>
                </form>
                @else
                <a href="{{ route('chef.login') }}"
                    style="position: absolute; top: 10px; right: 10px; font-size:22px; text-decoration:none;">
                    🤍
                </a>
                @endif

            </div>
            @endif
            @endforeach
        </div>


        <h2 id="juice" class="section-title">Juice</h2>
        <div class="recipes">
            @foreach($recipes as $recipe)
            @if(strtolower(trim($recipe->type)) == 'juice')
            <div class="recipe-card" style="position: relative;">
                <img src="{{ $recipe->image }}" alt="{{ $recipe->name }}">


                <h4 style="text-align:center; margin-top:10px;">{{ $recipe->name }}</h4>


                <a href="/Chef/{{ $recipe->id }}">
                    <button>View Recipe</button>
                </a>


                @if(auth()->check())
                <form action="{{ route('recipes.favourite', $recipe->id) }}"
                    method="POST" class="favourite-form"
                    data-recipe="{{ $recipe->id }}"
                    style="position: absolute; top: 10px; right: 10px;">
                    @csrf
                    <button type="submit" class="fav-btn"
                        style="background:none; border:none; cursor:pointer; font-size:22px;">
                        @if(auth()->user()->favourites()->where('recipe_id', $recipe->id)->exists())
                        <span class="heart">❤️</span>
                        @else
                        <span class="heart">🤍</span>
                        @endif
                    </button>
                </form>
                @else
                <a href="{{ route('chef.login') }}"
                    style="position: absolute; top: 10px; right: 10px; font-size:22px; text-decoration:none;">
                    🤍
                </a>
                @endif

            </div>
            @endif
            @endforeach
        </div>



    </div>

</div>



















<script>
    document.addEventListener("DOMContentLoaded", function() {
        const favForms = document.querySelectorAll('.favourite-form');

        favForms.forEach(form => {
            form.addEventListener('submit', function(e) {
                e.preventDefault(); 

                let recipeId = this.getAttribute('data-recipe');
                let formData = new FormData(this);

                fetch(this.action, {
                        method: 'POST',
                        body: formData,
                        headers: {
                            'X-Requested-With': 'XMLHttpRequest',
                        }
                    })
                    .then(response => response.json())
                    
                    .then(data => {
                        let heart = this.querySelector('.heart');

                        if (data.message && data.message.includes("Added")) {
                            heart.textContent = "❤️";
                            showToast("Added to favourites", "success");
                        } else if (data.message && data.message.includes("Removed")) {
                            heart.textContent = "🤍";
                            showToast("Removed from favorites ", "error");
                        } else {
                            
                            showToast(data.message || "حدث خطأ", "info");
                        }
                    })

                    .catch(err => console.error(err));
            });
        });
    });
</script>

@endsection