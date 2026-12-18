<nav class="border-b border-border px-6">
    <div class="max-w-7xl mx-auto h-16 flex items-center justify-between">
        <div>
            <a href="/ideas" class="flex gap-x-3">
                <img src="{{ asset('build/images/logo.jpeg') }}" alt="Idea" width="50">
                {{-- <img src='build/images/logo.jpeg' alt="Idea" width="50"> --}}
                <p class="text-3xl">Idea</p>
            </a>
        </div>

        <div class="flex gap-x-5 items-center">

            @auth
                <form action="/logout" method="POST">
                    @csrf
                    @method('DELETE')
                    <button>Log Out</button>
                </form>
            @endauth

            @guest
                <a href="/login">Sign In</a>
                <a href="/register" class="btn">Register</a>
            @endguest



        </div>
    </div>
</nav>
