<?php

namespace src\Presenter\FormBuilder\MonsterFormBuilder;

use src\Constant\Bootstrap as B;
use src\Constant\Constant as C;
use src\Constant\Field as F;
use src\Domain\Monster\Monster;
use src\Factory\ReaderFactory;
use src\Presenter\FormBuilder\FieldsetField;
use src\Presenter\FormBuilder\NumberField;

class MonsterCharacteristicsFormBuilder
{
    public function __construct(
        private ReaderFactory $readerFactory
    ) {}

    public function addFields(FieldsetField $fieldset, Monster $monster): void
    {
        $attributes = [C::OUTERDIVCLASS => B::COL_MD_2 . ' ' . B::MB3];

        $fieldset
            ->addField(new NumberField(
                F::STRSCORE,
                'Force',
                $monster->strScore,
                false,
                $attributes
            ))
            ->addField(new NumberField(
                "extra[jsstr]",
                'JS',
                $monster->getExtra('jsstr'),
                false,
                $attributes
            ))
            ->addField(new NumberField(
                F::DEXSCORE,
                'Dextérité',
                $monster->dexScore,
                false,
                $attributes
            ))
            ->addField(new NumberField(
                "extra[jsdex]",
                'JS',
                $monster->getExtra('jsdex'),
                false,
                $attributes
            ))
            ->addField(new NumberField(
                F::CONSCORE,
                'Constitution',
                $monster->conScore,
                false,
                $attributes
            ))
            ->addField(new NumberField(
                "extra[jscon]",
                'JS',
                $monster->getExtra('jscon'),
                false,
                $attributes
            ))
            ->addField(new NumberField(
                F::INTSCORE,
                'Intelligence',
                $monster->intScore,
                false,
                $attributes
            ))
            ->addField(new NumberField(
                "extra[jsint]",
                'JS',
                $monster->getExtra('jsint'),
                false,
                $attributes
            ))
            ->addField(new NumberField(
                F::WISSCORE,
                'Sagesse',
                $monster->wisScore,
                false,
                $attributes
            ))
            ->addField(new NumberField(
                "extra[jswis]",
                'JS',
                $monster->getExtra('jswis'),
                false,
                $attributes
            ))
            ->addField(new NumberField(
                F::CHASCORE,
                'Charisme',
                $monster->chaScore,
                false,
                $attributes
            ))
            ->addField(new NumberField(
                "extra[jscha]",
                'JS',
                $monster->getExtra('jscha'),
                false,
                $attributes
            ))
        ;
    }
}
