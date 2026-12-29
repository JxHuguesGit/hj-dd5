<?php

namespace src\Presenter\GridBuilder;

use src\Collection\Collection;
use src\Constant\Bootstrap as B;
use src\Constant\Constant as C;
use src\Constant\Html as H;
use src\Constant\Icon as I;
use src\Constant\Language as L;
use src\Presenter\ViewModel\MonsterRow;
use src\Utils\Grid;
use src\Utils\Html;
use src\Utils\UrlGenerator;

class MonsterGridBuilder extends AbstractGridBuilder
{
    public function build(Collection $monsters, array $params = []): Grid
    {
        $grid = new Grid(
            new Collection()
        );
        foreach ($monsters as $monster) {
            /** @var \src\Presenter\ViewModel\MonsterRow $row */
            $grid->add($this->renderItem($monster));
        }
        return $grid;
    }

    private function renderItem(MonsterRow $monster): string
    {
        $urlEdit = UrlGenerator::admin(C::ONG_COMPENDIUM, C::MONSTERS, $monster->id, C::EDIT);


        $content = Html::getBalise(
            H::BALISE_H3,
            $monster->name
        ) . $this->renderInfo(
            L::TYPE,
            $monster->type . Html::getSpan(
                Html::getLink(
                    Html::getIcon(I::EDIT),
                    $urlEdit,
                    B::TEXT_DARK
                ) . ' ' . Html::getSpan(
                    Html::getIcon(I::EYE),
                    [
                        C::CSSCLASS => B::TEXT_DARK . ' info',
                        'data-monster-id' => $monster->id
                    ]
                ),
                [
                    C::CSSCLASS => B::FLOAT_END
                ]
            )
        ) . $this->renderInfo(
            L::FP,
            $monster->cr
        );

        return Html::getBalise(
            H::BALISE_ARTICLE,
            $content,
            [C::CSSCLASS => implode(
                L::SPACE,
                [B::DATA_CARD, B::SPELL_CARD, B::MONSTER_CARD, 'source', 'source-' . strtolower($monster->sourceCode)]
            )]
        );


        var_dump($monster);
        return '<article class="data-card spell-card source source-phb24"><h3><a href="/spell-agrandissement-rapetissement" class="">Agrandissement / Rapetissement</a></h3><p><strong>Niveau</strong> 2 — Transmutation</p><p><strong>Temps d\'incantation</strong> Action</p><p><strong>Portée</strong> 9 mètres</p><p><strong>Durée</strong> <i class="fa-solid fa-copyright" title="Concentration"></i> jusqu\'à 1 minute</p><p><strong>Composantes</strong> V, S, <abbr title="une pincée de poudre de fer">M</abbr></p></article>';
    }

    public function gridPager(): string
    {
        return Html::getDiv(
            Html::getIcon(I::CIRCLEPLUS),
            [
                C::CSSCLASS => 'ajaxAction grid-load-more',
                C::DATA     => [
                    C::TRIGGER => 'click',
                    C::ACTION  => 'loadMoreMonsters',
                    'next-page' => 2,
                    'per-page'  => 12
                ]
            ]
        );
    }

    public function gridFilter(): string
    {
        return Html::getDiv(
            Html::getDiv(
                Html::getIcon(
                    I::FILTER
                ) . ' Filtrer les monstres',
                [
                    C::CSSCLASS => 'ajaxAction',
                    C::DATA => [
                        C::TRIGGER => 'click',
                        C::ACTION  => 'openModal',
                        C::TARGET  => 'monsterFilter'
                    ]
                ]
            ),
            [C::CSSCLASS => 'grid-filter monster-filter']
        );
    }

    private function renderInfo(string $label, string $value): string
    {
        if ($value === '') {
            return '';
        }

        return Html::getBalise(
            H::BALISE_P,
            sprintf(
                L::STRONG_INFO,
                $label,
                $value
            )
        );
    }
}
