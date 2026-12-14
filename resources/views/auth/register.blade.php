<x-guest-layout>
    <h4>Register</h4>

    @if ($errors->any())
        <p>{{ $errors->first() }}</p>
    @endif

    <form method="POST" action="{{ route('register') }}">
        @csrf
        <p>
            Nama:<br>
            <input type="text" name="name" value="{{ old('name') }}" required>
        </p>
        <p>
            Email:<br>
            <input type="email" name="email" value="{{ old('email') }}" required>
        </p>
        <p>
            Password:<br>
            <input type="password" name="password" required>
        </p>
        <p>
            Konfirmasi Password:<br>
            <input type="password" name="password_confirmation" required>
        </p>
        <p>
            <button type="submit">Register</button>
            <a href="{{ route('login') }}">Login</a>
        </p>
    </form>
</x-guest-layout>
