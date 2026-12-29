<?php

namespace src\Presenter\FormBuilder\MonsterFormBuilder;

use src\Constant\Bootstrap as B;
use src\Constant\Constant as C;
use src\Constant\Field as F;
use src\Constant\Language as L;
use src\Domain\Entity\SpeedType;
use src\Domain\Monster\Monster;
use src\Factory\ReaderFactory;
use src\Presenter\FormBuilder\CheckboxField;
use src\Presenter\FormBuilder\ExtraNumberField;
use src\Presenter\FormBuilder\FieldsetField;
use src\Presenter\FormBuilder\GroupedFields;
use src\Presenter\FormBuilder\NumberField;
use src\Presenter\FormBuilder\TextField;

class MonsterCombatFormBuilder
{
    public function __construct(
        private ReaderFactory $readerFactory
    ) {}

    public function addFields(FieldsetField $fieldset, Monster $monster): void
    {
        $fieldset
            ->addField($this->buildCaField($monster))
            ->addField($this->buildHpField($monster))
            ->addField($this->buildCrField($monster))
            ->addField($this->buildInitiativeField($monster))
            ->addField($this->buildLegendaryField($monster))
        ;

        // Ici on devrait récupérer les types de vitesse
        // et boucler dessus pour passer à chaque fois un objet TypeSpeed
        $speedTypeReader = $this->readerFactory->speedType();
        $speedTypes      = $speedTypeReader->allSpeedTypes();
        foreach ($speedTypes as $speedType) {
            $this->addSpeedSection($fieldset, $monster, $speedType);
        }
    }

    private function buildLegendaryField(Monster $monster): CheckboxField
    {
        $checkBoxAttributes = [C::OUTERDIVCLASS => B::COL_MD_2 . ' ' . B::MB3];
        if ($monster->legendary) {
            $checkBoxAttributes[C::CHECKED] = C::CHECKED;
        }
        return new CheckboxField(
            F::LEGENDARY,
            'Légendaire',
            F::LEGENDARY,
            false,
            $checkBoxAttributes
        );
    }

    private function buildInitiativeField(Monster $monster): NumberField
    {
        return new NumberField(
            F::INITIATIVE,
            L::INITIATIVE,
            $monster->initiative,
            false,
            [C::OUTERDIVCLASS => B::COL_MD_2 . ' ' . B::MB3]
        );
    }

    private function buildCrField(Monster $monster): NumberField
    {
        return new NumberField(
            F::SCORECR,
            L::FP,
            $monster->cr,
            false,
            [C::OUTERDIVCLASS => B::COL_MD_2 . ' ' . B::MB3]
        );
    }

    private function buildHpField(Monster $monster): ExtraNumberField
    {
        return new ExtraNumberField(
            F::SCOREHP,
            L::PV,
            $monster->hp,
            false,
            ['extraValue' => $monster->getExtra(F::SCOREHP)]
        );
    }

    private function buildCaField(Monster $monster): ExtraNumberField
    {
        return new ExtraNumberField(
            F::SCORECA,
            L::CA,
            $monster->ca,
            false,
            ['extraValue' => $monster->getExtra(F::SCORECA)]
        );
    }

    private function addSpeedSection(FieldsetField $fieldset, Monster $monster, SpeedType $speedType)
    {
        // Ici, on devrait récupérer un objet TypeSpeed et utiliser slug et nom.
        $monsterSpeed = $monster->speed($speedType->id);
        $frTag        = $speedType->frTag;

        $checkBoxAttributes = [C::OUTERDIVCLASS => B::COL_MD_3 . ' ' . B::PX0];
        if ($monsterSpeed->id) {
            $checkBoxAttributes[C::CHECKED] = C::CHECKED;
        }

        $innerFieldSet = new GroupedFields('', '');

        $innerFieldSet
            ->addField(new CheckboxField(
                "speed[$frTag]",
                ucfirst($frTag),
                $speedType->id,
                false,
                $checkBoxAttributes
            ))
            ->addField(new TextField(
                "value[$frTag]",
                'Distance (m)',
                $monsterSpeed->value ?? '',
                false,
                [C::OUTERDIVCLASS => B::COL_MD_3 . ' ' . B::PX0]
            ))
            ->addField(new TextField(
                "comp[$frTag]",
                'Complément',
                $monsterSpeed->extra ?? '',
                false,
                [C::OUTERDIVCLASS => B::COL_MD_6 . ' ' . B::PX0]
            ))
        ;

        $fieldset->addField($innerFieldSet);
    }
}
