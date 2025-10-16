<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">

<style>
    body {
        margin: 0;
        font-family: Arial, sans-serif;
        background-color: #E6D8B5; /* Beige خلفية ناعمة */
        color: #333; /* نص غامق */
    }

    nav {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 15px 50px;
        background-color: #A8C686; /* Matcha */
        box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
    }

    .nav-links {
        display: flex;
        gap: 25px;
    }

    .nav-links a {
        text-decoration: none;
        color: #6B705C; /* Olive */
        font-weight: bold;
        font-size: 16px;
        transition: color 0.3s;
    }

    .nav-links a:hover {
        color: #333; /* غامق عند التمرير */
    }

    h1 {
        font-size: 26px;
        font-weight: bold;
        color: #6B705C; /* Olive */
    }

    .nav-buttons {
        display: flex;
        gap: 15px;
        align-items: center;
    }

    .nav-buttons form {
        margin: 0;
    }

    .nav-buttons button {
        background-color: #6B705C; /* Olive */
        color: #fff;
        border: none;
        padding: 10px 20px;
        border-radius: 25px;
        font-weight: bold;
        cursor: pointer;
        width: auto;
        transition: all 0.3s;
    }

    .nav-buttons button:hover {
        background-color: #55614A; /* Olive أغمق */
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.25);
    }

    .container {
        display: flex;
        flex-direction: column;
        max-width: 1200px;
        margin: 30px auto;
        gap: 40px;
        padding: 0 20px;
    }

    .dropdown {
        position: relative;
        display: inline-block;
    }

    .dropbtn {
        text-decoration: none;
        color: #6B705C;
        padding: 10px 20px;
        font-weight: bold;
        cursor: pointer;
    }

    .dropdown-content {
        display: none;
        position: absolute;
        background-color: #A8C686; /* Matcha */
        min-width: 160px;
        box-shadow: 0 8px 16px rgba(0, 0, 0, 0.2);
        z-index: 1;
        border-radius: 8px;
        overflow: hidden;
    }

    .dropdown-content a {
        color: #333;
        padding: 12px 16px;
        text-decoration: none;
        display: block;
        background-color: #E6D8B5; /* Beige */
    }

    .dropdown-content a:hover {
        background-color: #6B705C; /* Olive */
        color: #fff;
    }

    .dropdown:hover .dropdown-content {
        display: block;
    }

    .toast {
        min-width: 220px;
        max-width: 320px;
        padding: 10px 14px;
        border-radius: 10px;
        color: #fff;
        box-shadow: 0 6px 18px rgba(0, 0, 0, 0.12);
        transform: translateX(20px);
        opacity: 0;
        display: flex;
        align-items: center;
        gap: 10px;
        font-weight: 600;
        transition: transform 240ms ease, opacity 240ms ease;
        pointer-events: auto;
    }

    .toast.success {
        background: #A8C686; /* Matcha */
    }

    .toast.error {
        background: #C7522A; /* لون أحمر ترابي متناغم */
    }

    .toast.info {
        background: #6B705C; /* Olive */
    }

    .toast .icon {
        font-size: 18px;
    }

    .toast.show {
        transform: translateX(0);
        opacity: 1;
    }

    .toast.hide {
        transform: translateX(20px);
        opacity: 0;
    }

    .toast .close-btn {
        margin-left: auto;
        background: transparent;
        border: none;
        color: rgba(255, 255, 255, 0.9);
        cursor: pointer;
        font-size: 16px;
    }
</style>

</head>

<body>


    <nav>
        <div class="nav-links">
            <a href="/Chef">Home</a>
            <div class="dropdown">
                <a href="/Chef#recipes" class="dropbtn">Menu</a>
                <div class="dropdown-content">
                    <a href="/Chef#food">Food</a>
                    <a href="/Chef#dessert">Dessert</a>
                    <a href="/Chef#juice">Juice</a>
                </div>
            </div>
            <a href="/Chef#social">Social</a>
        </div>
        <h1>Chef Fatma Abu Haty</h1>
        <div class="nav-buttons">
            @if(Auth::check())

            <a href="/Chef/favourites">
                <button>
                    Favourites
                </button>

            </a>
            <form action="/Chef/logout" method="POST" style="display:inline;">
                @csrf
                <button type="submit">
                    Logout
                </button>
            </form>
            @else

            <a href="/Chef/login">
                <button>
                    Login
                </button>
            </a>
            @endif
        </div>

    </nav>



    @yield('form')






    <div id="toast-container" aria-live="polite" aria-atomic="true"
        style="position: fixed; top: 20px; right: 20px; z-index: 9999; display: flex; flex-direction: column; gap: 10px;">
    </div>
    <script>
        function showToast(message, type = 'info', timeout = 3000) {
            const container = document.getElementById('toast-container');
            if (!container) return;


            const toast = document.createElement('div');
            toast.className = `toast ${type}`;


            const icon = document.createElement('span');
            icon.className = 'icon';
            icon.innerHTML = (type === 'success') ? '✔️' : (type === 'error' ? '❌' : 'ℹ️');


            const msg = document.createElement('div');
            msg.className = 'msg';
            msg.textContent = message;


            const closeBtn = document.createElement('button');
            closeBtn.className = 'close-btn';
            closeBtn.innerHTML = '&times;';
            closeBtn.addEventListener('click', () => removeToast(toast));

            toast.appendChild(icon);
            toast.appendChild(msg);
            toast.appendChild(closeBtn);


            container.prepend(toast);


            requestAnimationFrame(() => {
                toast.classList.add('show');
            });


            const hideTimeout = setTimeout(() => {
                removeToast(toast);
            }, timeout);


            function removeToast(element) {
                clearTimeout(hideTimeout);
                element.classList.remove('show');
                element.classList.add('hide');

                setTimeout(() => {
                    if (element.parentNode) element.parentNode.removeChild(element);
                }, 260);
            }
        }
    </script>

</body>

</html>