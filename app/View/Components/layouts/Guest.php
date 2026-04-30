<?php

namespace App\View\Components\layouts;

use Illuminate\View\Component;

class Guest extends Component
{
    /**
     * Default SEO values (can be overridden from the component call).
     */
    public string $titlePage;
    public string $title;
    public string $description;
    public string $keywords;

    /**
     * Create a new component instance.
     *
     * You can now do:
     * <x-layouts.guest titlePage="Accueil" title="..." description="..." keywords="...">
     *   ...
     * </x-layouts.guest>
     */
    public function __construct(
        string $titlePage = '',
        string $title = '',
        string $description = '',
        string $keywords = ''
    ) {
        $this->titlePage = $titlePage;
        $this->title = $title;
        $this->description = $description;
        $this->keywords = $keywords;
    }

    /**
     * Get the view / contents that represents the component.
     *
     * @return \Illuminate\View\View
     */
    public function render()
    {
        return view('components.layouts.guest');
    }
}
