<?php

namespace App\Livewire;

use App\Models\GameModel;
use App\Models\MovesModel;
use Livewire\Component;
use Livewire\Attributes\Layout;
use Livewire\WithPagination;

#[Layout('layouts.app')]
class AllGames extends Component
{
    use WithPagination;

    public $search = '';

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function render()
    {
        return view('livewire.all-games', [
            'allgames' => GameModel::search($this->search)
            ->with('moves')
            ->orderBy('created_at', 'desc')
            ->paginate(15)
            ->withQueryString(),
        ]);
    }
}
