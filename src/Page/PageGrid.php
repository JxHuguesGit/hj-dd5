<?php

namespace src\Page;

use src\Collection\Collection;
use src\Constant\Constant as C;
use src\Constant\Html as H;
use src\Constant\Template;
use src\Presenter\GridBuilder\GridBuilderInterface;
use src\Renderer\TemplateRenderer;
use src\Utils\Html;

class PageGrid
{
    public function __construct(
        private TemplateRenderer $renderer,
        private GridBuilderInterface $contentBuilder
    ) {}

    public function renderAdmin(
        string $title,
        Collection $viewData,
        ?string $modalContent = null,
        ?string $toastContent = null
    ): string {
        // Section centrale (titre + grid)
        return $this->renderer->render(
            Template::GRID_PAGE,
            [
                $this->gridTitle($title),
                'monster',
                $this->contentBuilder->gridFilter(),
                $this->contentBuilder->build($viewData)->display(),
                $this->contentBuilder->gridPager(),
                $toastContent,
                $modalContent,
            ]
        );
    }

    private function gridTitle(string $title): string
    {
        if ('' === trim($title)) {
            return '';
        }

        return Html::getBalise(
            'section',
            Html::getDiv(
                Html::getBalise(H::BALISE_H1, trim($title)),
                [C::CSSCLASS => 'container page-header-inner']
            ),
            [C::CSSCLASS => 'page-header']
        );
    }
}
