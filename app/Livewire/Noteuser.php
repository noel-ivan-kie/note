<?php

namespace App\Livewire;

use App\Models\User;
use App\Models\notation;
use App\Helpers\PointHelpers;
use Livewire\Component;
use Illuminate\Support\Facades\Auth;

class Noteuser extends Component
{
    public $receveur;
    public $points;
    public $showModal = false;

    protected $rules = [
        'points' => 'required|integer|min:1',
    ];

    // Écouteur pour l'événement d'ouverture du modal
    protected $listeners = ['ouvrirNotationModal'];

    public function ouvrirNotationModal($receveurId)
    {
        try {
            $this->receveur = User::findOrFail($receveurId);
            $this->reset(['points']); // reset form à l'ouverture
            $this->resetErrorBag(); // reset les erreurs
            $this->showModal = true;
        } catch (\Exception $e) {
            session()->flash('error', 'Utilisateur introuvable.');
        }
    }

    public function fermerModal()
    {
        $this->showModal = false;
        $this->reset(['points', 'receveur']);
        $this->resetErrorBag();
    }

    public function save()
    {
        $this->validate();

        $donneur = Auth::user();
        $pointsRestants = PointHelpers::pointRestantToday($donneur->id);

        if ($this->points > $pointsRestants) {
            $this->addError('points', "Points insuffisants, il vous reste $pointsRestants points.");
            return;
        }

        try {
            notation::create([
                'donneur_id' => $donneur->id,
                'receveur_id' => $this->receveur->id,
                'points_donnees' => $this->points,
            ]);

            $this->fermerModal();

            // Émettre un événement pour notifier les autres composants
            $this->dispatch('notationAjoutee');
            $this->dispatch('notationAdded'); // Pour compatibilité avec votre listener existant

            session()->flash('message', "Vous avez attribué {$this->points} points à {$this->receveur->name} !");

        } catch (\Exception $e) {
            $this->addError('points', 'Erreur lors de l\'attribution des points.');
        }
    }

    public function render()
    {
        return view('livewire.noteuser');
    }
}
