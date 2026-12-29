<?php

namespace src\Service\Formatter;

use src\Collection\Collection;
use src\Constant\Bootstrap as B;
use src\Constant\Constant as C;
use src\Constant\Field as F;
use src\Constant\Language as L;
use src\Domain\Monster\Monster;
use src\Enum\AbilityEnum;
use src\Factory\ReaderFactory;
use src\Helper\SizeHelper;
use src\Service\Calculator\MonsterCalculator;
use src\Utils\Html;
use src\Utils\Utils;

class MonsterFormatter
{
    public function __construct(
        private ReaderFactory $readerFactory
    ) {}

    public function formatName(string $ukName, string $frName): string
    {
        return $frName != '' ? $frName . ' (' . $ukName . ')' : $ukName;
    }

    public function formatNameWithFlags(
        string $name,
        bool $isComplete,
        string $frTag
    ): string {
        $html = $name;

        if (! $isComplete) {
            $html .= '<i class="float-end">🇬🇧</i>';
            if ($frTag !== 'non') {
                $html .= '<i class="float-end">🇫🇷</i>';
            }
        }
        return $html;
    }

    public function formatCA(Monster $monster): string
    {
        $ca    = $monster->combat()->getArmorClass() ?? 10;
        $extra = $monster->getExtra(F::SCORECA) ?? '';
        if ($extra !== '') {
            $ca .= ' (' . $extra . ')';
        }
        return $ca;
    }

    public function formatInitiative(Monster $monster): string
    {
        $score = $monster->combat()->getInitiative();
        return ($score < 0 ? '' : '+') . $score . ' (' . (10 + $score) . ')';
    }

    public function formatHP(Monster $monster): string
    {
        $hp    = $monster->combat()->getHitPoints() ?? 0;
        $extra = $monster->getExtra(F::SCOREHP) ?? '';
        if ($extra !== '') {
            $hp .= ' ' . $extra;
        }
        return $hp;
    }

    public function formatCR(float | int $cr): string
    {
        return match ($cr) {
            -1      => 'aucun',
            0.125   => '1/8',
            0.25    => '1/4',
            0.5     => '1/2',
            default => (string) $cr,
        };
    }

    public function getBmFromCr(float | int $cr): int
    {
        if ($cr <= 4) {
            $fp = 2;
        } elseif ($cr <= 8) {
            $fp = 3;
        } elseif ($cr <= 12) {
            $fp = 4;
        } elseif ($cr <= 16) {
            $fp = 5;
        } elseif ($cr <= 20) {
            $fp = 6;
        } elseif ($cr <= 24) {
            $fp = 7;
        } elseif ($cr <= 28) {
            $fp = 8;
        } else {
            $fp = 9;
        }
        return $fp;
    }

    public function formatTypeAndAlignement(Monster $monster): string
    {
        $gender = '';

        // Type principal
        $type                                                   = $this->readerFactory->monsterType()->monsterTypeById($monster->monstreTypeId);
        [C::LABEL => $typeName, 'gender' => $gender] = $type?->getNameAndGender();

        // Nuée
        if ($monster->swarmSize) {
            $sizeLabel = SizeHelper::toLabelFr($monster->swarmSize, $gender, true);
            $typeName  = "Nuée de $sizeLabel $typeName" . 's';
        }
        // Sous-type
        if ($monster->monsterSubTypeId) {
            $subType = $this->readerFactory->monsterSubType()->monsterSubTypeById($monster->monsterSubTypeId);
            if ($subType) {
                $typeName .= ' (' . $subType->getStrName() . ')';
            }
        }

        $typeName .= ' de taille ' . SizeHelper::toLabelFr($monster->monsterSize, $gender, false);

        $alignment = $monster->getField(F::ALGNID) ?? '';

        return $typeName . ($alignment ? ', ' . $alignment : '');
    }

    public function formatScore(Monster $monster, AbilityEnum $carac): string
    {
        $score        = $monster->stats()->getScore($carac->value) ?? 0;
        $mod          = Utils::getModAbility($score);
        $bonus        = $monster->getExtra('js' . $carac->value) ?: 0;
        $modWithBonus = Utils::getModAbility($score, $bonus);
        $mentalStats  = in_array($carac, AbilityEnum::group(C::MENTAL), true);
        return sprintf(L::FORMAT_SCORE, (2 + 3 * $mentalStats), $score, (3 + 3 * $mentalStats), $mod, (3 + 3 * $mentalStats), $modWithBonus);
    }

    public function formatSkills(Collection $monsterSkills): string
    {
        if ($monsterSkills->isEmpty()) {
            return '';
        }
        $skills = [];
        foreach ($monsterSkills as $monsterSkill) {
            $skill    = $this->readerFactory->skill()->skillById($monsterSkill->skillId);
            $skills[] = $skill->name . ' +' . $monsterSkill->value;
        }
        return sprintf(L::FORMAT_SKILLS, implode(', ', $skills));
    }

