<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Register</title>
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
      width: 400px;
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
      background: #007bff;
      border: none;
      color: #fff;
      font-size: 16px;
      border-radius: 8px;
      cursor: pointer;
      margin-top: 10px;
    }
    button:hover {
      background: #0056b3;
    }
    .error {
      color: red;
      font-size: 14px;
      margin-top: 5px;
    }
  </style>
</head>
<body>
  <div class="card">
    <h2>Register</h2>
    <form method="POST" action="/Chef/register">
      @csrf

      <div class="form-group">
        <input type="text" name="name" id="name" placeholder=" " required>
        <label for="name">Name</label>
        @error('name')
          <div class="error">{{ $message }}</div>
        @enderror
      </div>

      <div class="form-group">
        <input type="email" name="email" id="email" placeholder=" " required>
        <label for="email">Email</label>
        @error('email')
          <div class="error">{{ $message }}</div>
        @enderror
      </div>

      <div class="form-group">
    <input type="password" name="password" id="password" placeholder=" " required>
    <label for="password">Password</label>

    <ul id="password-hint" style="list-style:none; padding-left:0; font-size:14px; display:none;">
        <li id="upper">❌ At least one uppercase letter</li>
        <li id="lower">❌ At least one lowercase letter</li>
        <li id="number">❌ At least one number</li>
        <li id="length">❌ Minimum 8 characters</li>
    </ul>

    @error('password')
      <div class="error">{{ $message }}</div>
    @enderror
</div>



    <div class="form-group">
    <input type="password" name="password_confirmation" id="password_confirmation" placeholder=" " required>
    <label for="password_confirmation">Confirm Password</label>
    <small id="confirm-hint" style="color:red; display:none;">❌ Passwords do not match</small>
</div>

      <button type="submit">Register</button>
    </form>
  </div>

  <script>
const passwordInput = document.getElementById('password');
const passwordHint = document.getElementById('password-hint');
const checks = {
    upper: document.getElementById('upper'),
    lower: document.getElementById('lower'),
    number: document.getElementById('number'),
    length: document.getElementById('length')
};

passwordInput.addEventListener('input', function () {
    const password = this.value;

    
    const hasUpper = /[A-Z]/.test(password);
    const hasLower = /[a-z]/.test(password);
    const hasNumber = /[0-9]/.test(password);
    const hasLength = password.length >= 8;

    
    if (hasUpper && hasLower && hasNumber && hasLength) {
        passwordHint.style.display = 'none';
    } else {
        passwordHint.style.display = 'block';

        checks.upper.textContent = hasUpper ? "" : "❌ At least one uppercase letter";
        checks.lower.textContent = hasLower ? "" : "❌ At least one lowercase letter";
        checks.number.textContent = hasNumber ? "" : "❌ At least one number";
        checks.length.textContent = hasLength ? "" : "❌ Minimum 8 characters";

        checks.upper.style.color = "red";
        checks.lower.style.color = "red";
        checks.number.style.color = "red";
        checks.length.style.color = "red";
    }
});
</script>



<script>
const password = document.getElementById('password');
const confirmPassword = document.getElementById('password_confirmation');
const confirmHint = document.getElementById('confirm-hint');

function checkPasswordMatch() {
    if (confirmPassword.value === "") {
        confirmHint.style.display = 'none';
        return;
    }
    if (password.value === confirmPassword.value) {
        confirmHint.style.display = 'none'; 
    } else {
        confirmHint.style.display = 'block'; 
    }
}

password.addEventListener('input', checkPasswordMatch);
confirmPassword.addEventListener('input', checkPasswordMatch);
</script>
</body>
</html>
