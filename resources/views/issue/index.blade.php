@extends('layouts.app')

@section('content')

<div class="max-w-3xl mx-auto mt-8">

    <div class="bg-white rounded-2xl shadow-xl p-8">

        <h1 class="text-3xl font-bold text-center mb-8 text-gray-800">
            📚 Issue & Return Books
        </h1>

        {{-- SUCCESS MESSAGE --}}
        @if(session('success'))
            <div id="alertBox"
                 class="mb-6 p-4 rounded-xl bg-green-100 border border-green-400 text-green-800 flex justify-between items-center animate-fade-in">
                <span>{{ session('success') }}</span>
                <button onclick="closeAlert()" class="font-bold text-lg">×</button>
            </div>
        @endif

        {{-- ERROR MESSAGE --}}
        @if(session('error'))
            <div id="alertBox"
                 class="mb-6 p-4 rounded-xl bg-red-100 border border-red-400 text-red-800 flex justify-between items-center animate-fade-in">
                <span>{{ session('error') }}</span>
                <button onclick="closeAlert()" class="font-bold text-lg">×</button>
            </div>
        @endif

        {{-- VALIDATION ERROR --}}
        @error('student_id')
            <div class="mb-4 p-3 bg-red-100 text-red-700 rounded-lg">
                {{ $message }}
            </div>
        @enderror

        {{-- Tabs --}}
        <div class="grid grid-cols-2 mb-8 bg-gray-100 rounded-xl p-1">
            <button onclick="showTab('issue')" id="issueTab"
                class="py-3 rounded-xl font-semibold transition-all duration-300 bg-black text-white">
                Issue Book
            </button>

            <button onclick="showTab('return')" id="returnTab"
                class="py-3 rounded-xl font-semibold transition-all duration-300 text-gray-600">
                Return Book
            </button>
        </div>

        {{-- ISSUE SECTION --}}
        <div id="issueSection" class="space-y-6 transition-all duration-300">

            <form method="GET" action="{{ route('issue.show') }}" class="space-y-6">

                <div>
                    <label class="block font-medium mb-2 text-gray-700">
                        Student Roll No / Name
                    </label>
                    <input type="text" name="student_id"
    class="w-full border border-gray-300 rounded-xl p-4 focus:ring-2 focus:ring-green-500 focus:outline-none"
    placeholder="Enter Roll No or Name"
    autofocus>
                </div>

                <button
                    class="w-full bg-green-600 hover:bg-green-700 text-white py-4 rounded-xl font-semibold text-lg transition duration-300 shadow-md">
                    Issue Book
                </button>
            </form>

        </div>

        {{-- RETURN SECTION --}}
        <div id="returnSection" class="hidden space-y-6 transition-all duration-300">

            <form method="GET" action="{{ route('issue.return') }}" class="space-y-6">

                <div>
                    <label class="block font-medium mb-2 text-gray-700">
                        Scan Barcode
                    </label>
                   <input type="text" name="barcode"
    class="w-full border border-gray-300 rounded-xl p-4 focus:ring-2 focus:ring-blue-500 focus:outline-none"
    placeholder="Scan or Enter Barcode"
    required
    autofocus>
                </div>

                <button
                    class="w-full bg-blue-600 hover:bg-blue-700 text-white py-4 rounded-xl font-semibold text-lg transition duration-300 shadow-md">
                    Return Book
                </button>
            </form>

        </div>

    </div>

</div>

{{-- SCRIPT --}}
<script>

function showTab(tab){
    const issueSection = document.getElementById('issueSection');
    const returnSection = document.getElementById('returnSection');
    const issueTab = document.getElementById('issueTab');
    const returnTab = document.getElementById('returnTab');

    issueSection.classList.add('hidden');
    returnSection.classList.add('hidden');

    issueTab.classList.remove('bg-black','text-white');
    returnTab.classList.remove('bg-black','text-white');

    if(tab === 'issue'){
        issueSection.classList.remove('hidden');
        issueTab.classList.add('bg-black','text-white');
    }else{
        returnSection.classList.remove('hidden');
        returnTab.classList.add('bg-black','text-white');
    }
}

function closeAlert(){
    document.getElementById('alertBox')?.remove();
}

// Auto hide alert after 5 seconds
setTimeout(() => {
    closeAlert();
}, 5000);

</script>

@endsection
