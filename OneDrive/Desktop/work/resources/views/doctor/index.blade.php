    @include('layouts.head')
    @include('components.header')

    <div class="max-w-7xl mx-auto py-10 px-4 sm:px-6 lg:px-8">
        @if(session('success'))
            <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 rounded-lg mb-6 shadow-sm">
                {{ session('success') }}
            </div>
        @endif

        <div class="flex items-center justify-between mb-8">
            <h1 class="text-3xl font-bold text-gray-900">Doctors</h1>
            <a href="{{ route('doctor.create') }}" class="bg-indigo-600 hover:bg-indigo-700 text-white font-medium py-2.5 px-5 rounded-lg shadow transition duration-150">+ New Doctor</a>
        </div>

        <form method="GET" action="{{ route('doctor.index') }}" class="mb-8">
            <div class="flex gap-3">
                <input type="text" name="search" placeholder="Search by ID, name, or specialization..." value="{{ request('search') }}" class="flex-1 shadow-sm border border-gray-300 rounded-lg py-2.5 px-4 text-gray-700 focus:outline-none focus:ring-2 focus:ring-indigo-400 focus:border-transparent">
                <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white font-medium py-2.5 px-6 rounded-lg shadow transition duration-150">Search</button>
                @if(request('search'))
                    <a href="{{ route('doctor.index') }}" class="inline-flex items-center text-gray-500 hover:text-gray-700 font-medium">Clear</a>
                @endif
            </div>
        </form>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @forelse($doctors as $doctor)
                <div class="bg-white rounded-xl shadow-md hover:shadow-lg transition-shadow duration-200 overflow-hidden">
                    <div class="bg-gradient-to-r from-indigo-500 to-purple-600 p-4">
                        <h3 class="text-xl font-bold text-white">{{ $doctor->name }}</h3>
                    </div>
                    <div class="p-5">
                        <p class="text-gray-600 mb-1"><span class="font-medium">Specialization:</span> {{ $doctor->specialization }}</p>
                        <div class="flex gap-3 mt-4 pt-4 border-t border-gray-100">
                            <a href="{{ route('doctor.edit', $doctor) }}" class="text-indigo-600 hover:text-indigo-800 font-medium text-sm">Edit</a>
                            <a href="{{ route('doctor.confirm-delete', $doctor) }}" class="text-red-500 hover:text-red-700 font-medium text-sm">Delete</a>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-span-full bg-white rounded-xl shadow-md p-12 text-center">
                    <p class="text-gray-500 text-lg">No doctors found.</p>
                    <a href="{{ route('doctor.create') }}" class="inline-block mt-4 text-indigo-600 hover:text-indigo-800 font-medium">Add the first doctor</a>
                </div>
            @endforelse
        </div>
    </div>
 @include('layouts.footer')
