<x-layouts.app title="Login">
    <div class="auth-card">
        <h1>Login</h1>

        <form method="POST" action="{{ route('login') }}">
            @csrf

            <x-form-input name="email" label="Email" type="email" required autofocus />
            <x-form-input name="password" label="Password" type="password" required />

            <div class="form-group checkbox">
                <label><input type="checkbox" name="remember" value="1"> Remember me</label>
            </div>

            <button type="submit" class="btn">Login</button>
        </form>

        <p>No account? <a href="{{ route('register') }}">Register</a></p>
    </div>
</x-layouts.app>
