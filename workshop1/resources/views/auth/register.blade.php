
<!DOCTYPE html>
<html>
<head>
    <title>Register</title>
</head>
<body>
    <h1>Register</h1>

    @if ($errors->any())
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    @endif

    <form method="POST" action="{{ route('register.submit') }}">
        @csrf

        <label>Name</label>
        <input type="text" name="name"
               value="{{ old('name') }}" required>

        <br><br>

        <label>Email</label>
        <input type="email" name="email"
               value="{{ old('email') }}" required>

        <br><br>

        <label>Password</label>
        <input type="password" name="password" required>

        <br><br>

        <label>Confirm Password</label>
        <input type="password" name="password_confirmation" required>

        <br><br>

        <button type="submit">Register</button>
    </form>

    <p>Already registered?
        <a href="{{ route('login') }}">Login</a>
    </p>
</body>
</html>
