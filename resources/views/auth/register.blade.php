<x-layouts.app title="Register">
    <div class="mx-auto flex min-h-[60vh] w-full max-w-md items-center">
        <section class="w-full rounded-lg border border-gray-200 bg-white p-5 shadow-sm sm:p-8">
            <h1 class="mb-6 text-2xl font-bold tracking-tight text-gray-900">Register</h1>

            <form method="POST" action="{{ route('register') }}" class="space-y-5">
                @csrf

                <x-form-input name="name" label="Name" :value="old('name')" />
                <x-form-input name="email" label="Email" type="email" :value="old('email')" />
                <x-form-input name="password" label="Password" type="password" />
                <x-form-input name="password_confirmation" label="Password Confirmation" type="password" />

                <button type="submit" class="inline-flex w-full cursor-pointer items-center justify-center rounded-md bg-blue-600 px-4 py-2.5 text-sm font-semibold text-white transition-colors hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2">
                    Register
                </button>
            </form>

            <p class="mt-5 text-center text-sm text-gray-600">
                Already have an account?
                <a href="{{ route('login') }}" class="font-medium text-blue-700 underline-offset-4 hover:underline">Login</a>
            </p>
        </section>
    </div>
</x-layouts.app>
