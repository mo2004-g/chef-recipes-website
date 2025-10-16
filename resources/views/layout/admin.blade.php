<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">

  <style>
    body {
      display: flex;
      margin: 0;
      font-family: Arial, sans-serif;
      background: #EFE4DC;
      min-height: 100vh;
    }

    
    .sidebar {
      width: 220px;
      background: #243D67;
      color: white;
      display: flex;
      flex-direction: column;
      padding: 20px;
    }

    .sidebar h2 {
      margin-bottom: 20px;
      text-align: center;
    }

    .sidebar a {
      text-decoration: none;
      color: white;
      display: block;
      padding: 10px;
      border-radius: 8px;
      margin-bottom: 10px;
      font-weight: bold;
      transition: background 0.3s;
    }

    .sidebar a:hover {
      background: #1a2c4f;
    }

    .logout {
      background: #dc3545;
      text-align: center;
    }

    .logout:hover {
      background: #b02a37;
    }

    /* Main content */
    .main-content {
      flex: 1;
      padding: 30px;
      overflow-y: auto;
    }

    .toast {
    display: flex;
    align-items: center;
    gap: 10px;
    min-width: 250px;
    max-width: 350px;
    padding: 12px 16px;
    border-radius: 8px;
    background: #333;
    color: white;
    opacity: 0;
    transform: translateY(-20px);
    transition: opacity 0.3s, transform 0.3s;
    font-family: Arial, sans-serif;
}
.toast.show {
    opacity: 1;
    transform: translateY(0);
}
.toast.hide {
    opacity: 0;
    transform: translateY(-20px);
}
.toast .icon {
    font-size: 20px;
}
.toast .msg {
    flex: 1;
}
.toast .close-btn {
    background: none;
    border: none;
    color: inherit;
    font-size: 16px;
    cursor: pointer;
}
.toast.success { background: #28a745; }
.toast.error { background: #dc3545; }
.toast.info { background: #17a2b8; }
  </style>
</head>
<body>



  <div class="sidebar">
    <h2>Admin</h2>
    <a href="/Admin">Dashboard</a>
    <a href="/Admin/create ">Create Recipe</a>
    <form action="{{ url('/Chef/logout') }}" method="POST" style="display:inline;">
      @csrf
      <button type="submit" class="logout" style="width:100%; padding:10px; border:none; border-radius:8px; background:#dc3545; color:white; font-weight:bold; cursor:pointer;">
        Logout
      </button>
    </form>
  </div>

  
  <div class="main-content">
    @yield('form')
  </div>

 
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

@if(session('success'))
<script>
    document.addEventListener('DOMContentLoaded', () => {
        showToast("{{ session('success') }}", 'success');
    });
</script>
@endif

@if(session('edit'))
<script>
    document.addEventListener('DOMContentLoaded', () => {
        showToast("{{ session('edit') }}", 'info');
    });
</script>
@endif

@if(session('delete'))
<script>
    document.addEventListener('DOMContentLoaded', () => {
        showToast("{{ session('delete') }}", 'error');
    });
</script>
@endif


</body>
</html>
