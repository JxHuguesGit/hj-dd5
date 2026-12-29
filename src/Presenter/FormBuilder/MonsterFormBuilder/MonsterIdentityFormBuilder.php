<?php

namespace src\Presenter\FormBuilder\MonsterFormBuilder;

use src\Constant\Bootstrap as B;
use src\Constant\Constant as C;
use src\Constant\Field as F;
use src\Constant\Language as L;
use src\Domain\Monster\Monster;
use src\Factory\ReaderFactory;
use src\Presenter\FormBuilder\FieldsetField;
use src\Presenter\FormBuilder\NumberField;
use src\Presenter\FormBuilder\SelectField;
use src\Presenter\FormBuilder\TextField;

class MonsterIdentityFormBuilder
{
    public function __construct(
        private ReaderFactory $readerFactory
    ) {}

    public function addFields(FieldsetField $fieldset, Monster $monster): void
    {
        $fieldset
            ->addField($this->buildIdField($monster))
            ->addField($this->buildNomFrancais($monster))
            ->addField($this->buildNomAnglaisField($monster))
            ->addField($this->buildSlugField($monster))
            ->addField($this->buildReferenceField($monster))
        ;
    }

    private function buildIdField(Monster $monster): NumberField
    {
        return new NumberField(
            F::ID,
            'ID',
            $monster->id,
            true,
            [C::OUTERDIVCLASS => B::COL_MD_2 . ' ' . B::MB3]
        );
    }

    private function buildNomFrancais(Monster $monster): TextField
    {
        return new TextField(
            F::FRNAME,
            'Nom français',
            $monster->frName,
            false,
            [C::OUTERDIVCLASS => B::COL_MD_4]
        );
    }

    private function buildNomAnglaisField(Monster $monster): TextField
    {
        return new TextField(
            F::NAME,
            'Nom anglais',
            $monster->name,
            true,
            [C::OUTERDIVCLASS => B::COL_MD_3]
        );
    }

    private function buildSlugField(Monster $monster): TextField
    {
        return new TextField(
            F::UKTAG,
            'Slug',
            $monster->ukTag,
            true,
            [C::OUTERDIVCLASS => B::COL_MD_3]
        );
    }

    private function buildReferenceField(Monster $monster): SelectField
    {
        $reader     = $this->readerFactory->reference();
        $references = $reader->allReferences();
        $options    = [];
        foreach ($references as $reference) {
            $options[] = [C::VALUE => $reference->id, C::LABEL => $reference->name];
        }

        return new SelectField(
            F::REFID,
            L::REFERENCE,
            $monster->reference()->getId(),
            $options,
            [C::OUTERDIVCLASS => B::COL_MD_4 . ' ' . B::MB3]
        );
    }
}
