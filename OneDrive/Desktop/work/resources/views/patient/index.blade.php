    @include('layouts.head')
    @include('components.header')

    <div class="max-w-7xl mx-auto py-12 px-4 sm:px-6 lg:px-8">
        @if(session('success'))
            <div class="bg-gradient-to-r from-secondary/10 to-secondary/5 border-l-4 border-secondary text-secondary-dark p-4 rounded-lg mb-8 shadow-sm">
                {{ session('success') }}
            </div>
        @endif

        <div class="flex items-center justify-between mb-10">
            <div>
                <h1 class="text-4xl font-bold text-primary">Patients</h1>
                <p class="text-primary-light mt-1">Manage your patient records</p>
            </div>
            <a href="{{ route('patient.create') }}" class="bg-secondary hover:bg-secondary-dark text-white font-semibold py-3 px-6 rounded-lg shadow-lg shadow-secondary/25 transition-all duration-200 hover:shadow-xl hover:shadow-secondary/30">+ New Patient</a>
        </div>

        <form method="GET" action="{{ route('patient.index') }}" class="mb-10">
            <div class="flex gap-3">
                <input type="text" name="search" placeholder="Search by ID or name..." value="{{ request('search') }}" class="flex-1 shadow-sm border border-primary/10 rounded-lg py-3 px-4 text-primary bg-white placeholder-primary-light/50 focus:outline-none focus:ring-2 focus:ring-secondary focus:border-transparent transition-all duration-200">
                <button type="submit" class="bg-primary hover:bg-primary-dark text-white font-semibold py-3 px-8 rounded-lg shadow transition-all duration-200">Search</button>
                @if(request('search'))
                    <a href="{{ route('patient.index') }}" class="inline-flex items-center text-primary-light hover:text-primary font-medium">Clear</a>
                @endif
            </div>
        </form>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            @forelse($patients as $patient)
                <div class="bg-white rounded-2xl shadow-lg hover:shadow-xl transition-all duration-300 overflow-hidden border border-primary/5 group">
                    <div class="bg-gradient-to-r from-primary to-primary-light p-5 relative overflow-hidden">
                        <div class="absolute top-0 right-0 w-32 h-32 bg-white/5 rounded-full -translate-y-1/2 translate-x-1/2"></div>
                        <div class="absolute bottom-0 left-0 w-24 h-24 bg-white/5 rounded-full translate-y-1/2 -translate-x-1/2"></div>
                        <h3 class="text-xl font-bold text-white relative">{{ $patient->name }}</h3>
                    </div>
                    <div class="p-6">
                        <div class="flex items-center gap-2 text-primary-light mb-2">
                            <svg class="w-4 h-4 text-secondary" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path>
                            </svg>
                            <span class="font-medium text-primary">Phone:</span>
                            <span class="text-primary-light">{{ $patient->phone_number }}</span>
                        </div>
                        <div class="flex gap-4 mt-6 pt-5 border-t border-primary/5">
                            <a href="{{ route('patient.edit', $patient) }}" class="text-secondary hover:text-secondary-dark font-semibold text-sm transition-colors duration-200">Edit</a>
                            <a href="{{ route('patient.confirm-delete', $patient) }}" class="text-red-400 hover:text-red-600 font-semibold text-sm transition-colors duration-200">Delete</a>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-span-full bg-white rounded-2xl shadow-lg p-16 text-center border border-primary/5">
                    <div class="w-20 h-20 bg-accent rounded-full flex items-center justify-center mx-auto mb-6">
                        <svg class="w-10 h-10 text-primary-light" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"></path>
                        </svg>
                    </div>
                    <p class="text-primary-light text-lg font-medium mb-2">No patients found</p>
                    <p class="text-primary-light/60 mb-6">Get started by adding your first patient record.</p>
                    <a href="{{ route('patient.create') }}" class="inline-block bg-secondary hover:bg-secondary-dark text-white font-semibold py-3 px-8 rounded-lg shadow-lg shadow-secondary/25 transition-all duration-200">Add the first patient</a>
                </div>
            @endforelse
        </div>
    </div>
    @include('layouts.footer')
