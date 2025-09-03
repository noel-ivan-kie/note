<?php

namespace App\Livewire;
use App\Models\notation;
use App\Models\User;
use App\Helpers\PointHelpers;
use Livewire\Component;
use Illuminate\Support\Facades\Auth;

class Listuser extends Component
{
    protected $listeners = [
        'notationAdded' => '$refresh',
        'notationAjoutee' => '$refresh'
    ];

    public function ouvrirModalNotation($userId)
    {
        // Émettre l'événement pour ouvrir le modal dans le composant Noteuser
        $this->dispatch('ouvrirNotationModal', receveurId: $userId);
    }

    // Historique de l'utilisateur connecté
    public function getHistoriqueUtilisateurConnecte()
    {
        $userId = Auth::id();

        $historiqueDonnes = notation::with('receveur')
            ->where('donneur_id', $userId)
            ->latest()
            ->take(5)
            ->get();

        $historiqueRecus = notation::with('donneur')
            ->where('receveur_id', $userId)
            ->latest()
            ->take(5)
            ->get();

        return [
            'donnes' => $historiqueDonnes,
            'recus' => $historiqueRecus
        ];
    }

    public function render()
    {
        $users = User::whereKeyNot(auth()->id())->get()
            ->map(function ($user) {
                // Ajouter une colonne "points_recus" calculée dynamiquement
                $user->points_recus = PointHelpers::pointRecuToday($user->id);
                return $user;
            })->sortByDesc('points_recus');
        // Historique de l'utilisateur connecté
        $historique = $this->getHistoriqueUtilisateurConnecte();

        return view('livewire.listuser', [
            'users' => $users,
            'historique' => $historique
        ]);
    }
}
