<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-2xl font-bold bg-gradient-to-r from-blue-400 to-cyan-400 bg-clip-text text-transparent">
                    ✏️ Edit RFID Card
                </h1>
                <p class="text-sm text-gray-400 mt-1">Update card information and settings</p>
            </div>
            <div class="flex items-center gap-2 px-3 py-1.5 rounded-full bg-gray-800/50 backdrop-blur-sm border border-gray-700">
                <div class="w-2 h-2 rounded-full bg-blue-400 animate-pulse"></div>
                <span class="text-xs font-medium text-gray-300">
                    Editing: {{ $card->uid }}
                </span>
            </div>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8">
            
            <!-- CARD INFO SUMMARY -->
            <div class="relative mb-8 group">
                <div class="absolute inset-0 bg-gradient-to-r from-blue-500/10 to-cyan-500/10 rounded-2xl blur-xl 
                            opacity-0 group-hover:opacity-100 transition-opacity duration-500"></div>
                <div class="relative bg-gradient-to-br from-gray-900 to-gray-800 rounded-2xl border border-gray-800 
                            p-6 shadow-2xl backdrop-blur-sm">
                    
                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-4">
                            <div class="w-14 h-14 rounded-xl bg-gradient-to-br from-blue-500/20 to-cyan-500/20 
                                        flex items-center justify-center">
                                <span class="text-2xl">🪪</span>
                            </div>
                            <div>
                                <div class="text-lg font-semibold text-white">{{ $card->uid }}</div>
                                <div class="text-sm text-gray-400 flex items-center gap-2 mt-1">
                                    <span>Created: {{ $card->created_at?->format('d M Y') ?? 'N/A' }}</span>
                                    <span>•</span>
                                    <span>Last updated: {{ $card->updated_at?->diffForHumans() ?? 'N/A' }}</span>
                                </div>
                            </div>
                        </div>
                        <div class="text-right">
                            <div class="text-2xl font-bold text-white">
                                Rp {{ number_format($card->balance ?? 0, 0, ',', '.') }}
                            </div>
                            <div class="text-sm {{ ($card->balance ?? 0) > 0 ? 'text-green-400' : 'text-red-400' }}">
                                {{ ($card->balance ?? 0) > 0 ? 'Active Balance' : 'Empty' }}
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- EDIT FORM -->
            <div class="relative group">
                <div class="absolute inset-0 bg-gradient-to-r from-purple-500/10 to-pink-500/10 rounded-2xl blur-xl 
                            opacity-0 group-hover:opacity-100 transition-opacity duration-500"></div>
                <div class="relative bg-gradient-to-br from-gray-900 to-gray-800 rounded-2xl border border-gray-800 
                            p-8 shadow-2xl backdrop-blur-sm">
                    
                    <!-- Form Header -->
                    <div class="flex items-center gap-3 mb-6">
                        <div class="w-12 h-12 rounded-xl bg-gradient-to-br from-purple-500/20 to-pink-500/20 
                                    flex items-center justify-center">
                            <span class="text-xl">📝</span>
                        </div>
                        <div>
                            <h3 class="text-lg font-semibold text-white">Edit Card Details</h3>
                            <p class="text-sm text-gray-400">Update the card information below</p>
                        </div>
                    </div>

                    <form method="POST" action="{{ route('cards.update', $card) }}" id="editForm">
                        @csrf
                        @method('PUT')

                        <!-- RFID UID Field (Read-only) -->
                        <div class="mb-6">
                            <label class="block text-sm font-medium text-gray-300 mb-2">
                                <div class="flex items-center gap-2">
                                    <span>🔑</span>
                                    <span>RFID UID</span>
                                    <span class="text-xs text-gray-500">(Cannot be changed)</span>
                                </div>
                            </label>
                            <div class="relative">
                                <input type="text"
                                       name="uid"
                                       value="{{ old('uid', $card->uid) }}"
                                       readonly
                                       class="w-full px-4 py-3 rounded-xl bg-gray-800/50 backdrop-blur-sm border border-gray-700
                                              text-white font-mono text-lg tracking-wider cursor-not-allowed
                                              focus:outline-none focus:ring-2 focus:ring-gray-500/30"
                                       required />
                                <div class="absolute right-3 top-1/2 transform -translate-y-1/2 text-gray-500">
                                    🔒
                                </div>
                            </div>
                            @error('uid')
                                <p class="mt-2 text-sm text-red-400">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Owner Name Field -->
                        <div class="mb-6">
                            <label class="block text-sm font-medium text-gray-300 mb-2">
                                <div class="flex items-center gap-2">
                                    <span>👤</span>
                                    <span>Owner Name</span>
                                </div>
                            </label>
                            <div class="relative">
                                <input type="text"
                                       name="owner_name"
                                       value="{{ old('owner_name', $card->owner_name) }}"
                                       class="w-full px-4 py-3 rounded-xl bg-gray-800/50 backdrop-blur-sm border 
                                              {{ $errors->has('owner_name') ? 'border-red-500/50' : 'border-gray-700' }}
                                              text-white placeholder-gray-500
                                              focus:outline-none focus:ring-2 focus:ring-blue-500/30 focus:border-blue-500/50
                                              transition-all duration-300"
                                       placeholder="Enter owner name (optional)" />
                                <div class="absolute right-3 top-1/2 transform -translate-y-1/2 text-gray-500">
                                    👤
                                </div>
                            </div>
                            @error('owner_name')
                                <p class="mt-2 text-sm text-red-400">{{ $message }}</p>
                            @enderror
                            <div class="mt-2 text-xs text-gray-400">
                                Leave empty if card doesn't have an assigned owner
                            </div>
                        </div>

                        <!-- Balance Field -->
                        <div class="mb-8">
                            <label class="block text-sm font-medium text-gray-300 mb-2">
                                <div class="flex items-center gap-2">
                                    <span>💰</span>
                                    <span>Card Balance</span>
                                </div>
                            </label>
                            
                            <!-- Current Balance Display -->
                            <div class="mb-4 p-4 rounded-xl bg-gradient-to-r from-gray-800 to-gray-900 border border-gray-700">
                                <div class="flex items-center justify-between">
                                    <div class="text-sm text-gray-300">Current Balance</div>
                                    <div class="text-xl font-bold text-white">
                                        Rp {{ number_format($card->balance ?? 0, 0, ',', '.') }}
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Quick Select Buttons -->
                            <div class="grid grid-cols-4 gap-2 mb-4">
                                @php
                                    $balanceOptions = [
                                        '0' => 'Reset',
                                        '10000' => '10K',
                                        '50000' => '50K',
                                        '100000' => '100K',
                                        '200000' => '200K',
                                        '500000' => '500K',
                                        '1000000' => '1M',
                                        'custom' => 'Custom'
                                    ];
                                    
                                    $selectedBalance = old('balance', $card->balance);
                                @endphp
                                
                                @foreach($balanceOptions as $value => $label)
                                    <button type="button"
                                            onclick="selectBalance('{{ $value }}')"
                                            class="py-2 rounded-lg bg-gray-800/50 border border-gray-700 
                                                   text-gray-300 hover:bg-gray-700 hover:border-purple-500/50 
                                                   hover:text-white transition-all duration-300
                                                   {{ ($selectedBalance == $value || (!$selectedBalance && $value == '0')) ? '!bg-purple-500/20 !border-purple-500 !text-white' : '' }}"
                                            data-value="{{ $value }}">
                                        {{ $label }}
                                    </button>
                                @endforeach
                            </div>
                            
                            <!-- Custom Input -->
                            <div id="custom-balance-container" class="{{ $selectedBalance && !in_array($selectedBalance, array_keys($balanceOptions)) ? '' : 'hidden' }}">
                                <div class="relative">
                                    <div class="absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-500">
                                        Rp
                                    </div>
                                    <input type="number"
                                           id="custom-balance"
                                           name="balance_custom"
                                           value="{{ $selectedBalance && !in_array($selectedBalance, array_keys($balanceOptions)) ? $selectedBalance : '' }}"
                                           class="w-full pl-10 pr-4 py-3 rounded-xl bg-gray-800/50 backdrop-blur-sm 
                                                  border border-gray-700 text-white
                                                  focus:outline-none focus:ring-2 focus:ring-green-500/30 focus:border-green-500/50
                                                  transition-all duration-300"
                                           placeholder="Enter custom amount"
                                           min="0"
                                           step="1000" />
                                </div>
                            </div>
                            
                            <!-- Hidden Balance Input -->
                            <input type="hidden"
                                   id="balance-input"
                                   name="balance"
                                   value="{{ $selectedBalance }}" />
                            
                            @error('balance')
                                <p class="mt-2 text-sm text-red-400">{{ $message }}</p>
                            @enderror
                            
                            <!-- Selected Balance Preview -->
                            <div id="selected-balance-display" class="mt-3 p-3 rounded-lg bg-gray-800/30 {{ $selectedBalance ? '' : 'hidden' }}">
                                <div class="flex items-center justify-between">
                                    <div class="text-sm text-gray-300">New Balance:</div>
                                    <div id="balance-amount" class="text-lg font-bold text-white">
                                        @if($selectedBalance)
                                            Rp {{ number_format($selectedBalance, 0, ',', '.') }}
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Form Actions -->
                        <div class="flex flex-col sm:flex-row gap-4">
                            <!-- Cancel Button -->
                            <a href="{{ route('cards.index') }}"
                               class="flex-1 group/cancel inline-flex items-center justify-center gap-2 px-6 py-3 
                                      rounded-xl bg-gray-800/50 hover:bg-gray-700/70 border border-gray-700 
                                      hover:border-gray-600 text-gray-300 hover:text-white 
                                      transition-all duration-300">
                                <span>↩️</span>
                                <span>Cancel</span>
                            </a>
                            
                            <!-- Delete Button -->
                            <button type="button"
                                    onclick="confirmDelete()"
                                    class="flex-1 group/delete inline-flex items-center justify-center gap-2 px-6 py-3 
                                           rounded-xl bg-gradient-to-r from-red-600/20 to-pink-600/20 hover:from-red-600/30 hover:to-pink-600/30
                                           border border-red-500/20 hover:border-red-500/40 text-red-400 hover:text-white 
                                           transition-all duration-300">
                                <span>🗑️</span>
                                <span>Delete Card</span>
                            </button>
                            
                            <!-- Update Button -->
                            <button type="submit"
                                    id="submit-button"
                                    class="flex-1 group/submit relative inline-flex items-center justify-center gap-3 
                                           bg-gradient-to-r from-blue-600 to-cyan-600 hover:from-blue-500 hover:to-cyan-500
                                           text-white font-semibold px-6 py-3 rounded-xl shadow-lg hover:shadow-xl 
                                           transform hover:-translate-y-0.5 transition-all duration-300">
                                <div class="w-6 h-6 rounded-full bg-white/20 flex items-center justify-center 
                                           group-hover/submit:scale-110 transition-transform duration-300">
                                    <span class="text-sm">💾</span>
                                </div>
                                <span>Update Card</span>
                                <div class="absolute inset-0 bg-gradient-to-r from-blue-500 to-cyan-500 rounded-xl 
                                           blur opacity-0 group-hover/submit:opacity-100 transition-opacity duration-300 -z-10"></div>
                            </button>
                        </div>
                    </form>

                    <!-- Delete Form (Hidden) -->
                    <form method="POST" action="{{ route('cards.destroy', $card) }}" id="deleteForm" class="hidden">
                        @csrf
                        @method('DELETE')
                    </form>

                    <!-- Form Instructions -->
                    <div class="mt-8 pt-6 border-t border-gray-800">
                        <div class="flex items-start gap-3">
                            <div class="w-8 h-8 rounded-lg bg-blue-500/10 flex items-center justify-center flex-shrink-0">
                                <span class="text-blue-400">ℹ️</span>
                            </div>
                            <div class="text-sm text-gray-400">
                                <p class="font-medium text-gray-300 mb-1">Note:</p>
                                <ul class="space-y-1">
                                    <li>• RFID UID cannot be changed for security reasons</li>
                                    <li>• Setting balance to 0 will deactivate the card</li>
                                    <li>• Card deletion is permanent and cannot be undone</li>
                                    <li>• Changes take effect immediately after saving</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- TRANSACTION HISTORY (Optional) -->
            @if($card->parkings && $card->parkings->count() > 0)
            <div class="mt-8 relative group">
                <div class="absolute inset-0 bg-gradient-to-r from-green-500/10 to-emerald-500/10 rounded-2xl blur-xl 
                            opacity-0 group-hover:opacity-100 transition-opacity duration-500"></div>
                <div class="relative bg-gradient-to-br from-gray-900 to-gray-800 rounded-2xl border border-gray-800 
                            p-6 shadow-2xl backdrop-blur-sm">
                    
                    <div class="flex items-center gap-3 mb-4">
                        <div class="w-10 h-10 rounded-lg bg-gradient-to-br from-green-500/20 to-emerald-500/20 
                                    flex items-center justify-center">
                            <span class="text-lg">📜</span>
                        </div>
                        <div>
                            <h3 class="text-lg font-semibold text-white">Recent Transactions</h3>
                            <p class="text-sm text-gray-400">{{ $card->parkings->count() }} total transactions</p>
                        </div>
                    </div>
                    
                    <div class="space-y-3 max-h-64 overflow-y-auto pr-2">
                        @foreach($card->parkings->take(5) as $parking)
                            <div class="p-3 rounded-lg bg-gray-800/30 hover:bg-gray-800/50 transition-colors duration-200">
                                <div class="flex items-center justify-between">
                                    <div>
                                        <div class="text-sm text-gray-300">
                                            {{ $parking->time_in->format('d M Y H:i') }}
                                        </div>
                                        <div class="text-xs text-gray-400">
                                            Duration: {{ $parking->time_out ? $parking->time_in->diffInMinutes($parking->time_out) . ' mins' : 'Active' }}
                                        </div>
                                    </div>
                                    <div class="text-right">
                                        <div class="text-sm font-semibold {{ $parking->time_out ? 'text-green-400' : 'text-blue-400' }}">
                                            {{ $parking->time_out ? 'Completed' : 'Active' }}
                                        </div>
                                        <div class="text-xs text-gray-400">
                                            Slot: {{ $parking->slot_id ?? 'N/A' }}
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                    
                    @if($card->parkings->count() > 5)
                        <div class="mt-4 text-center">
                            <a href="#" class="text-sm text-blue-400 hover:text-blue-300 transition-colors">
                                View all {{ $card->parkings->count() }} transactions →
                            </a>
                        </div>
                    @endif
                </div>
            </div>
            @endif

        </div>
    </div>

    <script>
        // Balance Selection
        function selectBalance(value) {
            const balanceInput = document.getElementById('balance-input');
            const display = document.getElementById('selected-balance-display');
            const amountDisplay = document.getElementById('balance-amount');
            const customContainer = document.getElementById('custom-balance-container');
            
            // Reset all buttons
            document.querySelectorAll('[data-value]').forEach(btn => {
                btn.classList.remove('!bg-purple-500/20', '!border-purple-500', '!text-white');
            });
            
            // Highlight selected button
            event.target.classList.add('!bg-purple-500/20', '!border-purple-500', '!text-white');
            
            if (value === 'custom') {
                // Show custom input
                customContainer.classList.remove('hidden');
                const customInput = document.getElementById('custom-balance');
                customInput.focus();
                balanceInput.value = customInput.value || '';
            } else {
                // Hide custom input
                customContainer.classList.add('hidden');
                balanceInput.value = value;
                
                // Update display
                if (value && value !== '0') {
                    display.classList.remove('hidden');
                    amountDisplay.textContent = formatCurrency(value);
                } else if (value === '0') {
                    display.classList.remove('hidden');
                    amountDisplay.textContent = 'Rp 0';
                } else {
                    display.classList.add('hidden');
                }
            }
        }

        // Custom balance input handler
        document.getElementById('custom-balance')?.addEventListener('input', function(e) {
            const balanceInput = document.getElementById('balance-input');
            const display = document.getElementById('selected-balance-display');
            const amountDisplay = document.getElementById('balance-amount');
            
            balanceInput.value = e.target.value;
            
            if (e.target.value) {
                display.classList.remove('hidden');
                amountDisplay.textContent = formatCurrency(e.target.value);
            } else {
                display.classList.add('hidden');
            }
        });

        function formatCurrency(amount) {
            return 'Rp ' + parseInt(amount).toLocaleString('id-ID');
        }

        // Delete confirmation modal
        function confirmDelete() {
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
                        <div class="flex items-center gap-3 mb-3">
                            <div class="w-10 h-10 rounded-lg bg-purple-500/10 flex items-center justify-center">
                                <span class="text-purple-400">🪪</span>
                            </div>
                            <div>
                                <div class="font-semibold text-white">{{ $card->uid }}</div>
                                <div class="text-sm text-gray-400">
                                    Owner: {{ $card->owner_name ?? 'Anonymous' }}
                                </div>
                            </div>
                        </div>
                        <p class="text-gray-300 text-sm">
                            Are you sure you want to delete this RFID card? 
                            This will permanently remove:
                        </p>
                        <ul class="mt-2 text-sm text-gray-400 space-y-1">
                            <li>• Card registration from system</li>
                            <li>• All transaction history</li>
                            <li>• Any active parking sessions</li>
                        </ul>
                    </div>
                    
                    <div class="flex justify-end gap-3">
                        <button type="button" onclick="this.closest('.fixed').remove()"
                                class="px-4 py-2 rounded-lg bg-gray-800 hover:bg-gray-700 
                                       text-gray-300 hover:text-white transition-colors duration-300">
                            Cancel
                        </button>
                        <button type="button" 
                                onclick="document.getElementById('deleteForm').submit()"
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
        }

        // Form validation
        document.getElementById('editForm').addEventListener('submit', function(e) {
            // Add loading state to submit button
            const submitBtn = document.getElementById('submit-button');
            submitBtn.innerHTML = '<div class="w-5 h-5 border-2 border-white border-t-transparent rounded-full animate-spin"></div><span>Updating...</span>';
            submitBtn.disabled = true;
        });

        // Initialize balance selection
        document.addEventListener('DOMContentLoaded', function() {
            @if($selectedBalance)
                // Find and highlight the selected balance button
                const selectedBtn = document.querySelector(`[data-value="{{ $selectedBalance }}"]`);
                if (selectedBtn) {
                    selectedBtn.click();
                } else {
                    // If not in quick options, show custom input
                    const customBtn = document.querySelector('[data-value="custom"]');
                    if (customBtn) {
                        customBtn.click();
                    }
                }
            @endif
        });
    </script>

    <style>
        /* Custom animations */
        @keyframes pulse-glow {
            0%, 100% { opacity: 0.5; }
            50% { opacity: 1; }
        }
        
        .animate-pulse-glow {
            animation: pulse-glow 2s ease-in-out infinite;
        }
        
        /* Smooth transitions */
        * {
            transition-property: color, background-color, border-color, transform, opacity;
            transition-timing-function: cubic-bezier(0.4, 0, 0.2, 1);
            transition-duration: 300ms;
        }
        
        /* Custom scrollbar */
        .overflow-y-auto {
            scrollbar-width: thin;
            scrollbar-color: rgba(34, 197, 94, 0.3) transparent;
        }
        
        .overflow-y-auto::-webkit-scrollbar {
            width: 6px;
        }
        
        .overflow-y-auto::-webkit-scrollbar-track {
            background: rgba(31, 41, 55, 0.5);
            border-radius: 3px;
        }
        
        .overflow-y-auto::-webkit-scrollbar-thumb {
            background: linear-gradient(180deg, #10b981, #059669);
            border-radius: 3px;
        }
        
        /* Disabled input styling */
        input:disabled, input[readonly] {
            cursor: not-allowed;
            opacity: 0.7;
        }
    </style>
</x-app-layout>