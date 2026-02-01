<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-2xl font-bold bg-gradient-to-r from-purple-400 to-pink-400 bg-clip-text text-transparent">
                    🪪 Tambah Kartu RFID Baru
                </h1>
                <p class="text-sm text-gray-400 mt-1">Register new access card to the system</p>
            </div>
            <div class="flex items-center gap-2 px-3 py-1.5 rounded-full bg-gray-800/50 backdrop-blur-sm border border-gray-700">
                <div id="rfid-status-indicator" class="w-2 h-2 rounded-full bg-yellow-400 animate-pulse"></div>
                <span id="rfid-status" class="text-xs font-medium text-gray-300">Waiting for scan...</span>
            </div>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8">
            
            <!-- RFID SCANNER VISUAL -->
            <div class="relative mb-8 group">
                <div class="absolute inset-0 bg-gradient-to-r from-purple-500/10 to-pink-500/10 rounded-2xl blur-xl 
                            opacity-0 group-hover:opacity-100 transition-opacity duration-500"></div>
                <div class="relative bg-gradient-to-br from-gray-900 to-gray-800 rounded-2xl border border-gray-800 
                            p-8 shadow-2xl backdrop-blur-sm overflow-hidden">
                    
                    <!-- Scanner Animation -->
                    <div class="relative mx-auto w-64 h-48 mb-8 overflow-hidden rounded-xl border-2 border-gray-700 
                                bg-gradient-to-b from-gray-900 to-gray-800">
                        <!-- Scanner Beam -->
                        <div id="scanner-beam" class="absolute left-0 w-full h-1 bg-gradient-to-r from-transparent via-green-400 to-transparent 
                                                     opacity-0 transition-all duration-1000"></div>
                        
                        <!-- Scanner Display -->
                        <div class="absolute inset-0 flex flex-col items-center justify-center">
                            <div class="w-16 h-16 rounded-full border-4 border-purple-500/30 flex items-center justify-center mb-4">
                                <div class="w-8 h-8 rounded-full bg-gradient-to-r from-purple-400 to-pink-400 animate-pulse"></div>
                            </div>
                            <div class="text-center">
                                <div id="scanner-status" class="text-lg font-semibold text-gray-300">Ready to Scan</div>
                                <div id="scanner-message" class="text-sm text-gray-400 mt-1">Tap your RFID card on the reader</div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Scan Indicator -->
                    <div class="text-center">
                        <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-gradient-to-r from-gray-800 to-gray-900 
                                    border border-gray-700">
                            <div class="w-3 h-3 rounded-full bg-green-400 animate-pulse"></div>
                            <span class="text-sm text-gray-300">Scanner is active</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- REGISTRATION FORM -->
            <div class="relative group">
                <div class="absolute inset-0 bg-gradient-to-r from-blue-500/10 to-cyan-500/10 rounded-2xl blur-xl 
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
                            <h3 class="text-lg font-semibold text-white">Card Registration Form</h3>
                            <p class="text-sm text-gray-400">Fill in the card details below</p>
                        </div>
                    </div>

                    <form method="POST" action="{{ route('cards.store') }}" id="cardForm">
                        @csrf

                        <!-- RFID UID Field -->
                        <div class="mb-6">
                            <label class="block text-sm font-medium text-gray-300 mb-2">
                                <div class="flex items-center gap-2">
                                    <span>🔑</span>
                                    <span>RFID UID</span>
                                </div>
                            </label>
                            <div class="relative">
                                <input type="text"
                                       id="uid-input"
                                       name="uid"
                                       readonly
                                       class="w-full px-4 py-3 rounded-xl bg-gray-800/50 backdrop-blur-sm border 
                                              {{ $errors->has('uid') ? 'border-red-500/50' : 'border-gray-700' }}
                                              text-white font-mono text-lg tracking-wider
                                              focus:outline-none focus:ring-2 focus:ring-purple-500/30 focus:border-purple-500/50
                                              transition-all duration-300"
                                       placeholder="Tap RFID card to scan..."
                                       value="{{ old('uid') }}"
                                       required />
                                
                                <!-- Scan Status Indicator -->
                                <div id="uid-status" class="absolute right-3 top-1/2 transform -translate-y-1/2 hidden">
                                    <div class="w-6 h-6 rounded-full bg-green-500/20 flex items-center justify-center">
                                        <span class="text-green-400 text-sm">✓</span>
                                    </div>
                                </div>
                                
                                <!-- Copy Button -->
                                <button type="button"
                                        onclick="copyToClipboard('uid-input')"
                                        class="absolute right-10 top-1/2 transform -translate-y-1/2 
                                               text-gray-400 hover:text-white transition-colors duration-300"
                                        title="Copy UID">
                                    📋
                                </button>
                            </div>
                            
                            @error('uid')
                                <p class="mt-2 text-sm text-red-400">{{ $message }}</p>
                            @enderror
                            
                            <div class="mt-2 text-xs text-gray-400">
                                UID will be automatically detected when card is scanned
                            </div>
                        </div>

                        <!-- Owner Name Field -->
                        <div class="mb-6">
                            <label class="block text-sm font-medium text-gray-300 mb-2">
                                <div class="flex items-center gap-2">
                                    <span>👤</span>
                                    <span>Nama Pemilik (Optional)</span>
                                </div>
                            </label>
                            <div class="relative">
                                <input type="text"
                                       name="owner_name"
                                       class="w-full px-4 py-3 rounded-xl bg-gray-800/50 backdrop-blur-sm border 
                                              {{ $errors->has('owner_name') ? 'border-red-500/50' : 'border-gray-700' }}
                                              text-white placeholder-gray-500
                                              focus:outline-none focus:ring-2 focus:ring-blue-500/30 focus:border-blue-500/50
                                              transition-all duration-300"
                                       placeholder="Enter owner name (optional)"
                                       value="{{ old('owner_name') }}" />
                                <div class="absolute right-3 top-1/2 transform -translate-y-1/2 text-gray-500">
                                    👤
                                </div>
                            </div>
                            @error('owner_name')
                                <p class="mt-2 text-sm text-red-400">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Initial Balance Field -->
                        <div class="mb-8">
                            <label class="block text-sm font-medium text-gray-300 mb-2">
                                <div class="flex items-center gap-2">
                                    <span>💰</span>
                                    <span>Saldo Awal</span>
                                </div>
                            </label>
                            
                            <!-- Quick Select Buttons -->
                            <div class="grid grid-cols-4 gap-2 mb-4">
                                @php
                                    $balanceOptions = [
                                        '10000' => '10K',
                                        '20000' => '20K',
                                        '50000' => '50K',
                                        '100000' => '100K',
                                        '200000' => '200K',
                                        '500000' => '500K',
                                        '1000000' => '1M',
                                        'custom' => 'Custom'
                                    ];
                                @endphp
                                
                                @foreach($balanceOptions as $value => $label)
                                    <button type="button"
                                            onclick="selectBalance('{{ $value }}')"
                                            class="py-2 rounded-lg bg-gray-800/50 border border-gray-700 
                                                   text-gray-300 hover:bg-gray-700 hover:border-purple-500/50 
                                                   hover:text-white transition-all duration-300
                                                   {{ old('balance') == $value ? '!bg-purple-500/20 !border-purple-500 !text-white' : '' }}"
                                            data-value="{{ $value }}">
                                        {{ $label }}
                                    </button>
                                @endforeach
                            </div>
                            
                            <!-- Custom Input -->
                            <div id="custom-balance-container" class="hidden">
                                <div class="relative">
                                    <div class="absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-500">
                                        Rp
                                    </div>
                                    <input type="number"
                                           id="custom-balance"
                                           name="balance_custom"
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
                                   value="{{ old('balance') }}" />
                            
                            @error('balance')
                                <p class="mt-2 text-sm text-red-400">{{ $message }}</p>
                            @enderror
                            
                            <!-- Selected Balance Display -->
                            <div id="selected-balance-display" class="mt-3 p-3 rounded-lg bg-gray-800/30 hidden">
                                <div class="flex items-center justify-between">
                                    <div class="text-sm text-gray-300">Selected Balance:</div>
                                    <div id="balance-amount" class="text-lg font-bold text-white"></div>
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
                            
                            <!-- Submit Button -->
                            <button type="submit"
                                    id="submit-button"
                                    class="flex-1 group/submit relative inline-flex items-center justify-center gap-3 
                                           bg-gradient-to-r from-purple-600 to-pink-600 hover:from-purple-500 hover:to-pink-500
                                           text-white font-semibold px-6 py-3 rounded-xl shadow-lg hover:shadow-xl 
                                           transform hover:-translate-y-0.5 transition-all duration-300 disabled:opacity-50 
                                           disabled:cursor-not-allowed"
                                    disabled>
                                <div class="w-6 h-6 rounded-full bg-white/20 flex items-center justify-center 
                                           group-hover/submit:scale-110 transition-transform duration-300">
                                    <span class="text-sm">💾</span>
                                </div>
                                <span>Save Card</span>
                                <div class="absolute inset-0 bg-gradient-to-r from-purple-500 to-pink-500 rounded-xl 
                                           blur opacity-0 group-hover/submit:opacity-100 transition-opacity duration-300 -z-10"></div>
                            </button>
                        </div>
                    </form>

                    <!-- Form Instructions -->
                    <div class="mt-8 pt-6 border-t border-gray-800">
                        <div class="flex items-start gap-3">
                            <div class="w-8 h-8 rounded-lg bg-blue-500/10 flex items-center justify-center flex-shrink-0">
                                <span class="text-blue-400">ℹ️</span>
                            </div>
                            <div class="text-sm text-gray-400">
                                <p class="font-medium text-gray-300 mb-1">Instructions:</p>
                                <ul class="space-y-1">
                                    <li>1. Tap your RFID card on the reader to automatically detect UID</li>
                                    <li>2. Fill in optional owner name if needed</li>
                                    <li>3. Select initial balance for the card</li>
                                    <li>4. Click "Save Card" to register it in the system</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>

    <script>
        // RFID Scanner Simulation
        let lastUid = '';
        let isScanning = false;

        async function checkRFID() {
            if (isScanning) return;
            isScanning = true;

            try {
                const res = await fetch("{{ url('/rfid/latest') }}");
                const data = await res.json();

                if (data.uid && data.uid !== lastUid) {
                    lastUid = data.uid;
                    
                    // Update UID input
                    const uidInput = document.getElementById('uid-input');
                    uidInput.value = data.uid;
                    
                    // Show success animation
                    showScanSuccess();
                    
                    // Enable submit button
                    document.getElementById('submit-button').disabled = false;
                    
                    // Update status indicators
                    document.getElementById('rfid-status-indicator').className = 
                        'w-2 h-2 rounded-full bg-green-400 animate-pulse';
                    document.getElementById('rfid-status').textContent = 'Card detected ✓';
                    
                    // Update scanner display
                    document.getElementById('scanner-status').textContent = 'Card Scanned!';
                    document.getElementById('scanner-message').textContent = `UID: ${data.uid}`;
                    document.getElementById('scanner-message').className = 'text-sm text-green-400 mt-1';
                }
            } catch (e) {
                console.error("RFID fetch error", e);
                document.getElementById('rfid-status').textContent = 'Connection error';
                document.getElementById('rfid-status-indicator').className = 
                    'w-2 h-2 rounded-full bg-red-400 animate-pulse';
            } finally {
                isScanning = false;
            }
        }

        function showScanSuccess() {
            // Show UID status indicator
            const uidStatus = document.getElementById('uid-status');
            uidStatus.classList.remove('hidden');
            
            // Add visual feedback to input
            const uidInput = document.getElementById('uid-input');
            uidInput.classList.add('border-green-500', 'ring-2', 'ring-green-500/50');
            
            // Animate scanner beam
            const beam = document.getElementById('scanner-beam');
            beam.classList.remove('opacity-0');
            beam.classList.add('opacity-100', 'top-0');
            
            setTimeout(() => {
                beam.classList.remove('top-0', 'opacity-100');
                beam.classList.add('top-full', 'opacity-0');
                uidInput.classList.remove('border-green-500', 'ring-2', 'ring-green-500/50');
            }, 1500);
        }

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
                display.classList.remove('hidden');
                amountDisplay.textContent = formatCurrency(value);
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

        function copyToClipboard(elementId) {
            const element = document.getElementById(elementId);
            element.select();
            element.setSelectionRange(0, 99999); // For mobile devices
            
            try {
                navigator.clipboard.writeText(element.value);
                
                // Show temporary feedback
                const originalText = event.target.textContent;
                event.target.textContent = '✓ Copied';
                event.target.className = 'absolute right-10 top-1/2 transform -translate-y-1/2 text-green-400';
                
                setTimeout(() => {
                    event.target.textContent = originalText;
                    event.target.className = 'absolute right-10 top-1/2 transform -translate-y-1/2 text-gray-400 hover:text-white transition-colors duration-300';
                }, 2000);
            } catch (err) {
                console.error('Failed to copy: ', err);
            }
        }

        // Form validation
        document.getElementById('cardForm').addEventListener('submit', function(e) {
            const uid = document.getElementById('uid-input').value;
            const balance = document.getElementById('balance-input').value;
            
            if (!uid) {
                e.preventDefault();
                alert('Please scan an RFID card first');
                return false;
            }
            
            if (!balance) {
                e.preventDefault();
                alert('Please select an initial balance');
                return false;
            }
            
            // Add loading state to submit button
            const submitBtn = document.getElementById('submit-button');
            submitBtn.innerHTML = '<div class="w-5 h-5 border-2 border-white border-t-transparent rounded-full animate-spin"></div><span>Saving...</span>';
            submitBtn.disabled = true;
        });

        // Start RFID polling
        setInterval(checkRFID, 2000);
        
        // Initial check
        document.addEventListener('DOMContentLoaded', checkRFID);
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
        
        /* Custom number input styling */
        input[type="number"]::-webkit-inner-spin-button,
        input[type="number"]::-webkit-outer-spin-button {
            -webkit-appearance: none;
            margin: 0;
        }
        
        input[type="number"] {
            -moz-appearance: textfield;
        }
        
        /* Form validation styling */
        input:invalid {
            border-color: #ef4444;
        }
        
        input:valid:not(:placeholder-shown) {
            border-color: #10b981;
        }
    </style>
</x-app-layout>