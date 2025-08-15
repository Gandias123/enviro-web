<?php

namespace App\View\Components;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class BaseLayout extends Component
{
    /**
     * Get the view / contents that represents the component.
     */
    public function render(): View|Closure|string
    {
        if (theme()->getOption('layout', 'base') === 'docs') {
            return view('layout.docs.master');
        }

        return theme()->getView('layout.master');
    }
}