    public function formatImmunites(Collection $monsterResistances, Collection $monsterConditions): string
    {
        if ($monsterResistances->isEmpty() && $monsterConditions->isEmpty()) {
            return '';
        }
        $resistances = [];
        foreach ($monsterResistances as $monsterResistance) {
            $damageType    = $this->readerFactory->damageType()->damageTypeById($monsterResistance->typeDamageId);
            $resistances[] = $damageType->name;
        }

        $conditions = [];
        foreach ($monsterConditions as $monsterCondition) {
            $condition    = $this->readerFactory->condition()->conditionById($monsterCondition->conditionId);
            $conditions[] = $condition->name;
        }

        if (empty($resistances)) {
            $content = implode(', ', $conditions);
        } elseif (empty($conditions)) {
            $content = implode(', ', $resistances);
        } else {
            $content = implode('; ', [implode(', ', $resistances), implode(', ', $conditions)]);
        }

        return Html::getDiv(
            Html::getBalise('strong', 'Immunités') . ' ' . $content,
            [C::CSSCLASS => B::COL_12]
        );
    }

    public function formatResistances(Collection $monsterResistances, string $type): string
    {
        if ($monsterResistances->isEmpty()) {
            return '';
        }
        $resistances = [];
        foreach ($monsterResistances as $monsterResistance) {
            if ($monsterResistance->typeResistanceId != $type) {
                continue;
            }
            $damageType    = $this->readerFactory->damageType()->damageTypeById($monsterResistance->typeDamageId);
            $resistances[] = $damageType->name;
        }
        if (empty($resistances)) {
            return '';
        }

        if ($type == 'R') {
            $label = 'Résistances';
        } elseif ($type == 'V') {
            $label = 'Vulnérabilités';
        } else {
            $label = 'Erreur';
        }

        return Html::getDiv(
            Html::getBalise('strong', $label) . ' ' . implode(', ', $resistances),
            [C::CSSCLASS => B::COL_12]
        );
    }

    public function formatSenses(Monster $monster): string
    {
        $visionTypeReader        = $this->readerFactory->visionType();
        $monsterVisionTypeReader = $this->readerFactory->monsterVisionType();
        $monsterVisionTypes      = $monsterVisionTypeReader->monsterVisionTypesByMonsterId($monster->id);

        $comma = false;
        //////////////////////////////////////////////////////////////
        // Gestion des sens du monstre
        $senses = [];
        foreach ($monsterVisionTypes as $monsterVisionType) {
            $visionType = $visionTypeReader->visionTypeById($monsterVisionType->typeVisionId);
            $senses[]   = $visionType->name . ' ' . $monsterVisionType->value . ' m';
            $comma      = true;
        }
        //////////////////////////////////////////////////////////////
        return Html::getDiv(
            Html::getBalise('strong', 'Sens') . ' ' . implode(', ', $senses) .
                ($comma ? ' ; ' : '') . 'Perception passive ' . $monster->percPassive,
            [C::CSSCLASS => B::COL_12]
        );
    }

    public function formatLanguages(Monster $monster): string
    {
        $languageReader        = $this->readerFactory->language();
        $monsterLanguageReader = $this->readerFactory->monsterLanguage();
        $monsterLanguages      = $monsterLanguageReader->monsterLanguagesByMonsterId($monster->id);
        $languages             = [];
        foreach ($monsterLanguages as $monsterLanguage) {
            $language    = $languageReader->languageById($monsterLanguage->languageId);
            $languages[] = $language->name . ($monsterLanguage->value != 0 ? ' ' . $monsterLanguage->value . ' m' : '');
        }
        return Html::getDiv(
            Html::getBalise('strong', 'Langues') . ' ' . (empty($languages) ? 'Aucune' : implode(', ', $languages)),
            [C::CSSCLASS => B::COL_12]
        );
    }

    public function formatFpXpBm(Monster $monster): string
    {
        $extraPx = $monster->getExtra(F::SCOREXP) ?? '';
        $extraPb = $monster->getExtra(F::SCOREPB) ?? '';
        $bm      = $monster->profBonus;

        $content  = $this->formatCR($monster->cr);
        $content .= ' (PX ' . MonsterCalculator::calculateXp($monster->cr) . $extraPx;
        $content .= ' ; BM ' . ($bm == 0 ? '' : '+' . $bm) . $extraPb . ')</div>';

        return Html::getDiv(
            Html::getBalise('strong', L::FP) . ' ' . $content,
            [C::CSSCLASS => B::COL_12]
        );
    }

    public function formatAbility(string $name, string $description): string
    {
        $strContent = Utils::formatBBCode($description);
        return $name == 'legend'
            ? sprintf('<p>%s</p>', $strContent)
            : sprintf('<p><strong><em>%s</em></strong>. %s</p>', $name, $strContent);
    }
}
