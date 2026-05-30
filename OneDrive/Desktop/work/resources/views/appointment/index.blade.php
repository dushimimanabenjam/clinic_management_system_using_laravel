    @include('layouts.head')
    @include('components.header')

    <div class="max-w-7xl mx-auto py-10 px-4 sm:px-6 lg:px-8">
        @if(session('success'))
            <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 rounded-lg mb-6 shadow-sm">
                {{ session('success') }}
            </div>
        @endif

        <div class="flex items-center justify-between mb-8">
            <h1 class="text-3xl font-bold text-gray-900">Appointments</h1>
            <a href="{{ route('appointment.create') }}" class="bg-indigo-600 hover:bg-indigo-700 text-white font-medium py-2.5 px-5 rounded-lg shadow transition duration-150">+ New Appointment</a>
        </div>

        <form method="GET" action="{{ route('appointment.index') }}" class="mb-8">
            <div class="flex gap-3">
                <input type="text" name="search" placeholder="Search by ID or patient name..." value="{{ request('search') }}" class="flex-1 shadow-sm border border-gray-300 rounded-lg py-2.5 px-4 text-gray-700 focus:outline-none focus:ring-2 focus:ring-indigo-400 focus:border-transparent">
                <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white font-medium py-2.5 px-6 rounded-lg shadow transition duration-150">Search</button>
                @if(request('search'))
                    <a href="{{ route('appointment.index') }}" class="inline-flex items-center text-gray-500 hover:text-gray-700 font-medium">Clear</a>
                @endif
            </div>
        </form>

        @forelse($appointments as $appointment)
            <div class="bg-white rounded-xl shadow-md hover:shadow-lg transition-shadow duration-200 p-6 mb-4">
                <div class="flex items-center justify-between">
                    <div>
                        <h3 class="text-xl font-semibold text-gray-900">Appointment #{{ $appointment->id }}</h3>
                        <p class="text-gray-600 mt-1">Patient: <span class="font-medium">{{ $appointment->patient->name ?? 'N/A' }}</span></p>
                        <p class="text-gray-600">Doctor: <span class="font-medium">{{ $appointment->doctor->name ?? 'N/A' }}</span></p>
                        <p class="text-gray-600">Date: <span class="font-medium">{{ \Carbon\Carbon::parse($appointment->appointment_date)->format('M d, Y h:i A') }}</span></p>
                    </div>
                    <div class="flex gap-3">
                        <a href="{{ route('appointment.edit', $appointment) }}" class="text-indigo-600 hover:text-indigo-800 font-medium">Edit</a>
                        <a href="{{ route('appointment.confirm-delete', $appointment) }}" class="text-red-500 hover:text-red-700 font-medium">Delete</a>
                    </div>
                </div>
            </div>
        @empty
            <div class="bg-white rounded-xl shadow-md p-12 text-center">
                <p class="text-gray-500 text-lg">No appointments found.</p>
                <a href="{{ route('appointment.create') }}" class="inline-block mt-4 text-indigo-600 hover:text-indigo-800 font-medium">Create the first appointment</a>
            </div>
        @endforelse
    </div>
 @include('layouts.footer')
