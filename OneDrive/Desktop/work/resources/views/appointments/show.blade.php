    @include('layouts.head')
    @include('components.header')

    <div class="max-w-2xl mx-auto py-10 px-4 sm:px-6 lg:px-8">
        <div class="bg-white rounded-xl shadow-md p-8">
            <h1 class="text-3xl font-bold text-gray-900 mb-6">Appointment #{{ $appointment->id }}</h1>
            <dl class="space-y-4">
                <div class="flex border-b border-gray-200 pb-3">
                    <dt class="w-1/3 text-gray-500 font-medium">Patient</dt>
                    <dd class="w-2/3 text-gray-900">{{ $appointment->patient->name ?? 'N/A' }}</dd>
                </div>
                <div class="flex border-b border-gray-200 pb-3">
                    <dt class="w-1/3 text-gray-500 font-medium">Doctor</dt>
                    <dd class="w-2/3 text-gray-900">{{ $appointment->doctor->name ?? 'N/A' }}</dd>
                </div>
                <div class="flex border-b border-gray-200 pb-3">
                    <dt class="w-1/3 text-gray-500 font-medium">Date & Time</dt>
                    <dd class="w-2/3 text-gray-900">{{ \Carbon\Carbon::parse($appointment->appointment_date)->format('F d, Y h:i A') }}</dd>
                </div>
            </dl>
            <div class="mt-8 flex gap-3">
                <a href="{{ route('appointment.edit', $appointment) }}" class="bg-indigo-600 hover:bg-indigo-700 text-white font-medium py-2.5 px-6 rounded-lg shadow transition duration-150">Edit</a>
                <a href="{{ route('appointment.index') }}" class="text-gray-500 hover:text-gray-700 font-medium py-2.5">Back to List</a>
            </div>
        </div>
    </div>
    @include('layouts.footer')
