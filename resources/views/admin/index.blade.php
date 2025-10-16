@extends('layout.admin')
@section('form')




<title>Admin </title>



  <style>
    .main {
      flex: 1;
      padding: 20px;
    }

    .main h1 {
      margin-bottom: 20px;
      color: #243D67;
      font-size: 28px;
      font-weight: bold;
    }

    table {
      width: 100%;
      border-collapse: collapse;
      background: white;
      border-radius: 10px;
      overflow: hidden;
      box-shadow: 0 0 10px rgba(0,0,0,0.1);
      table-layout: auto;
    }

    table th, table td {
      padding: 12px;
      text-align: left;
      border-bottom: 1px solid #ddd;
      vertical-align: middle;
      word-wrap: break-word;
    }

    table th {
      background: #243D67;
      color: white;
    }

    table tr:hover {
      background: #f9f2ec;
    }

    /* Actions */
    .action-buttons {
      display: flex;
      gap: 8px;
      flex-wrap: wrap;
    }

    .btn {
      padding: 6px 12px;
      border: none;
      border-radius: 6px;
      cursor: pointer;
      font-weight: bold;
      color: white;
      transition: transform 0.2s, background 0.2s;
      font-size: 14px;
      white-space: nowrap;
    }

    .btn:hover {
      transform: scale(1.05);
    }

    .btn-edit { background: #ffc107; color: black; }
    .btn-edit:hover { background: #e0a800; }

    .btn-delete { background: #dc3545; }
    .btn-delete:hover { background: #b02a37; }

    .btn-video {
      background: #FF0000;
      display: inline-flex;
      align-items: center;
      gap: 6px;
    }
    .btn-video:hover { background: #cc0000; }

    .btn-show { background: #17a2b8; }
    .btn-show:hover { background: #117a8b; }

    img {
      width: 80px;
      height: 80px;
      object-fit: cover;
      border-radius: 6px;
    }

    /* truncate text */
    .truncate {
      display: -webkit-box;
      -webkit-line-clamp: 2;   /* عدد الأسطر */
      -webkit-box-orient: vertical;
      overflow: hidden;
      text-overflow: ellipsis;
      max-width: 250px;
      white-space: normal;
    }

    /* Responsive */
    @media (max-width: 768px) {
      table, thead, tbody, th, td, tr {
        display: block;
      }

      thead tr {
        display: none;
      }

      tbody tr {
        margin-bottom: 15px;
        background: #fff;
        padding: 10px;
        border-radius: 10px;
        box-shadow: 0 0 5px rgba(0,0,0,0.1);
      }

      td {
        display: flex;
        justify-content: space-between;
        padding: 8px 5px;
      }

      td::before {
        content: attr(data-label);
        font-weight: bold;
        color: #243D67;
        margin-right: 10px;
      }

      .action-buttons {
        justify-content: flex-start;
      }
    }

    
  </style>
</head>
<body>
  <div class="main">
    <h1>Recipes</h1>
    <table>
      <thead>
        <tr>
          <th>ID</th>
          <th>Image</th>
          <th>Name</th>
          <th>Type</th>
          <th>Ingredients</th>
          <th>Steps</th>
          <th>Video</th>
          <th>Actions</th>
        </tr>
      </thead>
      <tbody>
        @foreach($recipes as $recipe)
        <tr>
          <td data-label="ID">{{ $recipe->id }}</td>
          <td data-label="Image">
            @if($recipe->image)
              <img src="{{ $recipe->image }}" alt="{{ $recipe->name }}">
            @else
              <span>No Image</span>
            @endif
          </td>
          <td data-label="Name">{{ $recipe->name }}</td>
          <td data-label="Type">{{ $recipe->type }}</td>
          <td data-label="Ingredients">
            <div class="truncate" id="ingredients-{{ $recipe->id }}">
              {{ $recipe->ingredients }}
            </div>
          </td>
          <td data-label="Steps">
            <div class="truncate" id="steps-{{ $recipe->id }}">
              {{ $recipe->steps }}
            </div>
          </td>
          <td data-label="Video">
            @if($recipe->video)
              <a href="{{ $recipe->video }}" target="_blank" class="btn btn-video">
                ▶ YouTube
              </a>
            @else
              <span>No Video</span>
            @endif
          </td>
          <td data-label="Actions">
  <div class="action-buttons">
    <!-- Show -->
    <a href="/Admin/{{ $recipe->id }}" class="btn btn-show">Show</a>

    <!-- Edit -->
    <a href="/Admin/{{ $recipe->id }}/edit" class="btn btn-edit">Edit</a>

    <!-- Delete -->
    <form action="/Admin/{{ $recipe->id }}" method="POST" style="display:inline;" class="delete-form">
    @csrf
    @method('DELETE')
    <button type="submit" class="btn btn-delete">
        Delete
    </button>
</form>
  </div>
</td>

        </tr>
        @endforeach
      </tbody>
    </table>
  </div>

  <script>
    function toggleText(id, btn) {
      let ing = document.getElementById("ingredients-" + id);
      let steps = document.getElementById("steps-" + id);

      [ing, steps].forEach(el => {
        if (el.classList.contains("truncate")) {
          el.classList.remove("truncate");
        } else {
          el.classList.add("truncate");
        }
      });

      btn.textContent = btn.textContent === "Show" ? "Hide" : "Show";
    }
    
  </script>



<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
  document.addEventListener('DOMContentLoaded', () => {
    const deleteForms = document.querySelectorAll('.delete-form');

    deleteForms.forEach(form => {
      form.addEventListener('submit', function(e) {
        e.preventDefault(); 

        Swal.fire({
          title: 'Are you sure you want to delete this recipe?',
          icon: 'warning',
          showCancelButton: true,
          confirmButtonText: 'Yes, delete it!',
          cancelButtonText: 'No, cancel',
          reverseButtons: true
        }).then((result) => {
          if (result.isConfirmed) {
            
            form.submit();
          }
        });
      });
    });
  });
</script>



  @endsection