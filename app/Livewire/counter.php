<?php

namespace App\Livewire;

use Livewire\Component;

class Counter extends Component
{
    public $value = 0;

    public function increment()
    {
        $this->value++;
    }

    public function decrement()
    {
        $this->value--;
    }

    public function incrementBy($amount)
    {
        $this->value += $amount;
    }

    public function decrementBy($amount)
    {
        $this->value -= $amount;
    }
}
