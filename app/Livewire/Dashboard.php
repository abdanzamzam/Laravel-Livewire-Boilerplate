<?php

namespace App\Livewire;

use Livewire\Component;

class Dashboard extends Component
{
    public string $greeting = '';

    public function mount(): void
    {
        $hour = now()->hour;

        $this->greeting = match (true) {
            $hour < 12 => 'Selamat Pagi',
            $hour < 15 => 'Selamat Siang',
            $hour < 18 => 'Selamat Sore',
            default    => 'Selamat Malam',
        };
    }

    public function render()
    {
        return view('livewire.dashboard')
            ->layout('layouts.app', ['header' => 'Dashboard']);
    }
}
