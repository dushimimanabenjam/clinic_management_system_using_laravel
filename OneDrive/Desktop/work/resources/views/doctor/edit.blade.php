    @include('layouts.head')
    @include('components.header')

    <div class="max-w-2xl mx-auto py-10 px-4 sm:px-6 lg:px-8">
        <h1 class="text-3xl font-bold text-gray-900 mb-8">Edit Doctor</h1>

        <form action="{{ route('doctor.update', $doctor) }}" method="POST" class="bg-white rounded-xl shadow-md p-8">
            @csrf
            @method('PUT')
            <div class="space-y-6">
                <div>
                    <label for="name" class="block text-sm font-medium text-gray-700 mb-1">Name</label>
                    <input type="text" id="name" name="name" value="{{ $doctor->name }}" required class="w-full shadow-sm border border-gray-300 rounded-lg py-2.5 px-4 text-gray-700 focus:outline-none focus:ring-2 focus:ring-indigo-400 focus:border-transparent">
                </div>
                <div>
                    <label for="specialization" class="block text-sm font-medium text-gray-700 mb-1">Specialization</label>
                    <input type="text" id="specialization" name="specialization" value="{{ $doctor->specialization }}" required class="w-full shadow-sm border border-gray-300 rounded-lg py-2.5 px-4 text-gray-700 focus:outline-none focus:ring-2 focus:ring-indigo-400 focus:border-transparent">
                </div>
                <div class="flex items-center gap-4 pt-2">
                    <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white font-medium py-2.5 px-6 rounded-lg shadow transition duration-150">Update Doctor</button>
                    <a href="{{ route('doctor.index') }}" class="text-gray-500 hover:text-gray-700 font-medium">Cancel</a>
                </div>
            </div>
        </form>
    </div>
    @include('layouts.footer')
