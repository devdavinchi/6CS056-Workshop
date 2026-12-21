<x-layouts.app title="Login">
    <div class="w-full max-w-md mx-auto bg-white border border-gray-200 rounded-lg shadow-sm p-6">
        <h1 class="text-2xl font-bold text-gray-900 mb-6">Login</h1>

        <form action="{{ route('login.attempt') }}" method="POST" class="space-y-4">
            @csrf

            <x-form-input name="email" label="Email" type="email" required autofocus />
            <x-form-input name="password" label="Password" type="password" required />

            <button type="submit"
                    class="w-full inline-flex items-center justify-center rounded-md bg-blue-600 px-4 py-2 text-sm font-medium text-white shadow-xs hover:bg-blue-700 cursor-pointer transition">
                Login
            </button>
        </form>

        <p class="mt-4 text-sm text-center text-gray-600">
            Don't have an account?
            <a href="{{ route('register') }}" class="text-blue-600 hover:underline font-medium">Register</a>
        </p>
    </div>
</x-layouts.app>
