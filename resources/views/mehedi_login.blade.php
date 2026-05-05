<!DOCTYPE html>
<html lang="en">
<head>
    <title>Login - Shihab Smartphone Shop</title>
    <style>
        .auth-container { max-width: 400px; margin: 50px auto; padding: 20px; border: 1px solid #ccc; border-radius: 8px; font-family: sans-serif; box-shadow: 2px 2px 8px rgba(0,0,0,0.1); }
        .form-group { margin-bottom: 15px; }
        .form-group label { display: block; margin-bottom: 5px; }
        .form-group input { width: 100%; padding: 8px; box-sizing: border-box; }
        .shihab-btn { width: 100%; padding: 10px; background-color: #007bff; color: white; border: none; border-radius: 4px; cursor: pointer; }
        .shihab-btn:hover { background-color: #0056b3; }
        .error-msg { color: red; margin-bottom: 15px; }
    </style>
</head>
<body>
    <div class="auth-container" id="sshihabb007-login">
        <h2 style="text-align: center;">Login</h2>
        
        @if($errors->any())
            <div class="error-msg">
                <ul>
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('login') }}" method="POST">
            @csrf
            <div class="form-group">
                <label>Email</label>
                <input type="email" name="email" required>
            </div>
            <div class="form-group">
                <label>Password</label>
                <input type="password" name="password" required>
            </div>
            <button type="submit" class="shihab-btn">Login</button>
        </form>
        <p style="text-align: center; margin-top: 15px;">
            Don't have an account? <a href="{{ route('register') }}">Register here</a>.
        </p>
    </div>
</body>
</html>
