<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Login</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      background: #f0f2f5;
      display: flex;
      justify-content: center;
      align-items: center;
      height: 100vh;
      margin: 0;
    }
    .card {
      background: #fff;
      padding: 35px;
      border-radius: 15px;
      box-shadow: 0 6px 18px rgba(0,0,0,0.1);
      width: 380px;
    }
    h2 {
      text-align: center;
      margin-bottom: 25px;
      color: #333;
    }
    .form-group {
      position: relative;
      margin-bottom: 20px;
    }
    .form-group input {
      width: 100%;
      padding: 16px 12px 8px;
      border: 1px solid #ccc;
      border-radius: 8px;
      font-size: 15px;
      outline: none;
      background: transparent;
    }
    .form-group label {
      position: absolute;
      top: 16px;
      left: 12px;
      color: #999;
      font-size: 15px;
      pointer-events: none;
      transition: 0.3s ease all;
      background: #fff;
      padding: 0 4px;
    }
    
    .form-group input:focus + label,
    .form-group input:not(:placeholder-shown) + label {
      top: -8px;
      font-size: 12px;
      color: #007bff;
    }

    button {
      width: 100%;
      padding: 12px;
      background: #28a745;
      border: none;
      color: #fff;
      font-size: 16px;
      border-radius: 8px;
      cursor: pointer;
      margin-top: 10px;
    }
    button:hover {
      background: #218838;
    }
    .register-link {
      display: block;
      text-align: center;
      margin-top: 12px;
      color: #007bff;
      text-decoration: none;
      font-weight: bold;
    }
    .register-link:hover {
      text-decoration: underline;
    }
  </style>
</head>
<body>
  <div class="card">
    <h2>Login</h2>
    <form method="POST" action="/Chef/login">
      @csrf

      @if($errors->has('login_error'))
    <div style="color:red">{{ $errors->first('login_error') }}</div>
@endif

      <div class="form-group">
        <input type="email" name="email" id="email" placeholder=" " required>
        <label for="email">Email</label>
      </div>
      

      <div class="form-group">
        <input type="password" name="password" id="password" placeholder="" required>
        <label for="password">Password</label>
      </div>

      <button type="submit">Login</button>
    </form>
    <a href="/Chef/register" class="register-link">Create an account</a>
  </div>
</body>
</html>
