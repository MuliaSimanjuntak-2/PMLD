<!DOCTYPE html>
<html>
<head>
    <title>Test Login</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
</head>
<body>
    <h2>Test Login Form</h2>
    
    @if($errors->any())
        <div style="color: red;">
            @foreach($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif
    
    <form action="{{ route('login') }}" method="POST">
        @csrf
        <div>
            <label>Email:</label><br>
            <input type="email" name="email" value="{{ old('email') }}" required><br><br>
        </div>
        <div>
            <label>Password:</label><br>
            <input type="password" name="password" required><br><br>
        </div>
        <div>
            <input type="checkbox" name="remember" id="remember">
            <label for="remember">Remember me</label><br><br>
        </div>
        <button type="submit">Login</button>
    </form>
    
    <hr>
    <h3>Debug Info:</h3>
    <p>CSRF Token: {{ csrf_token() }}</p>
    <p>Session ID: {{ session()->getId() }}</p>
    <p>Route: {{ route('login') }}</p>
    
    <hr>
    <h3>Test Users:</h3>
    <ul>
        <li>admin@autopentest.com (admin)</li>
        <li>user@autopentest.com (user)</li>
        <li>user@test.com (user)</li>
    </ul>
    <p>Password for all: <strong>password</strong></p>
</body>
</html>