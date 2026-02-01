<nav x-data="{ open: false }" class="bg-gradient-to-r from-gray-900 to-gray-800 dark:from-gray-900 dark:to-gray-800 border-b border-gray-800 dark:border-gray-700 shadow-lg">
    <!-- Primary Navigation Menu -->
    <div class="max-w-8xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-20">

            <!-- LEFT SIDE -->
            <div class="flex items-center">
                <!-- Logo with Animation -->
                <div class="shrink-0 flex items-center">
                    <a href="{{ route('dashboard') }}" class="flex items-center gap-3 group">
                        <div class="relative">
                            <x-application-logo class="block h-10 w-auto fill-current text-blue-400 transform group-hover:scale-110 transition-transform duration-300" />
                            <div class="absolute inset-0 bg-blue-400/10 rounded-full blur-sm group-hover:blur-md transition-all duration-300"></div>
                        </div>
                        <div class="flex flex-col">
                            <span class="font-bold text-xl bg-gradient-to-r from-blue-400 to-cyan-400 bg-clip-text text-transparent">
                                SmartPark
                            </span>
                            <span class="text-xs text-gray-400 font-medium">
                                Intelligent Parking System
                            </span>
                        </div>
                    </a>
                </div>

                <!-- Desktop Navigation Menu -->
                <div class="hidden space-x-1 sm:-my-px sm:ms-10 sm:flex items-center">
                    <!-- Dashboard -->
                    <x-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')" class="group relative">
                        <div class="flex items-center gap-2 px-4 py-3 rounded-xl transition-all duration-300 
                            {{ request()->routeIs('dashboard') 
                                ? 'bg-gradient-to-r from-blue-600/20 to-cyan-600/20 text-blue-400 shadow-lg shadow-blue-500/10' 
                                : 'hover:bg-gray-800/50 text-gray-300 hover:text-white' }}">
                            <div class="text-lg">🚗</div>
                            <span class="font-medium">Dashboard</span>
                            @if(request()->routeIs('dashboard'))
                            <div class="absolute -bottom-1 left-1/2 transform -translate-x-1/2 w-3 h-1 bg-blue-400 rounded-full"></div>
                            @endif
                        </div>
                    </x-nav-link>

                    <!-- RFID Cards -->
                    <x-nav-link :href="route('cards.index')" :active="request()->routeIs('cards.*')" class="group relative">
                        <div class="flex items-center gap-2 px-4 py-3 rounded-xl transition-all duration-300 
                            {{ request()->routeIs('cards.*') 
                                ? 'bg-gradient-to-r from-purple-600/20 to-pink-600/20 text-purple-400 shadow-lg shadow-purple-500/10' 
                                : 'hover:bg-gray-800/50 text-gray-300 hover:text-white' }}">
                            <div class="text-lg">🪪</div>
                            <span class="font-medium">RFID Cards</span>
                            @if(request()->routeIs('cards.*'))
                            <div class="absolute -bottom-1 left-1/2 transform -translate-x-1/2 w-3 h-1 bg-purple-400 rounded-full"></div>
                            @endif
                        </div>
                    </x-nav-link>

                    <!-- Divider -->
                    <div class="h-6 w-px bg-gray-700 mx-2"></div>

                    <!-- Sensor Status Badge -->
                    @php
                        $sensorData = \App\Models\DhtReading::latest()->first();
                        $isSensorOnline = $sensorData && $sensorData->updated_at->diffInMinutes(now()) < 5;
                    @endphp
                    <div class="flex items-center gap-2 px-3 py-1.5 rounded-lg bg-gray-800/50 backdrop-blur-sm">
                        <div class="w-2 h-2 rounded-full {{ $isSensorOnline ? 'bg-green-400 animate-pulse' : 'bg-red-400' }}"></div>
                        <span class="text-xs font-medium text-gray-300">
                            Sensor: <span class="{{ $isSensorOnline ? 'text-green-400' : 'text-red-400' }}">
                                {{ $isSensorOnline ? 'ONLINE' : 'OFFLINE' }}
                            </span>
                        </span>
                    </div>
                </div>
            </div>

            <!-- RIGHT SIDE -->
            <div class="hidden sm:flex sm:items-center sm:ms-6">
                <!-- User Dropdown -->
                <x-dropdown align="right" width="56">
                    <x-slot name="trigger">
                        <button class="group flex items-center gap-3 px-4 py-2.5 rounded-xl bg-gray-800/50 hover:bg-gray-700/70 
                                      backdrop-blur-sm border border-gray-700 hover:border-gray-600 
                                      transition-all duration-300 focus:outline-none focus:ring-2 focus:ring-blue-500/30">
                            <!-- User Avatar -->
                            <div class="relative">
                                <div class="w-9 h-9 rounded-full bg-gradient-to-r from-blue-500 to-cyan-500 
                                            flex items-center justify-center text-white font-bold text-sm 
                                            shadow-lg shadow-blue-500/30">
                                    {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                                </div>
                                <div class="absolute -bottom-0.5 -right-0.5 w-3 h-3 bg-green-400 
                                            rounded-full border-2 border-gray-900"></div>
                            </div>
                            
                            <!-- User Info -->
                            <div class="text-left">
                                <div class="font-semibold text-white text-sm">{{ Auth::user()->name }}</div>
                                <div class="text-xs text-gray-400">{{ Auth::user()->email }}</div>
                            </div>
                            
                            <!-- Dropdown Icon -->
                            <svg class="w-4 h-4 text-gray-400 group-hover:text-gray-300 transition-colors duration-200" 
                                 fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                                      d="M19 9l-7 7-7-7" />
                            </svg>
                        </button>
                    </x-slot>

                    <x-slot name="content">
                        <div class="py-2 px-3 border-b border-gray-700">
                            <div class="font-medium text-white">Signed in as</div>
                            <div class="text-sm text-gray-400 truncate">{{ Auth::user()->email }}</div>
                        </div>
                        
                        <div class="py-1">
                            <x-dropdown-link :href="route('profile.edit')" class="group flex items-center gap-3 px-4 py-3 hover:bg-gray-700/50 transition-colors duration-200">
                                <div class="w-8 h-8 rounded-lg bg-blue-500/10 flex items-center justify-center 
                                            group-hover:bg-blue-500/20 transition-colors duration-200">
                                    <span class="text-blue-400">👤</span>
                                </div>
                                <div>
                                    <div class="font-medium text-white">Profile Settings</div>
                                    <div class="text-xs text-gray-400">Manage your account</div>
                                </div>
                            </x-dropdown-link>

                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <x-dropdown-link :href="route('logout')" 
                                    onclick="event.preventDefault(); this.closest('form').submit();"
                                    class="group flex items-center gap-3 px-4 py-3 hover:bg-red-500/10 transition-colors duration-200">
                                    <div class="w-8 h-8 rounded-lg bg-red-500/10 flex items-center justify-center 
                                                group-hover:bg-red-500/20 transition-colors duration-200">
                                        <span class="text-red-400">🚪</span>
                                    </div>
                                    <div>
                                        <div class="font-medium text-white">Logout</div>
                                        <div class="text-xs text-gray-400">End your session</div>
                                    </div>
                                </x-dropdown-link>
                            </form>
                        </div>
                    </x-slot>
                </x-dropdown>
            </div>

            <!-- Mobile Hamburger Menu -->
            <div class="flex items-center sm:hidden">
                <button @click="open = !open"
                    class="relative p-2 rounded-lg bg-gray-800/50 hover:bg-gray-700/70 
                           backdrop-blur-sm border border-gray-700 hover:border-gray-600 
                           transition-all duration-300 focus:outline-none focus:ring-2 focus:ring-blue-500/30">
                    <!-- Hamburger Icon -->
                    <div class="w-6 h-5 relative">
                        <span :class="{'rotate-45 translate-y-2': open, 'translate-y-0': !open}"
                              class="absolute block w-full h-0.5 bg-gray-300 rounded transform transition-all duration-300"></span>
                        <span :class="{'opacity-0': open, 'opacity-100': !open}"
                              class="absolute block w-full h-0.5 bg-gray-300 rounded transform transition-all duration-300 translate-y-2"></span>
                        <span :class="{'-rotate-45 translate-y-2': open, 'translate-y-4': !open}"
                              class="absolute block w-full h-0.5 bg-gray-300 rounded transform transition-all duration-300"></span>
                    </div>
                </button>
            </div>
        </div>
    </div>

    <!-- Mobile Menu Overlay -->
    <div :class="{'block': open, 'hidden': !open}" 
         class="fixed inset-0 z-40 sm:hidden"
         x-show="open"
         x-transition:enter="transition ease-out duration-300"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="transition ease-in duration-200"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0"
         @click="open = false">
        <div class="absolute inset-0 bg-black/60 backdrop-blur-sm"></div>
    </div>

    <!-- Mobile Menu Panel -->
    <div :class="{'translate-x-0': open, '-translate-x-full': !open}"
         class="fixed inset-y-0 left-0 z-50 w-80 bg-gradient-to-b from-gray-900 to-gray-800 
                shadow-2xl transform transition-transform duration-300 ease-in-out sm:hidden"
         x-show="open"
         @click.away="open = false">
        
        <!-- Mobile Menu Header -->
        <div class="p-6 border-b border-gray-700">
            <div class="flex items-center gap-3 mb-6">
                <div class="w-12 h-12 rounded-xl bg-gradient-to-r from-blue-500 to-cyan-500 
                            flex items-center justify-center shadow-lg shadow-blue-500/30">
                    <x-application-logo class="block h-7 w-auto fill-current text-white" />
                </div>
                <div>
                    <div class="font-bold text-xl text-white">SmartPark</div>
                    <div class="text-sm text-gray-400">Intelligent Parking</div>
                </div>
            </div>
            
            <!-- User Info Mobile -->
            <div class="flex items-center gap-3 p-3 rounded-lg bg-gray-800/50">
                <div class="w-10 h-10 rounded-full bg-gradient-to-r from-blue-500 to-cyan-500 
                            flex items-center justify-center text-white font-bold shadow-lg">
                    {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                </div>
                <div>
                    <div class="font-semibold text-white">{{ Auth::user()->name }}</div>
                    <div class="text-xs text-gray-400">{{ Auth::user()->email }}</div>
                </div>
            </div>
        </div>

        <!-- Mobile Navigation Links -->
        <div class="p-4 space-y-2">
            <x-responsive-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')" 
                class="group flex items-center gap-3 px-4 py-4 rounded-xl transition-all duration-300
                       {{ request()->routeIs('dashboard') 
                          ? 'bg-gradient-to-r from-blue-600/30 to-cyan-600/30 border-l-4 border-blue-400 text-white' 
                          : 'hover:bg-gray-800/50 text-gray-300 hover:text-white' }}">
                <div class="w-10 h-10 rounded-lg bg-blue-500/10 flex items-center justify-center 
                           group-hover:bg-blue-500/20 transition-colors duration-200">
                    <span class="text-xl">🚗</span>
                </div>
                <div>
                    <div class="font-medium">Dashboard</div>
                    <div class="text-xs text-gray-400">Monitoring system</div>
                </div>
            </x-responsive-nav-link>

            <x-responsive-nav-link :href="route('cards.index')" :active="request()->routeIs('cards.*')" 
                class="group flex items-center gap-3 px-4 py-4 rounded-xl transition-all duration-300
                       {{ request()->routeIs('cards.*') 
                          ? 'bg-gradient-to-r from-purple-600/30 to-pink-600/30 border-l-4 border-purple-400 text-white' 
                          : 'hover:bg-gray-800/50 text-gray-300 hover:text-white' }}">
                <div class="w-10 h-10 rounded-lg bg-purple-500/10 flex items-center justify-center 
                           group-hover:bg-purple-500/20 transition-colors duration-200">
                    <span class="text-xl">🪪</span>
                </div>
                <div>
                    <div class="font-medium">RFID Cards</div>
                    <div class="text-xs text-gray-400">Manage access cards</div>
                </div>
            </x-responsive-nav-link>
        </div>

        <!-- Mobile Menu Footer -->
        <div class="absolute bottom-0 left-0 right-0 p-6 border-t border-gray-700">
            <div class="space-y-3">
                <x-responsive-nav-link :href="route('profile.edit')" 
                    class="flex items-center gap-3 px-4 py-3 rounded-lg hover:bg-gray-800/50 transition-colors duration-200">
                    <div class="w-8 h-8 rounded-lg bg-blue-500/10 flex items-center justify-center">
                        <span class="text-blue-400">👤</span>
                    </div>
                    <span class="text-gray-300">Profile Settings</span>
                </x-responsive-nav-link>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <x-responsive-nav-link :href="route('logout')"
                        onclick="event.preventDefault(); this.closest('form').submit();"
                        class="flex items-center gap-3 px-4 py-3 rounded-lg hover:bg-red-500/10 transition-colors duration-200">
                        <div class="w-8 h-8 rounded-lg bg-red-500/10 flex items-center justify-center">
                            <span class="text-red-400">🚪</span>
                        </div>
                        <span class="text-gray-300">Logout</span>
                    </x-responsive-nav-link>
                </form>
            </div>
        </div>
    </div>
</nav>

<style>
    /* Custom scrollbar for dropdown */
    .dropdown-content {
        scrollbar-width: thin;
        scrollbar-color: rgba(156, 163, 175, 0.3) transparent;
    }

    .dropdown-content::-webkit-scrollbar {
        width: 6px;
    }

    .dropdown-content::-webkit-scrollbar-track {
        background: transparent;
    }

    .dropdown-content::-webkit-scrollbar-thumb {
        background-color: rgba(156, 163, 175, 0.3);
        border-radius: 3px;
    }

    /* Smooth transitions */
    * {
        transition-property: color, background-color, border-color, transform, opacity;
        transition-timing-function: cubic-bezier(0.4, 0, 0.2, 1);
        transition-duration: 200ms;
    }

    /* Glow effects */
    .glow {
        box-shadow: 0 0 20px rgba(59, 130, 246, 0.3);
    }

    /* Gradient borders */
    .gradient-border {
        border: 2px solid transparent;
        background: linear-gradient(theme('colors.gray.900'), theme('colors.gray.900')) padding-box,
                    linear-gradient(135deg, theme('colors.blue.500'), theme('colors.cyan.500')) border-box;
    }
</style>

<script>
    // Add ripple effect to buttons
    document.addEventListener('DOMContentLoaded', function() {
        const buttons = document.querySelectorAll('button, .btn-effect');
        
        buttons.forEach(button => {
            button.addEventListener('click', function(e) {
                const ripple = document.createElement('span');
                const rect = this.getBoundingClientRect();
                const size = Math.max(rect.width, rect.height);
                const x = e.clientX - rect.left - size / 2;
                const y = e.clientY - rect.top - size / 2;
                
                ripple.style.cssText = `
                    position: absolute;
                    border-radius: 50%;
                    background: rgba(255, 255, 255, 0.3);
                    transform: scale(0);
                    animation: ripple 600ms linear;
                    width: ${size}px;
                    height: ${size}px;
                    top: ${y}px;
                    left: ${x}px;
                    pointer-events: none;
                `;
                
                this.appendChild(ripple);
                
                setTimeout(() => {
                    ripple.remove();
                }, 600);
            });
        });
    });
</script>