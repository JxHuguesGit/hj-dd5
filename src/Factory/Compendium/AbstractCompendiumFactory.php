<?php

namespace src\Factory\Compendium;

use src\Collection\Collection;
use src\Factory\ReaderFactory;
use src\Factory\ServiceFactory;
use src\Factory\WriterFactory;
use src\Page\PageGrid;
use src\Page\PageList;
use src\Presenter\GridBuilder\GridBuilderInterface;
use src\Renderer\TemplateRenderer;

abstract class AbstractCompendiumFactory
{
    public function __construct(
        protected TemplateRenderer $renderer,
        protected ReaderFactory $readerFactory,
        protected WriterFactory $writerFactory,
        protected ServiceFactory $serviceFactory,
    ) {}

    protected function page(object $tableBuilder): PageList
    {
        return new PageList($this->renderer, $tableBuilder);
    }

    protected function grid(GridBuilderInterface $gridBuilder): PageGrid
    {
        return new PageGrid($this->renderer, $gridBuilder);
    }
}
