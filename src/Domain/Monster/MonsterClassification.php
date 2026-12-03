<?php

namespace src\Domain\Monster;

use src\Constant\Field as F;
use src\Enum\AlignmentEnum;
use src\Enum\SizeEnum;

final class MonsterClassification
{
    public function __construct(
        private Monster $monster
    ) {}

    public function getTypeId(): int
    {
        return $this->monster->getField(F::MSTTYPEID);
    }

    public function getSubTypeId(): ?int
    {
        return $this->monster->getField(F::MSTSSTYPID);
    }

    public function getSize(): int
    {
        return $this->monster->getField(F::MSTSIZE);
    }

    public function getSwarmSize(): ?int
    {
        return $this->monster->getField(F::SWARMSIZE);
    }

    public function isSwarm(): bool
    {
        return $this->getSwarmSize() !== null;
    }

    public function getAlignmentId(): int
    {
        return $this->monster->getField(F::ALGNID);
    }

    public function getHabitat(): ?string
    {
        return $this->monster->getField(F::HABITAT);
    }


    public function getFullTypeSizeAndAlignment(): string
    {
        $fullTypeAndAlignment = '';

        if ($this->isSwarm() && $this->monster->swarmSize!=0) {
            $sizeLabel = SizeEnum::from($this->monster->swarmSize);
            $fullTypeAndAlignment .= 'Nuée de taille ' . $sizeLabel->label() . ' de ';
        }

        $fullTypeAndAlignment .= $this->monster->type()->getName();
        if ($this->monster->monsterSubTypeId !== null) {
            $subType = $this->monster->subType()->getName();
            $fullTypeAndAlignment .= ' (' . $subType . ')';
        }

        $sizeLabel = SizeEnum::from($this->monster->monsterSize);
        $fullTypeAndAlignment .= ' de taille ' . $sizeLabel->label();

        $alignmentLabel = AlignmentEnum::from($this->monster->alignmentId);
        $fullTypeAndAlignment .= ', ' . $alignmentLabel->label();
        


        /*
         . ', ' . $this->monster->alignment()->getName()
         */

        return $fullTypeAndAlignment;
    }
}
