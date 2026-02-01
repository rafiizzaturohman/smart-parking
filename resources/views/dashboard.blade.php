<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-2xl font-bold bg-gradient-to-r from-blue-400 to-cyan-400 bg-clip-text text-transparent">
                    🚗 Smart Parking Dashboard
                </h1>
                <p class="text-sm text-gray-400 mt-1">Real-time monitoring sistem parkir pintar</p>
            </div>
            <div class="flex items-center gap-2 px-3 py-1.5 rounded-full bg-gray-800/50 backdrop-blur-sm border border-gray-700">
                <div class="w-2 h-2 rounded-full bg-green-400 animate-pulse"></div>
                <span class="text-xs font-medium text-gray-300">Live</span>
            </div>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="max-w-8xl mx-auto px-4 sm:px-6 lg:px-8">
            
            <!-- MAIN CARDS GRID -->
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-8">
                
                <!-- PARKING SLOT CARD -->
                <div class="relative group">
                    <div class="absolute inset-0 bg-gradient-to-r from-red-500/10 to-red-600/10 rounded-2xl blur-xl opacity-0 group-hover:opacity-100 transition-opacity duration-500"></div>
                    <div class="relative bg-gradient-to-br from-gray-900 to-gray-800 rounded-2xl border border-gray-800 p-6 shadow-2xl backdrop-blur-sm overflow-hidden">
                        <!-- Background Pattern -->
                        <div class="absolute inset-0 bg-[radial-gradient(ellipse_at_center,_var(--tw-gradient-stops))] from-blue-500/5 via-transparent to-transparent"></div>
                        
                        <!-- Card Header -->
                        <div class="flex items-center justify-between mb-8 relative z-10">
                            <div>
                                <h3 class="text-lg font-semibold text-white flex items-center gap-2">
                                    <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-red-500/20 to-red-600/20 flex items-center justify-center">
                                        <span class="text-xl">🅿️</span>
                                    </div>
                                    Status Slot Parkir
                                </h3>
                                <p class="text-sm text-gray-400 mt-1">Real-time parking availability</p>
                            </div>
                            <div id="slot-icon" class="text-3xl transform group-hover:scale-110 transition-transform duration-300">
                                @if($slot->occupied)
                                    <div class="relative">
                                        <div class="absolute inset-0 bg-red-500/20 rounded-full blur-md"></div>
                                        <span class="relative">🔴</span>
                                    </div>
                                @else
                                    <div class="relative">
                                        <div class="absolute inset-0 bg-green-500/20 rounded-full blur-md"></div>
                                        <span class="relative">🟢</span>
                                    </div>
                                @endif
                            </div>
                        </div>
                        
                        <!-- Status Display -->
                        <div class="text-center mb-8 relative z-10">
                            <div class="relative inline-block">
                                <div id="slot-status" class="relative px-10 py-6 rounded-2xl text-3xl font-bold tracking-wider
                                    {{ $slot->occupied 
                                        ? 'bg-gradient-to-r from-red-500/20 to-red-600/20 text-red-400 border border-red-500/30 shadow-lg shadow-red-500/10 animate-pulse' 
                                        : 'bg-gradient-to-r from-green-500/20 to-emerald-600/20 text-green-400 border border-green-500/30 shadow-lg shadow-green-500/10' }}">
                                    {{ $slot->occupied ? 'TERISI' : 'KOSONG' }}
                                </div>
                                @if($slot->occupied)
                                <div class="absolute -top-2 -right-2 w-4 h-4 bg-red-400 rounded-full animate-ping"></div>
                                @endif
                            </div>
                        </div>
                        
                        <!-- Footer -->
                        <div class="relative z-10">
                            <div class="flex items-center justify-between">
                                <div class="text-center">
                                    <div class="text-sm text-gray-400 mb-1">Update Terakhir</div>
                                    <div id="last-update" class="text-lg font-mono font-semibold text-white bg-gray-800/50 px-3 py-1.5 rounded-lg">
                                        {{ now()->format('H:i:s') }}
                                    </div>
                                </div>
                                <div class="text-right">
                                    <div class="text-sm text-gray-400 mb-1">Status</div>
                                    <div class="text-sm font-semibold {{ $slot->occupied ? 'text-red-400' : 'text-green-400' }}">
                                        {{ $slot->occupied ? 'Occupied' : 'Available' }}
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- TEMPERATURE CARD -->
                <div class="relative group">
                    <div class="absolute inset-0 bg-gradient-to-r from-blue-500/10 to-cyan-500/10 rounded-2xl blur-xl opacity-0 group-hover:opacity-100 transition-opacity duration-500"></div>
                    <div class="relative bg-gradient-to-br from-gray-900 to-gray-800 rounded-2xl border border-gray-800 p-6 shadow-2xl backdrop-blur-sm overflow-hidden">
                        <!-- Background Pattern -->
                        <div class="absolute inset-0 bg-[radial-gradient(ellipse_at_center,_var(--tw-gradient-stops))] from-cyan-500/5 via-transparent to-transparent"></div>
                        
                        <!-- Card Header -->
                        <div class="flex items-center justify-between mb-6 relative z-10">
                            <div>
                                <h3 class="text-lg font-semibold text-white flex items-center gap-2">
                                    <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-blue-500/20 to-cyan-500/20 flex items-center justify-center">
                                        <span class="text-xl">🌡️</span>
                                    </div>
                                    Suhu Ruangan
                                </h3>
                                <p class="text-sm text-gray-400 mt-1">DHT22 Temperature Sensor</p>
                            </div>
                            <div class="flex items-center gap-2">
                                <span id="temp-loading" class="text-xs text-gray-400 hidden animate-pulse">
                                    updating...
                                </span>
                                <div id="temp-indicator" class="text-3xl transform group-hover:scale-110 transition-transform duration-300">
                                    @if($latestSensorData)
                                        @if($latestSensorData->temperature > 30)
                                            <div class="relative">
                                                <div class="absolute inset-0 bg-red-500/20 rounded-full blur-md"></div>
                                                <span class="relative">🔥</span>
                                            </div>
                                        @elseif($latestSensorData->temperature < 20)
                                            <div class="relative">
                                                <div class="absolute inset-0 bg-blue-500/20 rounded-full blur-md"></div>
                                                <span class="relative">❄️</span>
                                            </div>
                                        @else
                                            <div class="relative">
                                                <div class="absolute inset-0 bg-green-500/20 rounded-full blur-md"></div>
                                                <span class="relative">😊</span>
                                            </div>
                                        @endif
                                    @else
                                        <span class="text-gray-500">🌡️</span>
                                    @endif
                                </div>
                            </div>
                        </div>
                        
                        <!-- Temperature Display -->
                        <div id="temperature-display" class="text-center mb-8 relative z-10">
                            @if($latestSensorData)
                                <div class="relative inline-block">
                                    <div class="text-7xl font-bold mb-2 bg-gradient-to-r from-blue-400 to-cyan-400 bg-clip-text text-transparent transition-all duration-500">
                                        <span id="temperature-value">{{ number_format($latestSensorData->temperature, 1) }}</span>°C
                                    </div>
                                    <div class="text-sm text-gray-400">
                                        <span id="temperature-time" class="bg-gray-800/50 px-3 py-1 rounded-full">
                                            {{ $latestSensorData->updated_at->diffForHumans() }}
                                        </span>
                                    </div>
                                </div>
                            @else
                                <div class="text-7xl font-bold mb-2 text-gray-300/50">
                                    --°C
                                </div>
                                <div class="text-sm text-gray-400">
                                    <span class="bg-gray-800/50 px-3 py-1 rounded-full">No data</span>
                                </div>
                            @endif
                        </div>
                        
                        <!-- Progress Bar -->
                        <div class="relative z-10">
                            <div class="flex justify-between text-xs text-gray-400 mb-2">
                                <span>Dingin</span>
                                <span>Normal</span>
                                <span>Panas</span>
                            </div>
                            <div class="relative">
                                <div class="w-full h-3 bg-gray-800 rounded-full overflow-hidden">
                                    <div id="temperature-bar" class="h-full rounded-full transition-all duration-500 relative"
                                         style="width: {{ $latestSensorData ? min(100, ($latestSensorData->temperature / 50) * 100) : 0 }}%;
                                                background: linear-gradient(90deg, 
                                                    {{ $latestSensorData ? 
                                                        ($latestSensorData->temperature > 30 ? '#dc2626' : 
                                                         ($latestSensorData->temperature < 20 ? '#2563eb' : '#16a34a')) : '#4b5563' }},
                                                    {{ $latestSensorData ? 
                                                        ($latestSensorData->temperature > 30 ? '#f87171' : 
                                                         ($latestSensorData->temperature < 20 ? '#60a5fa' : '#4ade80')) : '#6b7280' }})">
                                        <div class="absolute inset-0 bg-gradient-to-r from-transparent via-white/20 to-transparent animate-shimmer"></div>
                                    </div>
                                </div>
                            </div>
                            <div class="text-center mt-3">
                                <span id="temp-status" class="text-sm font-medium px-3 py-1 rounded-full
                                    {{ $latestSensorData ? 
                                        ($latestSensorData->temperature > 30 ? 'bg-red-500/10 text-red-400' : 
                                         ($latestSensorData->temperature < 20 ? 'bg-blue-500/10 text-blue-400' : 'bg-green-500/10 text-green-400')) : 
                                        'bg-gray-800 text-gray-400' }}">
                                    @if($latestSensorData)
                                        @if($latestSensorData->temperature > 30)
                                            🔥 Kondisi Panas
                                        @elseif($latestSensorData->temperature < 20)
                                            ❄️ Kondisi Dingin
                                        @else
                                            😊 Kondisi Nyaman
                                        @endif
                                    @else
                                        ⏳ Menunggu Data
                                    @endif
                                </span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- HUMIDITY CARD -->
                <div class="relative group">
                    <div class="absolute inset-0 bg-gradient-to-r from-green-500/10 to-emerald-500/10 rounded-2xl blur-xl opacity-0 group-hover:opacity-100 transition-opacity duration-500"></div>
                    <div class="relative bg-gradient-to-br from-gray-900 to-gray-800 rounded-2xl border border-gray-800 p-6 shadow-2xl backdrop-blur-sm overflow-hidden">
                        <!-- Background Pattern -->
                        <div class="absolute inset-0 bg-[radial-gradient(ellipse_at_center,_var(--tw-gradient-stops))] from-emerald-500/5 via-transparent to-transparent"></div>
                        
                        <!-- Card Header -->
                        <div class="flex items-center justify-between mb-6 relative z-10">
                            <div>
                                <h3 class="text-lg font-semibold text-white flex items-center gap-2">
                                    <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-green-500/20 to-emerald-500/20 flex items-center justify-center">
                                        <span class="text-xl">💧</span>
                                    </div>
                                    Kelembaban
                                </h3>
                                <p class="text-sm text-gray-400 mt-1">DHT22 Humidity Sensor</p>
                            </div>
                            <div class="flex items-center gap-2">
                                <span id="humidity-loading" class="text-xs text-gray-400 hidden animate-pulse">
                                    updating...
                                </span>
                                <div id="humidity-indicator" class="text-3xl transform group-hover:scale-110 transition-transform duration-300">
                                    @if($latestSensorData)
                                        @if($latestSensorData->humidity > 70)
                                            <div class="relative">
                                                <div class="absolute inset-0 bg-blue-500/20 rounded-full blur-md"></div>
                                                <span class="relative">💦</span>
                                            </div>
                                        @elseif($latestSensorData->humidity < 40)
                                            <div class="relative">
                                                <div class="absolute inset-0 bg-yellow-500/20 rounded-full blur-md"></div>
                                                <span class="relative">🏜️</span>
                                            </div>
                                        @else
                                            <div class="relative">
                                                <div class="absolute inset-0 bg-green-500/20 rounded-full blur-md"></div>
                                                <span class="relative">😊</span>
                                            </div>
                                        @endif
                                    @else
                                        <span class="text-gray-500">💧</span>
                                    @endif
                                </div>
                            </div>
                        </div>
                        
                        <!-- Humidity Display -->
                        <div id="humidity-display" class="text-center mb-8 relative z-10">
                            @if($latestSensorData)
                                <div class="relative inline-block">
                                    <div class="text-7xl font-bold mb-2 bg-gradient-to-r from-green-400 to-emerald-400 bg-clip-text text-transparent transition-all duration-500">
                                        <span id="humidity-value">{{ number_format($latestSensorData->humidity, 1) }}</span>%
                                    </div>
                                    <div class="text-sm text-gray-400">
                                        <span id="humidity-time" class="bg-gray-800/50 px-3 py-1 rounded-full">
                                            {{ $latestSensorData->updated_at->diffForHumans() }}
                                        </span>
                                    </div>
                                </div>
                            @else
                                <div class="text-7xl font-bold mb-2 text-gray-300/50">
                                    --%
                                </div>
                                <div class="text-sm text-gray-400">
                                    <span class="bg-gray-800/50 px-3 py-1 rounded-full">No data</span>
                                </div>
                            @endif
                        </div>
                        
                        <!-- Progress Bar -->
                        <div class="relative z-10">
                            <div class="flex justify-between text-xs text-gray-400 mb-2">
                                <span>Kering</span>
                                <span>Normal</span>
                                <span>Lembab</span>
                            </div>
                            <div class="relative">
                                <div class="w-full h-3 bg-gray-800 rounded-full overflow-hidden">
                                    <div id="humidity-bar" class="h-full rounded-full transition-all duration-500 relative"
                                         style="width: {{ $latestSensorData ? $latestSensorData->humidity : 0 }}%;
                                                background: linear-gradient(90deg, 
                                                    {{ $latestSensorData ? 
                                                        ($latestSensorData->humidity > 70 ? '#2563eb' : 
                                                         ($latestSensorData->humidity < 40 ? '#f59e0b' : '#16a34a')) : '#4b5563' }},
                                                    {{ $latestSensorData ? 
                                                        ($latestSensorData->humidity > 70 ? '#60a5fa' : 
                                                         ($latestSensorData->humidity < 40 ? '#fbbf24' : '#4ade80')) : '#6b7280' }})">
                                        <div class="absolute inset-0 bg-gradient-to-r from-transparent via-white/20 to-transparent animate-shimmer"></div>
                                    </div>
                                </div>
                            </div>
                            <div class="text-center mt-3">
                                <span id="humidity-status" class="text-sm font-medium px-3 py-1 rounded-full
                                    {{ $latestSensorData ? 
                                        ($latestSensorData->humidity > 70 ? 'bg-blue-500/10 text-blue-400' : 
                                         ($latestSensorData->humidity < 40 ? 'bg-yellow-500/10 text-yellow-400' : 'bg-green-500/10 text-green-400')) : 
                                        'bg-gray-800 text-gray-400' }}">
                                    @if($latestSensorData)
                                        @if($latestSensorData->humidity > 70)
                                            💦 Kelembaban Tinggi
                                        @elseif($latestSensorData->humidity < 40)
                                            🏜️ Kelembaban Rendah
                                        @else
                                            😊 Kelembaban Normal
                                        @endif
                                    @else
                                        ⏳ Menunggu Data
                                    @endif
                                </span>
                            </div>
                        </div>
                    </div>
                </div>

            </div>

            <!-- SYSTEM STATUS PANEL -->
            <div class="relative group">
                <div class="absolute inset-0 bg-gradient-to-r from-purple-500/10 to-pink-500/10 rounded-2xl blur-xl opacity-0 group-hover:opacity-100 transition-opacity duration-500"></div>
                <div class="relative bg-gradient-to-br from-gray-900 to-gray-800 rounded-2xl border border-gray-800 p-6 shadow-2xl backdrop-blur-sm">
                    <!-- Panel Header -->
                    <div class="flex items-center justify-between mb-6">
                        <div>
                            <h3 class="text-lg font-semibold text-white flex items-center gap-2">
                                <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-purple-500/20 to-pink-500/20 flex items-center justify-center">
                                    <span class="text-xl">📊</span>
                                </div>
                                Status Sistem
                            </h3>
                            <p class="text-sm text-gray-400 mt-1">Real-time system monitoring</p>
                        </div>
                        <div class="flex items-center gap-2 px-3 py-1.5 rounded-full bg-gray-800/50 border border-gray-700">
                            <div class="w-2 h-2 rounded-full bg-green-400 animate-pulse"></div>
                            <span class="text-xs font-medium text-gray-300">Auto-refresh: 3s</span>
                        </div>
                    </div>
                    
                    <!-- Stats Grid -->
                    <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                        
                        <!-- Sensor Status -->
                        <div class="bg-gradient-to-br from-gray-800 to-gray-900 rounded-xl p-4 border border-gray-800 hover:border-blue-500/30 transition-all duration-300 group/item">
                            <div class="flex items-center gap-3">
                                <div class="w-12 h-12 rounded-lg bg-gradient-to-br from-blue-500/10 to-cyan-500/10 flex items-center justify-center group-hover/item:scale-110 transition-transform duration-300">
                                    <span class="text-xl">📡</span>
                                </div>
                                <div>
                                    <div id="sensor-status" class="text-xl font-bold">
                                        @if($latestSensorData)
                                            @if($latestSensorData->updated_at->diffInMinutes(now()) < 5)
                                                <span class="bg-gradient-to-r from-green-400 to-emerald-400 bg-clip-text text-transparent">ONLINE</span>
                                            @else
                                                <span class="bg-gradient-to-r from-yellow-400 to-amber-400 bg-clip-text text-transparent">IDLE</span>
                                            @endif
                                        @else
                                            <span class="bg-gradient-to-r from-red-400 to-pink-400 bg-clip-text text-transparent">OFFLINE</span>
                                        @endif
                                    </div>
                                    <div class="text-sm text-gray-400">Sensor Status</div>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Last Update -->
                        <div class="bg-gradient-to-br from-gray-800 to-gray-900 rounded-xl p-4 border border-gray-800 hover:border-cyan-500/30 transition-all duration-300 group/item">
                            <div class="flex items-center gap-3">
                                <div class="w-12 h-12 rounded-lg bg-gradient-to-br from-cyan-500/10 to-blue-500/10 flex items-center justify-center group-hover/item:scale-110 transition-transform duration-300">
                                    <span class="text-xl">⏰</span>
                                </div>
                                <div>
                                    <div id="sensor-last-update" class="text-xl font-bold text-white">
                                        @if($latestSensorData)
                                            {{ $latestSensorData->updated_at->format('H:i') }}
                                        @else
                                            --
                                        @endif
                                    </div>
                                    <div class="text-sm text-gray-400">Last Update</div>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Current Temperature -->
                        <div class="bg-gradient-to-br from-gray-800 to-gray-900 rounded-xl p-4 border border-gray-800 hover:border-red-500/30 transition-all duration-300 group/item">
                            <div class="flex items-center gap-3">
                                <div class="w-12 h-12 rounded-lg bg-gradient-to-br from-red-500/10 to-orange-500/10 flex items-center justify-center group-hover/item:scale-110 transition-transform duration-300">
                                    <span class="text-xl">🌡️</span>
                                </div>
                                <div>
                                    <div class="text-xl font-bold text-white">
                                        @if($latestSensorData)
                                            {{ number_format($latestSensorData->temperature, 1) }}°C
                                        @else
                                            --°C
                                        @endif
                                    </div>
                                    <div class="text-sm text-gray-400">Current Temp</div>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Current Humidity -->
                        <div class="bg-gradient-to-br from-gray-800 to-gray-900 rounded-xl p-4 border border-gray-800 hover:border-green-500/30 transition-all duration-300 group/item">
                            <div class="flex items-center gap-3">
                                <div class="w-12 h-12 rounded-lg bg-gradient-to-br from-green-500/10 to-emerald-500/10 flex items-center justify-center group-hover/item:scale-110 transition-transform duration-300">
                                    <span class="text-xl">💧</span>
                                </div>
                                <div>
                                    <div class="text-xl font-bold text-white">
                                        @if($latestSensorData)
                                            {{ number_format($latestSensorData->humidity, 1) }}%
                                        @else
                                            --%
                                        @endif
                                    </div>
                                    <div class="text-sm text-gray-400">Current Humidity</div>
                                </div>
                            </div>
                        </div>

                    </div>
                    
                    <!-- Refresh Info -->
                    <div class="mt-8 pt-6 border-t border-gray-800">
                        <div class="flex items-center justify-center gap-3">
                            <div class="w-8 h-8 rounded-full bg-gradient-to-br from-blue-500/20 to-cyan-500/20 flex items-center justify-center animate-spin">
                                <span class="text-sm">🔄</span>
                            </div>
                            <div class="text-sm">
                                <span class="text-gray-300">Live data updating every</span>
                                <span class="font-bold text-cyan-400">3 seconds</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>

    <!-- AUTO REFRESH SCRIPT -->
    <script>
        // Function untuk update semua data dengan smooth animation
        function updateDashboardData() {
            // Tampilkan loading indicator
            const tempLoading = document.getElementById('temp-loading');
            const humidityLoading = document.getElementById('humidity-loading');
            
            if (tempLoading) tempLoading.classList.remove('hidden');
            if (humidityLoading) humidityLoading.classList.remove('hidden');
            
            // Update timestamp
            const lastUpdate = document.getElementById('last-update');
            if (lastUpdate) {
                const now = new Date();
                lastUpdate.textContent = now.toLocaleTimeString('id-ID', {
                    hour: '2-digit',
                    minute: '2-digit',
                    second: '2-digit'
                });
                // Add update animation
                lastUpdate.classList.add('data-updated');
                setTimeout(() => lastUpdate.classList.remove('data-updated'), 1000);
            }
            
            fetch("{{ url('/dashboard/slot-status') }}")
                .then(res => {
                    if (!res.ok) throw new Error('Network response was not ok');
                    return res.json();
                })
                .then(data => {
                    // Add subtle animation to cards
                    document.querySelectorAll('.group > div:not(.absolute)').forEach(card => {
                        card.classList.add('data-updated');
                        setTimeout(() => card.classList.remove('data-updated'), 500);
                    });
                    
                    // 1. Update Slot Status
                    updateSlotStatus(data);
                    
                    // 2. Update Temperature Data
                    updateTemperatureData(data);
                    
                    // 3. Update Humidity Data
                    updateHumidityData(data);
                    
                    // 4. Update Sensor Status
                    updateSensorStatus(data);
                    
                    // Sembunyikan loading indicator
                    if (tempLoading) tempLoading.classList.add('hidden');
                    if (humidityLoading) humidityLoading.classList.add('hidden');
                })
                .catch(error => {
                    console.error('Error fetching dashboard data:', error);
                    if (tempLoading) tempLoading.classList.add('hidden');
                    if (humidityLoading) humidityLoading.classList.add('hidden');
                });
        }
        
        function updateSlotStatus(data) {
            const statusEl = document.getElementById('slot-status');
            const slotIcon = document.getElementById('slot-icon');
            
            if (statusEl && data.occupied !== undefined) {
                if (data.occupied) {
                    // Status TERISI
                    statusEl.textContent = 'TERISI';
                    statusEl.className = 'relative px-10 py-6 rounded-2xl text-3xl font-bold tracking-wider bg-gradient-to-r from-red-500/20 to-red-600/20 text-red-400 border border-red-500/30 shadow-lg shadow-red-500/10 animate-pulse';
                    if (slotIcon) {
                        slotIcon.innerHTML = '<div class="relative"><div class="absolute inset-0 bg-red-500/20 rounded-full blur-md"></div><span class="relative">🔴</span></div>';
                    }
                } else {
                    // Status KOSONG
                    statusEl.textContent = 'KOSONG';
                    statusEl.className = 'relative px-10 py-6 rounded-2xl text-3xl font-bold tracking-wider bg-gradient-to-r from-green-500/20 to-emerald-600/20 text-green-400 border border-green-500/30 shadow-lg shadow-green-500/10';
                    if (slotIcon) {
                        slotIcon.innerHTML = '<div class="relative"><div class="absolute inset-0 bg-green-500/20 rounded-full blur-md"></div><span class="relative">🟢</span></div>';
                    }
                }
            }
        }
        
        function updateTemperatureData(data) {
            if (data.temperature !== undefined) {
                // Update nilai suhu
                const tempValue = document.getElementById('temperature-value');
                if (tempValue) {
                    tempValue.textContent = parseFloat(data.temperature).toFixed(1);
                    tempValue.classList.add('data-updated');
                    setTimeout(() => tempValue.classList.remove('data-updated'), 500);
                }
                
                // Update waktu
                const tempTime = document.getElementById('temperature-time');
                if (tempTime && data.sensor_updated_relative) {
                    tempTime.textContent = data.sensor_updated_relative;
                }
                
                // Update progress bar dan indicator
                const tempBar = document.getElementById('temperature-bar');
                const tempStatus = document.getElementById('temp-status');
                const tempIndicator = document.getElementById('temp-indicator');
                
                if (tempBar) {
                    const tempPercent = Math.min(100, (data.temperature / 50) * 100);
                    let color1, color2, status, indicator;
                    
                    if (data.temperature > 30) {
                        color1 = '#dc2626'; color2 = '#f87171';
                        status = '🔥 Kondisi Panas';
                        indicator = '<div class="relative"><div class="absolute inset-0 bg-red-500/20 rounded-full blur-md"></div><span class="relative">🔥</span></div>';
                    } else if (data.temperature < 20) {
                        color1 = '#2563eb'; color2 = '#60a5fa';
                        status = '❄️ Kondisi Dingin';
                        indicator = '<div class="relative"><div class="absolute inset-0 bg-blue-500/20 rounded-full blur-md"></div><span class="relative">❄️</span></div>';
                    } else {
                        color1 = '#16a34a'; color2 = '#4ade80';
                        status = '😊 Kondisi Nyaman';
                        indicator = '<div class="relative"><div class="absolute inset-0 bg-green-500/20 rounded-full blur-md"></div><span class="relative">😊</span></div>';
                    }
                    
                    tempBar.style.width = tempPercent + '%';
                    tempBar.style.background = `linear-gradient(90deg, ${color1}, ${color2})`;
                    
                    // Update status text
                    if (tempStatus) {
                        tempStatus.innerHTML = status;
                        tempStatus.className = `text-sm font-medium px-3 py-1 rounded-full ${
                            data.temperature > 30 ? 'bg-red-500/10 text-red-400' : 
                            data.temperature < 20 ? 'bg-blue-500/10 text-blue-400' : 'bg-green-500/10 text-green-400'
                        }`;
                    }
                    
                    // Update indicator emoji
                    if (tempIndicator) tempIndicator.innerHTML = indicator;
                }
            }
        }
        
        function updateHumidityData(data) {
            if (data.humidity !== undefined) {
                // Update nilai kelembaban
                const humidityValue = document.getElementById('humidity-value');
                if (humidityValue) {
                    humidityValue.textContent = parseFloat(data.humidity).toFixed(1);
                    humidityValue.classList.add('data-updated');
                    setTimeout(() => humidityValue.classList.remove('data-updated'), 500);
                }
                
                // Update waktu
                const humidityTime = document.getElementById('humidity-time');
                if (humidityTime && data.sensor_updated_relative) {
                    humidityTime.textContent = data.sensor_updated_relative;
                }
                
                // Update progress bar dan indicator
                const humidityBar = document.getElementById('humidity-bar');
                const humidityStatus = document.getElementById('humidity-status');
                const humidityIndicator = document.getElementById('humidity-indicator');
                
                if (humidityBar) {
                    let color1, color2, status, indicator;
                    
                    if (data.humidity > 70) {
                        color1 = '#2563eb'; color2 = '#60a5fa';
                        status = '💦 Kelembaban Tinggi';
                        indicator = '<div class="relative"><div class="absolute inset-0 bg-blue-500/20 rounded-full blur-md"></div><span class="relative">💦</span></div>';
                    } else if (data.humidity < 40) {
                        color1 = '#f59e0b'; color2 = '#fbbf24';
                        status = '🏜️ Kelembaban Rendah';
                        indicator = '<div class="relative"><div class="absolute inset-0 bg-yellow-500/20 rounded-full blur-md"></div><span class="relative">🏜️</span></div>';
                    } else {
                        color1 = '#16a34a'; color2 = '#4ade80';
                        status = '😊 Kelembaban Normal';
                        indicator = '<div class="relative"><div class="absolute inset-0 bg-green-500/20 rounded-full blur-md"></div><span class="relative">😊</span></div>';
                    }
                    
                    humidityBar.style.width = data.humidity + '%';
                    humidityBar.style.background = `linear-gradient(90deg, ${color1}, ${color2})`;
                    
                    // Update status text
                    if (humidityStatus) {
                        humidityStatus.innerHTML = status;
                        humidityStatus.className = `text-sm font-medium px-3 py-1 rounded-full ${
                            data.humidity > 70 ? 'bg-blue-500/10 text-blue-400' : 
                            data.humidity < 40 ? 'bg-yellow-500/10 text-yellow-400' : 'bg-green-500/10 text-green-400'
                        }`;
                    }
                    
                    // Update indicator emoji
                    if (humidityIndicator) humidityIndicator.innerHTML = indicator;
                }
            }
        }
        
        function updateSensorStatus(data) {
            const sensorStatus = document.getElementById('sensor-status');
            const sensorLastUpdate = document.getElementById('sensor-last-update');
            
            if (sensorStatus) {
                if (data.temperature !== undefined && data.humidity !== undefined) {
                    if (data.sensor_updated_at) {
                        const updatedTime = new Date(data.sensor_updated_at);
                        const now = new Date();
                        const diffMinutes = (now - updatedTime) / (1000 * 60);
                        
                        if (diffMinutes < 5) {
                            sensorStatus.innerHTML = '<span class="bg-gradient-to-r from-green-400 to-emerald-400 bg-clip-text text-transparent">ONLINE</span>';
                        } else {
                            sensorStatus.innerHTML = '<span class="bg-gradient-to-r from-yellow-400 to-amber-400 bg-clip-text text-transparent">IDLE</span>';
                        }
                        
                        // Update last update time
                        if (sensorLastUpdate) {
                            sensorLastUpdate.textContent = updatedTime.toLocaleTimeString('id-ID', {
                                hour: '2-digit',
                                minute: '2-digit'
                            });
                        }
                    } else {
                        sensorStatus.innerHTML = '<span class="bg-gradient-to-r from-green-400 to-emerald-400 bg-clip-text text-transparent">ONLINE</span>';
                        if (sensorLastUpdate) sensorLastUpdate.textContent = 'Baru saja';
                    }
                } else {
                    sensorStatus.innerHTML = '<span class="bg-gradient-to-r from-red-400 to-pink-400 bg-clip-text text-transparent">OFFLINE</span>';
                    if (sensorLastUpdate) sensorLastUpdate.textContent = '--';
                }
            }
        }
        
        // Jalankan saat page load
        document.addEventListener('DOMContentLoaded', function() {
            updateDashboardData();
            // Add hover effects
            document.querySelectorAll('.group').forEach(card => {
                card.addEventListener('mouseenter', () => {
                    card.querySelector('.absolute.bg-gradient-to-r')?.classList.add('opacity-100');
                });
                card.addEventListener('mouseleave', () => {
                    card.querySelector('.absolute.bg-gradient-to-r')?.classList.remove('opacity-100');
                });
            });
        });
        
        // Set interval untuk auto refresh
        setInterval(updateDashboardData, 3000);
    </script>
    
    <style>
        /* Custom Animations */
        @keyframes highlight {
            0% { transform: scale(1); }
            50% { transform: scale(1.02); }
            100% { transform: scale(1); }
        }
        
        .data-updated {
            animation: highlight 0.5s cubic-bezier(0.4, 0, 0.2, 1);
        }
        
        @keyframes shimmer {
            0% { transform: translateX(-100%); }
            100% { transform: translateX(100%); }
        }
        
        .animate-shimmer {
            animation: shimmer 2s infinite;
        }
        
        /* Smooth transitions */
        * {
            transition-property: color, background-color, border-color, transform, opacity, width;
            transition-timing-function: cubic-bezier(0.4, 0, 0.2, 1);
            transition-duration: 300ms;
        }
        
        /* Custom scrollbar */
        ::-webkit-scrollbar {
            width: 8px;
        }
        
        ::-webkit-scrollbar-track {
            background: rgba(31, 41, 55, 0.5);
            border-radius: 4px;
        }
        
        ::-webkit-scrollbar-thumb {
            background: linear-gradient(180deg, #3b82f6, #06b6d4);
            border-radius: 4px;
        }
        
        ::-webkit-scrollbar-thumb:hover {
            background: linear-gradient(180deg, #2563eb, #0891b2);
        }
    </style>
</x-app-layout>