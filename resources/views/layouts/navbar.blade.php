<nav class="bg-white shadow p-4 flex justify-between">

    <div>
        Dashboard
    </div>

    <div>

        <span class="mr-4">
            {{ Auth::user()->name }}
        </span>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button class="text-red-600">
                Logout
            </button>
        </form>

    </div>

</nav>