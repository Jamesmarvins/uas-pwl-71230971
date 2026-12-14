<x-guest-layout>
    <h4>Login</h4>

    @if ($errors->any())
        <p>{{ $errors->first() }}</p>
    @endif

    <form method="POST" action="{{ route('login') }}">
        @csrf
        <p>
            Email:<br>
            <input type="email" name="email" value="{{ old('email') }}" required>
        </p>
        <p>
            Password:<br>
            <input type="password" name="password" required>
        </p>
        <p>
            <input type="checkbox" name="remember"> Remember me
        </p>
        <p>
            <button type="submit">Login</button>
            <a href="{{ route('register') }}">Register</a>
        </p>
    </form>
</x-guest-layout>
