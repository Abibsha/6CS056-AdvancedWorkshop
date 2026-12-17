<x-layouts.app title="Register">

    <div class="w-full max-w-md mx-auto">

        <div class="bg-white border border-gray-200 rounded-lg shadow-sm p-6">

            <h1 class="text-2xl font-bold text-gray-900 mb-6 text-center">
                Register
            </h1>

            <form action="/register" method="POST" class="space-y-4">
                @csrf

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">
                        Name
                    </label>

                    <input
                        type="text"
                        name="name"
                        value="{{ old('name') }}"
                        required
                        class="w-full border border-gray-300 rounded-md bg-white px-3 py-2 focus:border-blue-500 focus:ring-2 focus:ring-blue-200 outline-none"
                    >

                    @error('name')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">
                        Email
                    </label>

                    <input
                        type="email"
                        name="email"
                        value="{{ old('email') }}"
                        required
                        class="w-full border border-gray-300 rounded-md bg-white px-3 py-2 focus:border-blue-500 focus:ring-2 focus:ring-blue-200 outline-none"
                    >

                    @error('email')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">
                        Password
                    </label>

                    <input
                        type="password"
                        name="password"
                        required
                        class="w-full border border-gray-300 rounded-md bg-white px-3 py-2 focus:border-blue-500 focus:ring-2 focus:ring-blue-200 outline-none"
                    >

                    @error('password')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">
                        Confirm Password
                    </label>

                    <input
                        type="password"
                        name="password_confirmation"
                        required
                        class="w-full border border-gray-300 rounded-md bg-white px-3 py-2 focus:border-blue-500 focus:ring-2 focus:ring-blue-200 outline-none"
                    >
                </div>

                <button
                    type="submit"
                    class="w-full px-4 py-2 rounded-md bg-blue-600 text-white hover:bg-blue-700 cursor-pointer"
                >
                    Register
                </button>

            </form>

            <p class="mt-4 text-sm text-center text-gray-600">
                Already have an account?
                <a href="/login" class="text-blue-600 hover:text-blue-700 font-medium">
                    Login
                </a>
            </p>

        </div>

    </div>

</x-layouts.app>
