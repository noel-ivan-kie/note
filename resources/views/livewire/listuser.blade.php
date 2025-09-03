<div>
    {{-- En-tête avec points restants --}}
    <div class="bg-gradient-to-r from-blue-500 to-blue-600 text-white p-4 rounded-lg mb-6">
        <div class="flex items-center justify-between">
            <h1 class="text-xl font-bold">Notation des Utilisateurs</h1>
            <div class="text-right">
                <p class="text-sm opacity-90">Vos points restants aujourd'hui :</p>
                <p class="text-2xl font-bold">
                    {{ \App\Helpers\PointHelpers::pointRestantToday(auth()->id()) }}
                </p>
            </div>
            <div class="text-center">
                <p class="text-sm opacity-90">Vos points reçus :</p>
                <p class="text-2xl font-bold">
                    {{ \App\Helpers\PointHelpers::pointRecuToday(auth()->id()) }}
                </p>
            </div>
        </div>
    </div>



    {{-- Tableau des utilisateurs --}}
    <div class="bg-white rounded-lg shadow overflow-hidden">
        <table class="w-full">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                        Nom de l'utilisateur
                    </th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                        Points reçus aujourd'hui
                    </th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                        Action
                    </th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @forelse ($users as $user)
                    <tr class="hover:bg-gray-50 transition-colors">
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="flex items-center">
                                <div class="h-10 w-10 flex-shrink-0">
                                    <div class="h-10 w-10 rounded-full bg-blue-500 flex items-center justify-center">
                                        <span class="text-white font-medium text-sm">
                                            {{ strtoupper(substr($user->name, 0, 2)) }}
                                        </span>
                                    </div>
                                </div>
                                <div class="ml-4">
                                    <div class="text-sm font-medium text-gray-900">
                                        {{ $user->name }}
                                    </div>
                                    <div class="text-sm text-gray-500">
                                        {{ $user->email }}
                                    </div>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="flex items-center">
                                <span class="text-2xl font-bold text-green-600">
                                    {{ $user->points_recus ?? 0 }}
                                </span>
                                <span class="ml-1 text-sm text-gray-500">pts</span>
                            </div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-left text-sm font-medium">
                            @if (\App\Helpers\PointHelpers::pointRestantToday(auth()->id()) > 0)
                                <button wire:click="ouvrirModalNotation({{ $user->id }})"
                                    class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition-colors">
                                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                                    </svg>
                                    Noter
                                </button>
                            @else
                                <span
                                    class="inline-flex items-center px-4 py-2 border border-gray-300 text-sm font-medium rounded-md text-gray-500 bg-gray-100 cursor-not-allowed">
                                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728L5.636 5.636m12.728 12.728L18.364 5.636" />
                                    </svg>
                                    Plus de points
                                </span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="3" class="px-6 py-4 text-center text-gray-500">
                            <div class="flex flex-col items-center">
                                <svg class="w-12 h-12 text-gray-400 mb-2" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                                </svg>
                                <p class="text-lg">Aucun utilisateur trouvé</p>
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>



    <!-- Historique de l'utilisateur connecté en bas -->
    <div class="bg-white rounded-lg shadow p-6">
        <h2 class="text-xl font-semibold mb-6">Mon historique de points</h2>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
            <!-- Points donnés -->
            <div>
                <h3 class="font-semibold text-blue-600 mb-4">📤 Points donnés</h3>
                <div class="space-y-3">
                    @forelse($historique['donnes'] as $notation)
                        <div class="border-b pb-3">
                            <div class="flex justify-between">
                                <span class="font-medium">{{ $notation->receveur->name }}</span>
                                <span class="text-blue-600 font-bold">+{{ $notation->points_donnees }}</span>
                            </div>
                            <p class="text-sm text-gray-500">
                                {{ $notation->created_at->format('d/m/Y H:i') }}
                                @if ($notation->commentaire)
                                    • {{ $notation->commentaire }}
                                @endif
                            </p>
                        </div>
                    @empty
                        <p class="text-gray-500">Aucun point donné aujourd'hui</p>
                    @endforelse
                </div>
            </div>
        </div>
        <!-- Points reçus -->
        <div>
            <h3 class="font-semibold text-green-600 mb-4">📥 Points reçus</h3>
            <div class="space-y-3">
                @forelse($historique['recus'] as $notation)
                    <div class="border-b pb-3">
                        <div class="flex justify-between">
                            <span class="font-medium">{{ $notation->donneur->name }}</span>
                            <span class="text-green-600 font-bold">+{{ $notation->points_donnees }}</span>
                        </div>
                        <p class="text-sm text-gray-500">
                            {{ $notation->created_at->format('d/m/Y H:i') }}
                            @if ($notation->commentaire)
                                • {{ $notation->commentaire }}
                            @endif
                        </p>
                    </div>
                @empty
                    <p class="text-gray-500">Aucun point reçu aujourd'hui</p>
                @endforelse
            </div>
        </div>
    </div>
</div>
</div>
