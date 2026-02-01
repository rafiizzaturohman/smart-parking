<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-2xl font-bold bg-gradient-to-r from-purple-400 to-pink-400 bg-clip-text text-transparent">
                    🪪 RFID Cards Management
                </h1>
                <p class="text-sm text-gray-400 mt-1">Manage access cards and user permissions</p>
            </div>
            <div class="flex items-center gap-2 px-3 py-1.5 rounded-full bg-gray-800/50 backdrop-blur-sm border border-gray-700">
                <div class="w-2 h-2 rounded-full bg-green-400 animate-pulse"></div>
                <span class="text-xs font-medium text-gray-300">
                    {{ $cards->total() }} Total Cards
                </span>
            </div>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="max-w-8xl mx-auto px-4 sm:px-6 lg:px-8">
            
            <!-- ACTION BAR -->
            <div class="flex flex-col md:flex-row justify-between items-center gap-4 mb-8">
                <!-- Add New Card Button -->
                <a href="{{ route('cards.create') }}" 
                   class="group relative inline-flex items-center gap-3 bg-gradient-to-r from-purple-600 to-pink-600 
                          text-white font-semibold px-6 py-3 rounded-xl shadow-lg hover:shadow-xl 
                          transform hover:-translate-y-0.5 transition-all duration-300">
                    <div class="w-8 h-8 rounded-lg bg-white/20 flex items-center justify-center 
                               group-hover:scale-110 transition-transform duration-300">
                        <span class="text-lg">➕</span>
                    </div>
                    <span>Tambah Kartu Baru</span>
                    <div class="absolute inset-0 bg-gradient-to-r from-purple-500 to-pink-500 rounded-xl blur opacity-0 
                               group-hover:opacity-100 transition-opacity duration-300 -z-10"></div>
                </a>

                <!-- Stats Summary -->
                <div class="flex items-center gap-6">
                    <div class="text-center">
                        <div class="text-2xl font-bold text-white">{{ $cards->total() }}</div>
                        <div class="text-xs text-gray-400">Total Cards</div>
                    </div>
                    <div class="h-8 w-px bg-gray-700"></div>
                    <div class="text-center">
                        <div class="text-2xl font-bold text-white">
                            Rp {{ number_format($cards->sum('balance') ?? 0, 0, ',', '.') }}
                        </div>
                        <div class="text-xs text-gray-400">Total Balance</div>
                    </div>
                </div>

                <!-- Search & Filter (Placeholder) -->
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                        <span class="text-gray-400">🔍</span>
                    </div>
                    <input type="text" 
                           placeholder="Search cards..." 
                           class="pl-10 pr-4 py-2 bg-gray-800/50 backdrop-blur-sm border border-gray-700 
                                  rounded-lg text-white placeholder-gray-400 focus:outline-none 
                                  focus:ring-2 focus:ring-purple-500/30 focus:border-purple-500/50 
                                  transition-all duration-300 w-64"
                           disabled>
                </div>
            </div>

            <!-- SUCCESS MESSAGE -->
            @if(session('success'))
                <div class="mb-6 relative">
                    <div class="absolute inset-0 bg-gradient-to-r from-green-500/10 to-emerald-500/10 rounded-xl blur-xl"></div>
                    <div class="relative bg-gradient-to-r from-green-500/20 to-emerald-500/20 border border-green-500/30 
                                rounded-xl p-4 flex items-center gap-3 backdrop-blur-sm">
                        <div class="w-10 h-10 rounded-lg bg-green-500/20 flex items-center justify-center">
                            <span class="text-green-400">✅</span>
                        </div>
                        <div class="flex-1">
                            <div class="font-semibold text-white">Success!</div>
                            <div class="text-sm text-green-200">{{ session('success') }}</div>
                        </div>
                        <button onclick="this.parentElement.parentElement.remove()" 
                                class="text-green-300 hover:text-white transition-colors">
                            ✕
                        </button>
                    </div>
                </div>
            @endif

            <!-- CARDS TABLE -->
            <div class="relative group">
                <div class="absolute inset-0 bg-gradient-to-r from-purple-500/10 to-pink-500/10 rounded-2xl blur-xl 
                            opacity-0 group-hover:opacity-100 transition-opacity duration-500"></div>
                <div class="relative bg-gradient-to-br from-gray-900 to-gray-800 rounded-2xl border border-gray-800 
                            shadow-2xl backdrop-blur-sm overflow-hidden">
                    
                    <!-- Table Header -->
                    <div class="px-6 py-4 border-b border-gray-800 bg-gradient-to-r from-gray-900 to-gray-800">
                        <div class="flex items-center justify-between">
                            <h3 class="text-lg font-semibold text-white">Registered RFID Cards</h3>
                            <div class="flex items-center gap-2">
                                <span class="text-xs text-gray-400">
                                    Showing {{ $cards->firstItem() ?? 0 }}-{{ $cards->lastItem() ?? 0 }} of {{ $cards->total() }}
                                </span>
                            </div>
                        </div>
                    </div>

                    <!-- Table -->
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-800">
                            <thead>
                                <tr class="bg-gradient-to-r from-gray-900 to-gray-800">
                                    <th class="px-6 py-4 text-left text-xs font-semibold text-gray-300 uppercase tracking-wider">
                                        <div class="flex items-center gap-2">
                                            <span>🔑</span>
                                            <span>UID</span>
                                        </div>
                                    </th>
                                    <th class="px-6 py-4 text-left text-xs font-semibold text-gray-300 uppercase tracking-wider">
                                        <div class="flex items-center gap-2">
                                            <span>👤</span>
                                            <span>Owner</span>
                                        </div>
                                    </th>
                                    <th class="px-6 py-4 text-left text-xs font-semibold text-gray-300 uppercase tracking-wider">
                                        <div class="flex items-center gap-2">
                                            <span>💰</span>
                                            <span>Balance</span>
                                        </div>
                                    </th>
                                    <th class="px-6 py-4 text-left text-xs font-semibold text-gray-300 uppercase tracking-wider">
                                        <div class="flex items-center gap-2">
                                            <span>📅</span>
                                            <span>Created</span>
                                        </div>
                                    </th>
                                    <th class="px-6 py-4 text-left text-xs font-semibold text-gray-300 uppercase tracking-wider">
                                        <div class="flex items-center gap-2">
                                            <span>⚡</span>
                                            <span>Actions</span>
                                        </div>
                                    </th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-800">
                                @forelse($cards as $card)
                                    <tr class="hover:bg-gray-800/50 transition-colors duration-200 group/row">
                                        <!-- UID -->
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <div class="flex items-center gap-3">
                                                <div class="w-10 h-10 rounded-lg bg-gradient-to-br from-purple-500/10 to-pink-500/10 
                                                            flex items-center justify-center">
                                                    <span class="text-purple-400">🪪</span>
                                                </div>
                                                <div>
                                                    <div class="font-mono font-semibold text-white">
                                                        {{ $card->uid ?? 'N/A' }}
                                                    </div>
                                                    <div class="text-xs text-gray-400">
                                                        {{ $card->uid ? strtoupper($card->uid) : 'NOT SET' }}
                                                    </div>
                                                </div>
                                            </div>
                                        </td>
                                        
                                        <!-- Owner -->
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <div class="flex items-center gap-3">
                                                <div class="w-8 h-8 rounded-full bg-gradient-to-br from-blue-500/20 to-cyan-500/20 
                                                            flex items-center justify-center">
                                                    <span class="text-blue-400 text-sm">👤</span>
                                                </div>
                                                <div>
                                                    <div class="font-medium text-white">
                                                        {{ $card->owner_name ?? 'Anonymous' }}
                                                    </div>
                                                    <div class="text-xs text-gray-400">
                                                        {{ $card->owner_name ? 'Registered User' : 'Unassigned' }}
                                                    </div>
                                                </div>
                                            </div>
                                        </td>
                                        
                                        <!-- Balance -->
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <div class="flex items-center gap-3">
                                                <div class="w-8 h-8 rounded-lg bg-gradient-to-br from-green-500/20 to-emerald-500/20 
                                                            flex items-center justify-center">
                                                    <span class="text-green-400">💰</span>
                                                </div>
                                                <div>
                                                    <div class="font-semibold text-white">
                                                        Rp {{ number_format($card->balance ?? 0, 0, ',', '.') }}
                                                    </div>
                                                    <div class="text-xs">
                                                        @php
                                                            $balance = $card->balance ?? 0;
                                                        @endphp
                                                        <span class="{{ $balance > 0 ? 'text-green-400' : 'text-red-400' }}">
                                                            {{ $balance > 0 ? 'Active' : 'Empty' }}
                                                        </span>
                                                    </div>
                                                </div>
                                            </div>
                                        </td>
                                        
                                        <!-- Created Date -->
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            @if($card->created_at)
                                                <div class="text-sm text-gray-300">
                                                    {{ $card->created_at->format('d M Y') }}
                                                </div>
                                                <div class="text-xs text-gray-400">
                                                    {{ $card->created_at->diffForHumans() }}
                                                </div>
                                            @else
                                                <div class="text-sm text-gray-300">-</div>
                                                <div class="text-xs text-gray-400">Not available</div>
                                            @endif
                                        </td>
                                        
                                        <!-- Actions -->
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <div class="flex items-center gap-2 opacity-0 group-hover/row:opacity-100 transition-opacity duration-300">
                                                <!-- Edit Button -->
                                                @if($card->id)
                                                    <a href="{{ route('cards.edit', $card) }}"
                                                       class="group/edit relative p-2 rounded-lg bg-gradient-to-r from-blue-500/10 to-cyan-500/10 
                                                              hover:from-blue-500/20 hover:to-cyan-500/20 border border-blue-500/20 
                                                              hover:border-blue-500/40 transition-all duration-300">
                                                        <span class="text-blue-400 group-hover/edit:text-white">✏️</span>
                                                        <div class="absolute bottom-full mb-2 left-1/2 transform -translate-x-1/2 
                                                                    px-2 py-1 bg-gray-900 text-xs text-white rounded opacity-0 
                                                                    group-hover/edit:opacity-100 transition-opacity duration-300 whitespace-nowrap">
                                                            Edit Card
                                                        </div>
                                                    </a>
                                                    
                                                    <!-- Delete Form -->
                                                    <form action="{{ route('cards.destroy', $card) }}"
                                                          method="POST"
                                                          onsubmit="return confirmDelete(this)">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit"
                                                                class="group/delete relative p-2 rounded-lg bg-gradient-to-r from-red-500/10 to-pink-500/10 
                                                                       hover:from-red-500/20 hover:to-pink-500/20 border border-red-500/20 
                                                                       hover:border-red-500/40 transition-all duration-300">
                                                            <span class="text-red-400 group-hover/delete:text-white">🗑️</span>
                                                            <div class="absolute bottom-full mb-2 left-1/2 transform -translate-x-1/2 
                                                                        px-2 py-1 bg-gray-900 text-xs text-white rounded opacity-0 
                                                                        group-hover/delete:opacity-100 transition-opacity duration-300 whitespace-nowrap">
                                                                Delete Card
                                                            </div>
                                                        </button>
                                                    </form>
                                                @else
                                                    <span class="text-xs text-gray-500">No actions</span>
                                                @endif
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="px-6 py-12 text-center">
                                            <div class="flex flex-col items-center justify-center gap-3">
                                                <div class="w-16 h-16 rounded-xl bg-gradient-to-br from-gray-800 to-gray-900 
                                                            flex items-center justify-center">
                                                    <span class="text-2xl text-gray-500">🪪</span>
                                                </div>
                                                <div class="text-gray-400 font-medium">No RFID cards found</div>
                                                <p class="text-sm text-gray-500">Create your first card to get started</p>
                                                <a href="{{ route('cards.create') }}"
                                                   class="mt-2 inline-flex items-center gap-2 text-purple-400 hover:text-purple-300 
                                                          transition-colors duration-300">
                                                    <span>➕</span>
                                                    <span>Add New Card</span>
                                                </a>
                                            </div>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <!-- Table Footer -->
                    <div class="px-6 py-4 border-t border-gray-800 bg-gradient-to-r from-gray-900 to-gray-800">
                        {{ $cards->links() }}
                    </div>
                </div>
            </div>

            <!-- QUICK STATS -->
            <div class="mt-8 grid grid-cols-1 md:grid-cols-3 gap-6">
                <!-- Total Balance Card -->
                <div class="bg-gradient-to-br from-gray-900 to-gray-800 rounded-xl border border-gray-800 p-6">
                    <div class="flex items-center justify-between">
                        <div>
                            <div class="text-sm text-gray-400">Total Balance</div>
                            <div class="text-2xl font-bold text-white mt-1">
                                Rp {{ number_format($cards->sum('balance') ?? 0, 0, ',', '.') }}
                            </div>
                        </div>
                        <div class="w-12 h-12 rounded-lg bg-gradient-to-br from-green-500/20 to-emerald-500/20 
                                    flex items-center justify-center">
                            <span class="text-green-400 text-xl">💰</span>
                        </div>
                    </div>
                </div>
                
                <!-- Average Balance -->
                <div class="bg-gradient-to-br from-gray-900 to-gray-800 rounded-xl border border-gray-800 p-6">
                    <div class="flex items-center justify-between">
                        <div>
                            <div class="text-sm text-gray-400">Average Balance</div>
                            <div class="text-2xl font-bold text-white mt-1">
                                @php
                                    $avgBalance = $cards->avg('balance') ?? 0;
                                @endphp
                                Rp {{ number_format($avgBalance, 0, ',', '.') }}
                            </div>
                        </div>
                        <div class="w-12 h-12 rounded-lg bg-gradient-to-br from-blue-500/20 to-cyan-500/20 
                                    flex items-center justify-center">
                            <span class="text-blue-400 text-xl">📊</span>
                        </div>
                    </div>
                </div>
                
                <!-- Active Cards -->
                <div class="bg-gradient-to-br from-gray-900 to-gray-800 rounded-xl border border-gray-800 p-6">
                    <div class="flex items-center justify-between">
                        <div>
                            <div class="text-sm text-gray-400">Active Cards</div>
                            <div class="text-2xl font-bold text-white mt-1">
                                @php
                                    $activeCards = $cards->filter(function($card) {
                                        return ($card->balance ?? 0) > 0;
                                    })->count();
                                @endphp
                                {{ $activeCards }}
                            </div>
                            <div class="text-xs text-gray-400 mt-1">
                                {{ $cards->total() }} total cards
                            </div>
                        </div>
                        <div class="w-12 h-12 rounded-lg bg-gradient-to-br from-purple-500/20 to-pink-500/20 
                                    flex items-center justify-center">
                            <span class="text-purple-400 text-xl">🪪</span>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>

    <script>
        // Custom confirmation dialog
        function confirmDelete(form) {
            // Create custom modal
            const modal = document.createElement('div');
            modal.className = 'fixed inset-0 z-50 flex items-center justify-center bg-black/50 backdrop-blur-sm';
            modal.innerHTML = `
                <div class="bg-gradient-to-br from-gray-900 to-gray-800 rounded-2xl border border-gray-800 
                            p-6 max-w-md w-full mx-4 shadow-2xl">
                    <div class="flex items-center gap-3 mb-4">
                        <div class="w-12 h-12 rounded-xl bg-gradient-to-br from-red-500/20 to-pink-500/20 
                                    flex items-center justify-center">
                            <span class="text-red-400 text-xl">⚠️</span>
                        </div>
                        <div>
                            <h3 class="text-lg font-semibold text-white">Delete RFID Card</h3>
                            <p class="text-sm text-gray-400">This action cannot be undone</p>
                        </div>
                    </div>
                    
                    <div class="mb-6 p-4 bg-gray-800/50 rounded-lg">
                        <p class="text-gray-300 text-sm">
                            Are you sure you want to delete this RFID card? 
                            All associated data will be permanently removed.
                        </p>
                    </div>
                    
                    <div class="flex justify-end gap-3">
                        <button type="button" onclick="this.closest('.fixed').remove()"
                                class="px-4 py-2 rounded-lg bg-gray-800 hover:bg-gray-700 
                                       text-gray-300 hover:text-white transition-colors duration-300">
                            Cancel
                        </button>
                        <button type="button" 
                                onclick="form.submit(); this.closest('.fixed').remove()"
                                class="px-4 py-2 rounded-lg bg-gradient-to-r from-red-600 to-pink-600 
                                       hover:from-red-500 hover:to-pink-500 text-white 
                                       transition-all duration-300">
                            Delete Card
                        </button>
                    </div>
                </div>
            `;
            
            document.body.appendChild(modal);
            
            // Close modal on outside click
            modal.addEventListener('click', (e) => {
                if (e.target === modal) {
                    modal.remove();
                }
            });
            
            return false;
        }

        // Add hover effects to table rows
        document.addEventListener('DOMContentLoaded', function() {
            const rows = document.querySelectorAll('tbody tr');
            rows.forEach(row => {
                row.addEventListener('mouseenter', function() {
                    this.classList.add('bg-gray-800/30');
                });
                row.addEventListener('mouseleave', function() {
                    this.classList.remove('bg-gray-800/30');
                });
            });
        });
    </script>

    <style>
        /* Custom scrollbar for table */
        .overflow-x-auto {
            scrollbar-width: thin;
            scrollbar-color: rgba(139, 92, 246, 0.3) transparent;
        }
        
        .overflow-x-auto::-webkit-scrollbar {
            height: 6px;
        }
        
        .overflow-x-auto::-webkit-scrollbar-track {
            background: rgba(31, 41, 55, 0.5);
            border-radius: 3px;
        }
        
        .overflow-x-auto::-webkit-scrollbar-thumb {
            background: linear-gradient(90deg, #8b5cf6, #ec4899);
            border-radius: 3px;
        }
        
        /* Smooth transitions */
        * {
            transition-property: color, background-color, border-color, transform, opacity;
            transition-timing-function: cubic-bezier(0.4, 0, 0.2, 1);
            transition-duration: 200ms;
        }
    </style>
</x-app-layout>