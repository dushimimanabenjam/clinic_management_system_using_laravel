    @include('layouts.head')
    @include('components.header')

    <div class="max-w-2xl mx-auto py-12 px-4 sm:px-6 lg:px-8">
        <div class="mb-10">
            <h1 class="text-4xl font-bold text-primary">Edit Patient</h1>
            <p class="text-primary-light mt-1">Update patient information</p>
        </div>

        <form action="{{ route('patient.update', $patient) }}" method="POST" class="bg-white rounded-2xl shadow-lg p-8 border border-primary/5">
            @csrf
            @method('PUT')
            <div class="space-y-6">
                <div>
                    <label for="name" class="block text-sm font-semibold text-primary mb-2">Name</label>
                    <input type="text" id="name" name="name" value="{{ $patient->name }}" required class="w-full shadow-sm border border-primary/10 rounded-lg py-3 px-4 text-primary bg-white placeholder-primary-light/50 focus:outline-none focus:ring-2 focus:ring-secondary focus:border-transparent transition-all duration-200">
                </div>
                <div>
                    <label for="phone_number" class="block text-sm font-semibold text-primary mb-2">Phone Number</label>
                    <input type="text" id="phone_number" name="phone_number" value="{{ $patient->phone_number }}" required class="w-full shadow-sm border border-primary/10 rounded-lg py-3 px-4 text-primary bg-white placeholder-primary-light/50 focus:outline-none focus:ring-2 focus:ring-secondary focus:border-transparent transition-all duration-200">
                </div>
                <div class="flex items-center gap-4 pt-4 border-t border-primary/5">
                    <button type="submit" class="bg-secondary hover:bg-secondary-dark text-white font-semibold py-3 px-8 rounded-lg shadow-lg shadow-secondary/25 transition-all duration-200 hover:shadow-xl hover:shadow-secondary/30">Update Patient</button>
                    <a href="{{ route('patient.index') }}" class="text-primary-light hover:text-primary font-medium transition-colors duration-200">Cancel</a>
                </div>
            </div>
        </form>
    </div>
    @include('layouts.footer')

