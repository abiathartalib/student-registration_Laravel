<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Register</title>
</head>
<body>
    <h1>Student Registration</h1>

    @if ($errors->any())
        <div>
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('register.submit') }}">
        @csrf

        <div>
            <label for="full_name">Full Name</label>
            <input id="full_name" name="full_name" type="text" value="{{ old('full_name') }}" required>
            @error('full_name')<div>{{ $message }}</div>@enderror
        </div>

        <div>
            <label for="email">Email</label>
            <input id="email" name="email" type="email" value="{{ old('email') }}" required>
            @error('email')<div>{{ $message }}</div>@enderror
        </div>

        <div>
            <label for="age">Age</label>
            <input id="age" name="age" type="number" value="{{ old('age') }}" min="0" required>
            @error('age')<div>{{ $message }}</div>@enderror
        </div>

        <div>
            <label for="course">Course</label>
            <input id="course" name="course" type="text" value="{{ old('course') }}" required>
            @error('course')<div>{{ $message }}</div>@enderror
        </div>

        <button type="submit">Submit</button>
    </form>

    <p><a href="{{ route('home') }}">Back to Home</a></p>
</body>
</html>
