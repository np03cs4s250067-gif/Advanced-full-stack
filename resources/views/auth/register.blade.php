<x-layouts.app title="Register">
    <h1>Register</h1>

    <form method="POST" action="{{ route('register') }}">
        @csrf

        <x-form-input name="name" label="Name" :value="old('name')" />
        <x-form-input name="email" label="Email" type="email" :value="old('email')" />
        <x-form-input name="password" label="Password" type="password" />
        <x-form-input name="password_confirmation" label="Password Confirmation" type="password" />

        <button type="submit">Register</button>
    </form>
</x-layouts.app>
