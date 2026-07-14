@php
use App\Models\Student;
use App\Models\Notification;

$student = Student::find(session('student_id'));

$notifications = Notification::where('student_id', session('student_id'))
                ->latest()
                ->take(10)
                ->get();

$unread = Notification::where('student_id', session('student_id'))
            ->where('is_read',0)
            ->count();
@endphp


<!-- Mobile Top Bar -->
<header class="md:fixed bg-white border-b border-gray-300 px-4 py-3 flex items-center justify-between sticky top-0 z-50">

    <div>
        <span class="block text-base font-semibold text-gray-800">
            Library Dashboard
        </span>

        <span class="block text-xs text-gray-500">
            Student Portal
        </span>
    </div>

    <button onclick="toggleSidebar()"
        class="text-2xl font-bold text-gray-800 focus:outline-none active:scale-95 transition">
        ☰
    </button>

</header>



<!-- Desktop Top Bar -->
<div class="flex justify-between items-center bg-white px-6 py-4 border-b border-gray-300 sticky top-0 z-50">

    <!-- Search -->
    <form class="flex-1 relative">

     <div class="flex items-center gap-4 w-full max-w-xl relative">

    <input
        type="text"
        id="book-search"
        placeholder="Search books, author or ISBN..."
        autocomplete="off"
        class="w-full pl-10 pr-4 py-2 rounded-lg border border-gray-300
               focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">

    <i class="fa-solid fa-search absolute left-3 top-1/2 -translate-y-1/2 text-gray-400"></i>

    <div id="search-results"
         class="absolute left-0 top-full w-full mt-2 bg-white border rounded-lg shadow-lg z-[9999]">
    </div>

</div>
    </form>



    <!-- Right Section -->
    <div class="flex items-center ml-6 space-x-6">

        <!-- Notification -->
        <div class="relative">

            <button id="notification-btn" class="text-xl text-gray-700 relative">

                <i class="fa-solid fa-bell"></i>

                @if($unread > 0)
                <span id="notif-count"
                    class="absolute -top-2 -right-2 bg-red-500 text-white text-xs px-1.5 py-0.5 rounded-full">
                    {{ $unread }}
                </span>
                @endif

            </button>



            <!-- Dropdown -->
            <div id="notification-dropdown"
                class="hidden absolute right-0 mt-3 w-80 bg-white border rounded-lg shadow-lg max-h-96 overflow-y-auto z-50">

                <div class="p-3 font-semibold border-b flex justify-between">
                    Notifications

                    <button id="mark-all"
                        class="text-xs text-blue-600 hover:underline">
                        Mark all
                    </button>
                </div>


                @forelse($notifications as $n)

                <div class="p-3 border-b hover:bg-gray-50 flex justify-between">

                    <div>

                        <p class="text-sm font-semibold">
                            {{ $n->title }}
                        </p>

                        <p class="text-xs text-gray-600">
                            {{ $n->message }}
                        </p>

                        <p class="text-xs text-gray-400 mt-1">
                            {{ $n->created_at->diffForHumans() }}
                        </p>

                    </div>


                    @if(!$n->is_read)

                    <button
                        class="mark-read text-xs text-blue-600 hover:underline"
                        data-id="{{ $n->id }}">
                        Read
                    </button>

                    @endif

                </div>

                @empty

                <div class="p-3 text-sm text-gray-500">
                    No notifications
                </div>

                @endforelse

            </div>

        </div>



        <!-- Student Profile -->
        <div class="flex items-center space-x-3">

            <div class="w-10 h-10 bg-gray-300 text-gray-700 rounded-full flex items-center justify-center text-lg">
                <i class="fa-solid fa-user"></i>
            </div>

            <div>

                <p class="font-semibold text-sm">
                    {{ $student?->name ?? 'Student' }}
                </p>

                <p class="text-xs text-gray-500">
                    {{ $student?->roll_no ?? '' }}
                </p>

            </div>

        </div>

        <form action="{{ route('student.logout') }}" method="POST">
            @csrf
            <button class="text-sm px-3 py-2 rounded-lg text-red-600 hover:bg-red-50 border border-red-100">
                Logout
            </button>
        </form>

    </div>

</div>



<!-- ================= JS ================= -->

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<script>

$(document).ready(function(){

/* ================= BOOK SEARCH ================= */

$('#book-search').on('keyup', function(){

    let query = $(this).val();

    if(query.length > 0){

        $.ajax({

            url:"{{ route('student.book-availability-search') }}",
            type:"GET",
            data:{ query:query },

            success:function(data){

                $('#search-results').fadeIn();
                $('#search-results').html(data);

            }

        });

    }
    else{

        $('#search-results').fadeOut();

    }

});


/* ================= CLICK OUTSIDE SEARCH ================= */

$(document).on('click',function(e){

    if(!$(e.target).closest('#book-search').length){

        $('#search-results').fadeOut();

    }

});


/* ================= TOGGLE NOTIFICATION ================= */

$('#notification-btn').click(function(){

    $('#notification-dropdown').toggle();

});


/* ================= MARK ONE AS READ ================= */

$('.mark-read').click(function(){

    let id = $(this).data('id');
    let btn = $(this);

    $.ajax({

        url:'/notification/read/'+id,
        type:'POST',
        data:{
            _token:'{{ csrf_token() }}'
        },

        success:function(){

            btn.remove();

            let count = $('#notif-count').text();

            if(count > 1){
                $('#notif-count').text(count-1);
            }else{
                $('#notif-count').remove();
            }

        }

    });

});


/* ================= MARK ALL ================= */

$('#mark-all').click(function(){

    $.ajax({

        url:'/notification/read-all',
        type:'POST',

        data:{
            _token:'{{ csrf_token() }}'
        },

        success:function(){

            $('#notif-count').remove();
            $('.mark-read').remove();

        }

    });

});

});

</script>
