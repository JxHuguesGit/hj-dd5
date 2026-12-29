<?php

namespace src\Presenter\ListPresenter;

use src\Collection\Collection;
use src\Domain\Monster\Monster;
use src\Presenter\ViewModel\MonsterRow;
use src\Service\Formatter\MonsterFormatter;

final class MonsterListPresenter
{
    private Monster $monster;

    public function __construct(
        private MonsterFormatter $monsterFormatter
    ) {}

    public function present(iterable $monsters): Collection
    {
        $collection = new Collection();
        foreach ($monsters as $monster) {
            $collection->add($this->buildRow($monster));
        }
        return $collection;
    }

    private function buildRow(Monster $monster): MonsterRow
    {
        return new MonsterRow(
            id: $monster->id,
            name: $this->displayName($monster),
            ukTag: $monster->ukTag,
            cr: $this->monsterFormatter->formatCR($monster->cr),
            type: $this->formatType($monster),
            ca: $monster->ca,
            hp: $monster->hp,
            reference: $monster->reference()->getLabel() ?? '-',
            sourceCode: $monster->sourceCode
        );
    }

    public function displayName(Monster $monster): string
    {
        $name = $monster->isComplete() && $monster->frName !== ''
            ? $monster->frName
            : $monster->name;

        return $this->monsterFormatter->formatNameWithFlags(
            $name,
            $monster->isComplete(),
            $monster->frTag
        );
    }

    private function formatType(Monster $monster): string
    {
        $typeName = $monster->type()->getName();
        $subTypeName = $monster->subType()->getName();

        return $subTypeName
            ? sprintf('%s (%s)', $typeName, $subTypeName)
            : $typeName;
    }
}
