<?php

namespace src\Presenter\FormBuilder\MonsterFormBuilder;

use src\Constant\Bootstrap as B;
use src\Constant\Constant as C;
use src\Domain\Monster\Monster;
use src\Factory\ReaderFactory;
use src\Presenter\FormBuilder\CheckboxField;
use src\Presenter\FormBuilder\FieldsetField;
use src\Presenter\FormBuilder\HrField;
use src\Presenter\FormBuilder\NumberField;
use src\Presenter\FormBuilder\SelectField;

class MonsterSkillsFormBuilder
{
    public function __construct(
        private ReaderFactory $readerFactory
    ) {}

    public function addFields(FieldsetField $fieldset, Monster $monster): void
    {
        $this->addSkillFields($fieldset, $monster);
        $this->addLanguageFields($fieldset, $monster);
    }

    private function addSkillFields(FieldsetField $fieldset, Monster $monster): void
    {
        ////////////////////////////////////////////////////////////////////////
        // On récupère les Skills existants du monstre et on les stocke.
        $monsterSkills = $monster->skills();
        $indexed = [];
        foreach ($monsterSkills as $monsterSkill) {
            $indexed[$monsterSkill->skillId] = $monsterSkill;
        }

        // On récupère tous les Skills et on construit une Collection en reprenant
        // ceux déjà affectés au Monstre.
        $skills = $this->readerFactory->skill()->allParentSkills();

        $subFieldSet = new FieldsetField('Compétences', false, [C::CSSCLASS => B::COL_MD_4]);

        $options = [];
        $options[] = [
            C::LABEL => 'Choisir...',
            C::VALUE => ''
        ];
        foreach ($skills as $skill) {
            $options[] = [
                C::LABEL => $skill->name,
                C::VALUE => $skill->id
            ];
        }

        $subFieldSet->addField(
            new SelectField(
                'selectMonsterSkill',
                'Compétences',
                null,
                $options,
            )
        );

        $subFieldSet->addField(new HrField('', ''));

        foreach ($skills as $skill) {
            if ($indexed[$skill->id]) {
                $monsterSkill = $indexed[$skill->id];
                $subFieldSet->addField(
                    new NumberField('jointMonsterSkill[]', $skill->name, $monsterSkill->value)
                );
            }
        }

        $fieldset->addField($subFieldSet);
        ////////////////////////////////////////////////////////////////////////
    }

    private function addLanguageFields(FieldsetField $fieldset, Monster $monster): void
    {
        ////////////////////////////////////////////////////////////////////////
        // On récupère les Languages existants du monstre et on les stocke.
        $monsterLanguages = $monster->languages();
        $indexed = [];
        foreach ($monsterLanguages as $monsterLanguage) {
            $indexed[$monsterLanguage->languageId] = $monsterLanguage;
        }

        // On récupère tous les Languages et on construit une Collection en reprenant
        // ceux déjà affectés au Monstre.
        $languages = $this->readerFactory->language()->allLanguages();

        $subFieldSet = new FieldsetField('Langues', false, [C::CSSCLASS => B::COL_MD_4]);

        $options = [];
        $options[] = [
            C::LABEL => 'Choisir...',
            C::VALUE => ''
        ];
        foreach ($languages as $language) {
            $options[] = [
                C::LABEL => $language->name,
                C::VALUE => $language->id
            ];
        }

        $subFieldSet->addField(
            new SelectField(
                'selectMonsterLanguage',
                'Langues',
                null,
                $options,
            )
        );

        $subFieldSet->addField(new HrField('', ''));

        foreach ($languages as $language) {
            if ($indexed[$language->id]) {
                $monsterLanguage = $indexed[$language->id];
                if ($language->id === 7) {
                    $subFieldSet->addField(
                        new NumberField(
                            'jointMonsterLanguage[]',
                            $language->name,
                            $monsterLanguage->value,
                            false,
                            [C::STYLE => 'height: 58px;']
                        )
                    );
                } else {
                    $subFieldSet->addField(
                        new CheckboxField(
                            'jointMonsterLanguage[]',
                            $language->name,
                            $language->id,
                            false,
                            [C::CHECKED => true]
                        )
                    );
                }
            }
        }

        $fieldset->addField($subFieldSet);
        ////////////////////////////////////////////////////////////////////////
    }

    private function addVisionFields(FieldsetField $fieldset, Monster $monster): void
    {
        ////////////////////////////////////////////////////////////////////////
        // On récupère les Visions existants du monstre et on les stocke.

    }
}
