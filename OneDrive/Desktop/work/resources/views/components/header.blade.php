@auth
<nav class="bg-gradient-to-r from-primary to-primary-dark shadow-lg shadow-primary/20">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between h-16">
            <div class="flex items-center space-x-8">
                <a href="{{ route('home') }}" class="text-white font-bold text-lg tracking-wide">Clinic Manager</a>
                <div class="hidden md:flex space-x-6">
                    <a href="{{ route('patient.index') }}" class="text-white/70 hover:text-white px-3 py-2 rounded-md text-sm font-medium transition duration-150 {{ request()->routeIs('patient.*') ? 'bg-white/10 text-white' : '' }}">Patients</a>
                    <a href="{{ route('doctor.index') }}" class="text-white/70 hover:text-white px-3 py-2 rounded-md text-sm font-medium transition duration-150 {{ request()->routeIs('doctor.*') ? 'bg-white/10 text-white' : '' }}">Doctors</a>
                    <a href="{{ route('appointment.index') }}" class="text-white/70 hover:text-white px-3 py-2 rounded-md text-sm font-medium transition duration-150 {{ request()->routeIs('appointment.*') ? 'bg-white/10 text-white' : '' }}">Appointments</a>
                </div>
            </div>
            <div class="flex items-center space-x-4">
                <span class="text-white/60 text-sm hidden md:inline">{{ Auth::user()->name }} ({{ ucfirst(Auth::user()->role) }})</span>
                <form action="{{ route('logout') }}" method="POST" class="inline">
                    @csrf
                    <button type="submit" class="bg-white/10 hover:bg-white/20 text-white text-sm font-medium py-2 px-4 rounded-lg transition duration-150">Logout</button>
                </form>
                <div class="md:hidden">
                    <button id="mobile-menu-btn" class="text-white focus:outline-none">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                        </svg>
                    </button>
                </div>
            </div>
        </div>
    </div>
    <div id="mobile-menu" class="hidden md:hidden">
        <div class="px-2 pt-2 pb-3 space-y-1 sm:px-3">
            <a href="{{ route('patient.index') }}" class="text-white/70 hover:text-white block px-3 py-2 rounded-md text-base font-medium {{ request()->routeIs('patient.*') ? 'bg-white/10 text-white' : '' }}">Patients</a>
            <a href="{{ route('doctor.index') }}" class="text-white/70 hover:text-white block px-3 py-2 rounded-md text-base font-medium {{ request()->routeIs('doctor.*') ? 'bg-white/10 text-white' : '' }}">Doctors</a>
            <a href="{{ route('appointment.index') }}" class="text-white/70 hover:text-white block px-3 py-2 rounded-md text-base font-medium {{ request()->routeIs('appointment.*') ? 'bg-white/10 text-white' : '' }}">Appointments</a>
            <div class="border-t border-white/10 pt-2 mt-2">
                <span class="text-white/60 block px-3 py-2 text-sm">{{ Auth::user()->name }} ({{ ucfirst(Auth::user()->role) }})</span>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="text-white/70 hover:text-white block px-3 py-2 rounded-md text-base font-medium w-full text-left">Logout</button>
                </form>
            </div>
        </div>
    </div>
</nav>
@endauth

<script>
    document.getElementById('mobile-menu-btn')?.addEventListener('click', function () {
        document.getElementById('mobile-menu').classList.toggle('hidden');
    });
</script>
