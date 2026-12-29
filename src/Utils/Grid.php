<?php

namespace src\Utils;

use src\Collection\Collection;

class Grid
{
    public function __construct(
        private Collection $items
    ) {}

    public function display(): string
    {
        $content = '';
        foreach ($this->items as $item) {
            $content .= $item;
        }
        return $content;
    }

    public function add(mixed $element): void
    {
        $this->items->add($element);
    }
}
