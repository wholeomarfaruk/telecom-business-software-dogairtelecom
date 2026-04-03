<?php

namespace App\View\Components;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class MediaPickerField extends Component
{
    public string $field;
    public string $label;
    public mixed $value;
    public bool $required;
    public bool $multiple;
    public string $type;
    public string $placeholder;

    public function __construct(
        string $field,
        string $label = 'Media',
        $value = null,
        bool $required = false,
        bool $multiple = false,
        string $type = 'image',
        string $placeholder = 'Click to Upload'
    ) {
        $this->field = $field;
        $this->label = $label;
        $this->value = $value;
        $this->required = $required;
        $this->multiple = $multiple;
        $this->type = $type;
        $this->placeholder = $placeholder;
    }

    public function render(): View|Closure|string
    {
        return view('components.media-picker-field');
    }
}