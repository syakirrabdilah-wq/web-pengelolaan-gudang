<?php

namespace App\Livewire;

use App\Models\Category;
use App\Models\Item;
use App\Models\User;
use Livewire\Component;

class Dashboard extends Component
{
    public function render(): mixed
    {
        $isSuperadmin = auth()->user()->role === 'superadmin';

        return view('livewire.dashboard', [
            'categoryCount' => Category::count(),
            'itemCount' => Item::count(),
            'adminCount' => $isSuperadmin ? User::query()->where('role', 'admin')->count() : null,
        ])->layout('layouts.app', ['title' => 'Dashboard']);
    }
}
