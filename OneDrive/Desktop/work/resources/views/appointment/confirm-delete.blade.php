    @include('layouts.head')
    @include('components.header')

    <div class="max-w-lg mx-auto py-10 px-4 sm:px-6 lg:px-8">
        <div class="bg-white rounded-xl shadow-md p-8 text-center">
            <div class="text-red-500 mb-4">
                <svg class="w-16 h-16 mx-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L4.082 16.5c-.77.833.192 2.5 1.732 2.5z"></path>
                </svg>
            </div>
            <h2 class="text-2xl font-bold text-gray-900 mb-2">Delete Appointment</h2>
            <p class="text-gray-600 mb-2">Are you sure you want to delete appointment #{{ $appointment->id }}?</p>
            <p class="text-gray-500 mb-6">This action cannot be undone.</p>

            <form action="{{ route('appointment.destroy', $appointment) }}" method="POST">
                @csrf
                @method('DELETE')
                <button type="submit" class="bg-red-500 hover:bg-red-600 text-white font-medium py-2.5 px-6 rounded-lg shadow transition duration-150">Delete Appointment</button>
                <a href="{{ route('appointment.index') }}" class="inline-block ml-3 text-gray-500 hover:text-gray-700 font-medium">Cancel</a>
            </form>
        </div>
    </div>
    @include('layouts.footer')
