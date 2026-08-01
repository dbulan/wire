<?php

namespace App\Livewire;

use Livewire\Component;

class HelloActions extends Component
{
    public $count_inc = 0;
    public $count_mouseenter = 0;
    public $count_window = 0;
    public $count_by = 0;
    public $count_throttle = 0;

    public function increment()
    {
        $this->count_inc++;
    }
    public function mouseenter()
    {
        $this->count_mouseenter++;
    }
    public function window()
    {
        $this->count_window++;
    }
    public function clickby(int $amount)
    {
        $this->count_by += $amount;
    }
    public function throttle()
    {
        $this->count_throttle++;
    }
    public function render()
    {
        return view('livewire.hello-actions');
    }
}
