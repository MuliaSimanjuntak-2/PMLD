<!DOCTYPE html>
<html>
<head>
    <title>Debug CSRF & Session</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
</head>
<body>
    <h2>Debug Information</h2>
    
    <h3>Session Info:</h3>
    <ul>
        <li>Session ID: <code>{{ session()->getId() }}</code></li>
        <li>Session Driver: <code>{{ config('session.driver') }}</code></li>
        <li>Session Started: <code>{{ session()->isStarted() ? 'Yes' : 'No' }}</code></li>
        <li>CSRF Token: <code>{{ csrf_token() }}</code></li>
    </ul>
    
    <h3>Environment:</h3>
    <ul>
        <li>APP_ENV: <code>{{ config('app.env') }}</code></li>
        <li>APP_DEBUG: <code>{{ config('app.debug') ? 'true' : 'false' }}</code></li>
        <li>APP_KEY: <code>{{ config('app.key') ? 'Set' : 'Not Set' }}</code></li>
    </ul>
    
    <h3>Test CSRF Form:</h3>
    <form action="{{ url('/test-csrf') }}" method="POST">
        @csrf
        <input type="text" name="test" value="csrf-test" readonly>
        <button type="submit">Test CSRF</button>
    </form>
    
    <hr>
    
    <h3>Login Form Test:</h3>
    <form action="{{ route('login') }}" method="POST">
        @csrf
        <div>
            <label>Email:</label><br>
            <input type="email" name="email" value="user@autopentest.com" required><br><br>
        </div>
        <div>
            <label>Password:</label><br>
            <input type="password" name="password" value="password" required><br><br>
        </div>
        <button type="submit">Login Test</button>
    </form>
    
    @if(session('status'))
        <div style="background: #d4edda; color: #155724; padding: 10px; margin: 10px 0; border-radius: 5px;">
            {{ session('status') }}
        </div>
    @endif
    
    @if($errors->any())
        <div style="background: #f8d7da; color: #721c24; padding: 10px; margin: 10px 0; border-radius: 5px;">
            @foreach($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif
</body>
</html>