    @include('layouts.head')
    @include('components.header')

    <div class="max-w-2xl mx-auto py-10 px-4 sm:px-6 lg:px-8">
        <h1 class="text-3xl font-bold text-gray-900 mb-8">Create Appointment</h1>

        <form action="{{ route('appointment.store') }}" method="POST" class="bg-white rounded-xl shadow-md p-8">
            @csrf
            <div class="space-y-6">
                <div>
                    <label for="patient_id" class="block text-sm font-medium text-gray-700 mb-1">Patient</label>
                    <select id="patient_id" name="patient_id" required class="w-full shadow-sm border border-gray-300 rounded-lg py-2.5 px-4 text-gray-700 focus:outline-none focus:ring-2 focus:ring-indigo-400 focus:border-transparent">
                        <option value="">Select a patient</option>
                        @foreach(\App\Models\Patient::all() as $patient)
                            <option value="{{ $patient->id }}">{{ $patient->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label for="doctor_id" class="block text-sm font-medium text-gray-700 mb-1">Doctor</label>
                    <select id="doctor_id" name="doctor_id" required class="w-full shadow-sm border border-gray-300 rounded-lg py-2.5 px-4 text-gray-700 focus:outline-none focus:ring-2 focus:ring-indigo-400 focus:border-transparent">
                        <option value="">Select a doctor</option>
                        @foreach(\App\Models\Doctor::all() as $doctor)
                            <option value="{{ $doctor->id }}">{{ $doctor->name }} - {{ $doctor->specialization }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label for="appointment_date" class="block text-sm font-medium text-gray-700 mb-1">Appointment Date & Time</label>
                    <input type="datetime-local" id="appointment_date" name="appointment_date" required class="w-full shadow-sm border border-gray-300 rounded-lg py-2.5 px-4 text-gray-700 focus:outline-none focus:ring-2 focus:ring-indigo-400 focus:border-transparent">
                </div>
                <div class="flex items-center gap-4 pt-2">
                    <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white font-medium py-2.5 px-6 rounded-lg shadow transition duration-150">Create Appointment</button>
                    <a href="{{ route('appointment.index') }}" class="text-gray-500 hover:text-gray-700 font-medium">Cancel</a>
                </div>
            </div>
        </form>
    </div>
    @include('layouts.footer')
