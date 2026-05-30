    @include('layouts.head')
    @include('components.header')

    <div class="max-w-2xl mx-auto py-10 px-4 sm:px-6 lg:px-8">
        <div class="bg-white rounded-xl shadow-md overflow-hidden">
            <div class="bg-gradient-to-r from-indigo-500 to-purple-600 p-8">
                <h1 class="text-3xl font-bold text-white">{{ $doctor->name }}</h1>
                <p class="text-indigo-100 mt-1">{{ $doctor->specialization }}</p>
            </div>
            <div class="p-8">
                <dl class="space-y-4">
                    <div class="flex border-b border-gray-200 pb-3">
                        <dt class="w-1/3 text-gray-500 font-medium">ID</dt>
                        <dd class="w-2/3 text-gray-900">{{ $doctor->id }}</dd>
                    </div>
                    <div class="flex border-b border-gray-200 pb-3">
                        <dt class="w-1/3 text-gray-500 font-medium">Name</dt>
                        <dd class="w-2/3 text-gray-900">{{ $doctor->name }}</dd>
                    </div>
                    <div class="flex border-b border-gray-200 pb-3">
                        <dt class="w-1/3 text-gray-500 font-medium">Specialization</dt>
                        <dd class="w-2/3 text-gray-900">{{ $doctor->specialization }}</dd>
                    </div>
                </dl>
                <div class="mt-8 flex gap-3">
                    <a href="{{ route('doctor.edit', $doctor) }}" class="bg-indigo-600 hover:bg-indigo-700 text-white font-medium py-2.5 px-6 rounded-lg shadow transition duration-150">Edit</a>
                    <a href="{{ route('doctor.index') }}" class="text-gray-500 hover:text-gray-700 font-medium py-2.5">Back to List</a>
                </div>
            </div>
        </div>
    </div>
    @include('layouts.footer')
