
<div>
    {{-- Messages flash --}}
    @if (session()->has('message'))
        <div class="fixed top-4 right-4 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-lg shadow-lg z-50"
             x-data="{ show: true }" x-show="show" x-transition
             x-init="setTimeout(() => show = false, 4000)">
            <div class="flex items-center">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                </svg>
                {{ session('message') }}
            </div>
        </div>
    @endif

    @if (session()->has('error'))
        <div class="fixed top-4 right-4 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-lg shadow-lg z-50">
            <div class="flex items-center">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
                {{ session('error') }}
            </div>
        </div>
    @endif

    {{-- Modal de notation --}}
    @if ($showModal && $receveur)
        <div class="fixed inset-0 bg-gray-800 bg-opacity-50 flex items-center justify-center z-50"
             x-data x-transition>
            <div class="bg-white p-6 rounded-lg shadow-xl w-96 max-w-md mx-4"
                 @click.away="$wire.fermerModal()" x-transition>

                {{-- Header du modal --}}
                <div class="flex justify-between items-center mb-6">
                    <h2 class="text-xl font-bold text-gray-800">
                        Noter {{ $receveur->name }}
                    </h2>
                    <button wire:click="fermerModal"
                            class="text-gray-400 hover:text-gray-600 text-2xl font-bold leading-none">
                        &times;
                    </button>
                </div>

                {{-- Informations sur les points disponibles --}}
                <div class="mb-6 p-4 bg-blue-50 rounded-lg border border-blue-200">
                    <div class="flex items-center">
                        <svg class="w-5 h-5 text-blue-600 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        <div>
                            <p class="text-sm text-blue-700 font-medium">
                                Points disponibles :
                                <span class="font-bold">{{ \App\Helpers\PointHelpers::pointRestantToday(auth()->id()) }}</span>
                            </p>
                        </div>
                    </div>
                </div>

                {{-- Formulaire --}}
                <form wire:submit.prevent="save">
                    <div class="mb-6">
                        <label for="points" class="block text-sm font-medium text-gray-700 mb-2">
                            Nombre de points à attribuer
                        </label>
                        <input type="number"
                               id="points"
                               wire:model="points"
                               min="1"
                               max="{{ \App\Helpers\PointHelpers::pointRestantToday(auth()->id()) }}"
                               class="border border-gray-300 rounded-lg w-full p-3 text-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all"
                               placeholder="Ex: 5">
                        @error('points')
                            <div class="mt-2 flex items-center text-red-600">
                                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                                <span class="text-sm">{{ $message }}</span>
                            </div>
                        @enderror
                    </div>

                    {{-- Boutons d'action --}}
                    <div class="flex justify-end gap-3">
                        <button type="button"
                                wire:click="fermerModal"
                                class="px-4 py-2 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-gray-500 focus:ring-offset-2 transition-colors">
                            Annuler
                        </button>
                        <button type="submit"
                                class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transition-colors flex items-center"
                                wire:loading.attr="disabled"
                                wire:target="save">
                            <span wire:loading.remove wire:target="save">
                                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/>
                                </svg>
                                Attribuer
                            </span>
                            <span wire:loading wire:target="save" class="flex items-center">
                                <svg class="animate-spin -ml-1 mr-2 h-4 w-4 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                </svg>
                                Attribution...
                            </span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    @endif
</div>



