<aside class="w-64 bg-white border-r shadow-sm h-screen flex flex-col">

    <!-- Logo -->
    <div class="p-5 text-lg font-semibold border-b flex items-center gap-2">
        📚 Library System
    </div>

    <!-- Navigation -->
    <nav class="mt-4 space-y-1 px-2">

        <a href="{{ route('student.dashboard') }}"
            class="flex items-center gap-3 px-4 py-3 rounded-lg transition
           {{ request()->routeIs('student.dashboard')
               ? 'bg-indigo-50 text-indigo-600'
               : 'text-gray-600 hover:bg-gray-100' }}">

            <i class="fa-solid fa-house"></i>
            Dashboard
        </a>

        <a href="{{ route('student.my-books') }}"
            class="flex items-center gap-3 px-4 py-3 rounded-lg transition
           {{ request()->routeIs('student.my-books')
               ? 'bg-indigo-50 text-indigo-600'
               : 'text-gray-600 hover:bg-gray-100' }}">

            <i class="fa-solid fa-book"></i>
            My Books
        </a>

        <a href="{{ route('student.notifications') }}"
            class="flex items-center gap-3 px-4 py-3 rounded-lg transition
           {{ request()->routeIs('student.notifications')
               ? 'bg-indigo-50 text-indigo-600'
               : 'text-gray-600 hover:bg-gray-100' }}">

            <i class="fa-solid fa-bell"></i>
            Notices
        </a>

        <a href="{{ route('student.request-books') }}"
            class="flex items-center gap-3 px-4 py-3 rounded-lg transition
           {{ request()->routeIs('student.request-books')
               ? 'bg-indigo-50 text-indigo-600'
               : 'text-gray-600 hover:bg-gray-100' }}">

            <i class="fa-solid fa-plus"></i>
            Request Book
        </a>

        <a href="{{ route('student.change-password') }}"
            class="flex items-center gap-3 px-4 py-3 rounded-lg transition
           {{ request()->routeIs('student.change-password')
               ? 'bg-indigo-50 text-indigo-600'
               : 'text-gray-600 hover:bg-gray-100' }}">

            <i class="fa-solid fa-key"></i>
            Change Password
        </a>

    </nav>

    <div class="mt-auto p-3 border-t">
        <form action="{{ route('student.logout') }}" method="POST">
            @csrf
            <button class="w-full flex items-center gap-3 px-4 py-3 rounded-lg text-red-600 hover:bg-red-50 transition">
                <i class="fa-solid fa-right-from-bracket"></i>
                Logout
            </button>
        </form>
    </div>

</aside>
