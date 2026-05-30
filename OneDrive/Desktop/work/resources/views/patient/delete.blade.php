    @include('layouts.head')
    @include('components.header')

    <div class="max-w-lg mx-auto py-12 px-4 sm:px-6 lg:px-8">
        <div class="bg-white rounded-2xl shadow-lg p-10 text-center border border-primary/5">
            <div class="w-20 h-20 bg-red-50 rounded-full flex items-center justify-center mx-auto mb-6">
                <svg class="w-10 h-10 text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L4.082 16.5c-.77.833.192 2.5 1.732 2.5z"></path>
                </svg>
            </div>
            <h2 class="text-3xl font-bold text-primary mb-3">Delete Patient</h2>
            <p class="text-primary-light mb-2">Are you sure you want to delete <strong class="text-primary">{{ $patient->name }}</strong>?</p>
            <p class="text-red-400 text-sm font-medium mb-8">This action cannot be undone.</p>

            <form action="{{ route('patient.destroy', $patient) }}" method="POST">
                @csrf
                @method('DELETE')
                <button type="submit" class="bg-red-500 hover:bg-red-600 text-white font-semibold py-3 px-8 rounded-lg shadow-lg shadow-red-500/25 transition-all duration-200 hover:shadow-xl hover:shadow-red-500/30">Delete Patient</button>
                <a href="{{ route('patient.index') }}" class="inline-block ml-4 text-primary-light hover:text-primary font-medium transition-colors duration-200">Cancel</a>
            </form>
        </div>
    </div>
    @include('layouts.footer')
