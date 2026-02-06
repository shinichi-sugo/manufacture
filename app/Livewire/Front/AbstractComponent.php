<?php

namespace App\Livewire\Front;

use Livewire\Component;

class AbstractComponent extends Component
{
    protected $layout = 'livewire.front.components.layout';

    public function __construct()
    {
    }

    public function rendering($view, $data)
    {
        $view->layout($this->layout);
    }
}
