<!-- resources/views/layouts/nav.blade.php -->
<nav class="bg-gray-800 text-white shadow-md sticky top-0 z-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between h-14">
            <!-- Logo -->
            <div class="flex items-center space-x-4">
                <a href="{{ url('/') }}" class="text-xl font-semibold hover:text-indigo-400 transition">
                    Laravel Blog
                </a>
                <a href="{{ route('articles.index') }}" class="text-gray-300 hover:text-white transition">
                    Bài viết
                </a>
            </div>

            <!-- Menu bên phải -->
            <div class="flex items-center space-x-4">
                @auth
                    <a href="{{ route('articles.create') }}"
                        class="bg-indigo-600 hover:bg-indigo-700 text-white px-3 py-1.5 rounded-lg text-sm transition">
                        + Viết bài
                    </a>

                    <form method="POST" action="{{ route('logout') }}" class="inline">
                        @csrf
                        <button type="submit" class="text-gray-300 hover:text-red-400 transition text-sm font-medium">
                            Đăng xuất
                        </button>
                    </form>
                @endauth

                @guest
                    <a href="{{ route('login') }}" class="text-gray-300 hover:text-white transition text-sm font-medium">
                        Đăng nhập
                    </a>
                    <a href="{{ route('register') }}"
                        class="bg-indigo-600 hover:bg-indigo-700 text-white px-3 py-1.5 rounded-lg text-sm transition">
                        Đăng ký
                    </a>
                @endguest
            </div>
        </div>
    </div>
</nav>