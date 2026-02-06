<?php

namespace App\Livewire\Admin;

use Livewire\Component;

class AbstractComponent extends Component
{
    protected $layout = 'livewire.admin.components.layout';

    public function __construct()
    {
    }

    public function rendering($view, $data)
    {
        $view->layout($this->layout);
    }
}
