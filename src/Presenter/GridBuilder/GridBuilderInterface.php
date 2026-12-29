<?php

namespace src\Presenter\GridBuilder;

use src\Collection\Collection;
use src\Utils\Grid;

interface GridBuilderInterface
{
    public function build(Collection $groups, array $params = []): Grid;
    public function gridPager(): string;
    public function gridFilter(): string;
}
