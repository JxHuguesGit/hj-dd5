<?php

namespace src\Action\Ajax;

use src\Constant\Constant as C;
use src\Constant\Field as F;
use src\Constant\Template as T;
use src\Domain\Monster\CharacterStats;
use src\Domain\Monster\Monster;
use src\Enum\ExperienceEnum;
use src\Factory\ReaderFactory;
use src\Presenter\ToastBuilder;
use src\Renderer\TemplateRenderer;
use src\Service\Formatter\MonsterFormatter;
use src\Service\Formatter\ShortcodeFormatter;
use src\Utils\Html;
use src\Utils\Session;

final class ShowModalMonsterAction
{
    public function __construct(
        private ReaderFactory $readerFactory,
        private MonsterFormatter $monsterFormatter,
        private ShortcodeFormatter $shortCodeFormatter,
        private ToastBuilder $toastBuilder,
        private TemplateRenderer $renderer
    ) {}

    public function execute(): array
    {
        $monsterId = Session::fromPost(F::MONSTERID);
        $option    = Session::fromPost('option');

        $monster = $this->readerFactory->monster()->monsterById($monsterId);

        $attributes = [
            $monster->identity()->getFullName(),
            $monster->classification()->getFullTypeSizeAndAlignment(),
            $this->getMonsterOverview($monster),
            $this->getMonsterScores($monster),
            $this->getMonsterAbilities($monster),
            $this->getMonsterActions($monster, 'T'),
            $this->getMonsterActions($monster, 'A'),
            $this->getMonsterActions($monster, 'R'),
        ];

        $panelContent = $this->renderer->render(
            T::MODAL_MONSTER,
            $attributes
        );

        return [
            'modal' => $panelContent
        ];
    }

    private function getMonsterActions(Monster $monster, string $type): string
    {
        switch ($type) {
            case 'T':
                $abilities = $monster->traits();
                $title     = 'Traits';
                break;
            case 'R':
                $abilities = $monster->reactions();
                $title     = 'Réactions';
                break;
            case 'A':
            default:
                $abilities = $monster->actions();
                $title     = 'Actions';
                break;
        }

        $complete = '';
        if ($abilities->isEmpty()) {
            return Html::getDiv($complete, [C::CSSCLASS => 'monster-section d-none']);
        }

        foreach ($abilities as $ability) {
            $power = $this->readerFactory->power()->powerById($ability->powerId);
            $description = $this->shortCodeFormatter->parse($power->description);
            $complete .= Html::getBalise('p', Html::getBalise('strong', $power->name) . '. ' . $description);
        }
        return Html::getDiv(
            Html::getBalise('h4', $title) .
                Html::getDiv($complete, [C::CSSCLASS => 'section-content']),
            [C::CSSCLASS => 'monster-section']
        );
    }

    private function formatAbility(string $titre, string $contenu): string
    {
        return $this->renderer->render(T::MODAL_MONSTER_ABILITY, [$titre, $contenu]);
    }

    private function getMonsterAbilities(Monster $monster): string
    {
        $complete = '';

        ////////////////////////////////////////////////////////////////////////
        // Résistances
        $monsterResistances = $monster->resistances();
        $contenuResistances = '';
        $contenuImmunites = '';
        if (!$monsterResistances->isEmpty()) {
            foreach ($monsterResistances as $monsterResistance) {
                $typeDamage = $this->readerFactory->damageType()->damageTypeById($monsterResistance->typeDamageId);
                if ('R' === $monsterResistance->typeResistanceId) {
                    $contenuResistances .= $typeDamage->name . ', ';
                } elseif ('I' === $monsterResistance->typeResistanceId) {
                    $contenuImmunites .= $typeDamage->name . ', ';
                }
            }
            if ('' !== $contenuResistances) {
                $complete .= $this->formatAbility('Résistances', trim($contenuResistances, ', '));
            }
            $contenuImmunites = trim($contenuImmunites, ', ');
        }
        ////////////////////////////////////////////////////////////////////////

        ////////////////////////////////////////////////////////////////////////
        // Immunités
        if ('' !== $contenuImmunites) {
            $contenuImmunites .= ' ; ';
        }
        $monsterConditions = $monster->conditions();
        if (!$monsterConditions->isEmpty()) {
            foreach ($monsterConditions as $monsterCondition) {
                $condition = $this->readerFactory->condition()->conditionById($monsterCondition->conditionId);
                $contenuImmunites .= $condition->name . ', ';
            }
        }
        if ('' !== $contenuImmunites) {
            $complete .= $this->formatAbility('Immunités', trim(trim($contenuImmunites, ', '), ' ; '));
        }
        ////////////////////////////////////////////////////////////////////////

        ////////////////////////////////////////////////////////////////////////
        // Compétences
        $monsterSkills = $monster->skills();
        if (!$monsterSkills->isEmpty()) {
            $contenu = '';
            foreach ($monsterSkills as $monsterSkill) {
                $skill = $this->readerFactory->skill()->skillById($monsterSkill->skillId);
                $value = $monsterSkill->value;
                $contenu .= $skill->name . ' ' . $this->formatModifier($value) . ', ';
            }
            $complete .= $this->formatAbility('Compétences', trim($contenu, ', '));
        }
        ////////////////////////////////////////////////////////////////////////

        ////////////////////////////////////////////////////////////////////////
        // Sens
        $monsterVisions = $monster->visions();
        $contenu = '';
        if (!$monsterVisions->isEmpty()) {
            foreach ($monsterVisions as $monsterVision) {
                $visionType = $this->readerFactory->visionType()->visionTypeById($monsterVision->typeVisionId);
                $value = $monsterVision->value;
                $contenu .= $visionType->name . ' ' . $value . ' m, ';
            }
            $contenu = trim($contenu, ', ') . ' ; ';
        }
        $perceptionPassive = 10 + $monster->stats()->getWisdomModifier();
        $contenu .= 'Perception passive ' . $perceptionPassive;
        $complete .= $this->formatAbility('Sens', $contenu);
        ////////////////////////////////////////////////////////////////////////

        ////////////////////////////////////////////////////////////////////////
        // Langues
        $monsterLanguages = $monster->languages();
        if (!$monsterLanguages->isEmpty()) {
            $contenu = '';
            foreach ($monsterLanguages as $monsterLanguage) {
                $language = $this->readerFactory->language()->languageById($monsterLanguage->languageId);
                $contenu .= $language->name . ', ';
            }
            $complete .= $this->formatAbility('Langues', trim($contenu, ', '));
        } else {
            $complete .= $this->formatAbility('Langues', 'aucune');
        }
        ////////////////////////////////////////////////////////////////////////

        ////////////////////////////////////////////////////////////////////////
        // Bonus de maîtrise
        $bm = $this->monsterFormatter->getBmFromCr($monster->cr);
        $complete .= $this->formatAbility('Bonus de Maîtrise', $this->formatModifier($bm));
        ////////////////////////////////////////////////////////////////////////

        /*
        <>Immunités</span>
        <>Fire</span>
        <>Vulnerabilités</span>
        <>Bludgeoning</span>
        <></span>
        <>+7</span>
        */

        return $complete;
    }

    private function getMonsterScores(Monster $monster): string
    {
        $characterStats = new CharacterStats($monster);

        $attributes = [
            $this->formatModifier($characterStats->getStrengthJS()),
            $characterStats->getStrength(),
            $this->formatModifier($characterStats->getStrengthModifier()),
            $this->formatModifier($characterStats->getDexterityJS()),
            $characterStats->getDexterity(),
            $this->formatModifier($characterStats->getDexterityModifier()),
            $this->formatModifier($characterStats->getConstitutionJS()),
            $characterStats->getConstitution(),
            $this->formatModifier($characterStats->getConstitutionModifier()),
            $this->formatModifier($characterStats->getIntelligenceJS()),
            $characterStats->getIntelligence(),
            $this->formatModifier($characterStats->getIntelligenceModifier()),
            $this->formatModifier($characterStats->getWisdomJS()),
            $characterStats->getWisdom(),
            $this->formatModifier($characterStats->getWisdomModifier()),
            $this->formatModifier($characterStats->getCharismaJS()),
            $characterStats->getCharisma(),
            $this->formatModifier($characterStats->getCharismaModifier()),
        ];

        return $this->renderer->render(
            T::MODAL_MONSTER_SCORES,
            $attributes
        );
    }

    private function formatModifier(int $modifier): string
    {
        return ($modifier < 0 ? '' : '+') . $modifier;
    }

    private function getMonsterOverview(Monster $monster): string
    {
        ////////////////////////////////////////////////////////////////////////
        // HP
        $strExtraHp = $monster->getExtra('hp');
        preg_match("#^\(([0-9d +]+)?#", $strExtraHp, $matches);
        $strHp = $monster->hp .
            ' (<button class="dice-btn" data-dice="' .
            str_replace(' ', '', trim($matches[1])) .
            '">' .
            $matches[1] .
            '</button>)';
        ////////////////////////////////////////////////////////////////////////

        ////////////////////////////////////////////////////////////////////////
        // Vitesse
        $mstSpeedTypes = $monster->getSpeedTypeEntities();
        $strSpeed = '';
        foreach ($mstSpeedTypes as $mstSpeedType) {
            $speedType = $this->readerFactory->speedType()->speedTypeById($mstSpeedType->typeSpeedId);
            if ($speedType->name != 'Marche') {
                $strSpeed .= $speedType->name . ' ';
            }
            $strSpeed .= $mstSpeedType->value . ' m';
            if ($mstSpeedType->extra != '') {
                $strSpeed .= ' (' . $mstSpeedType->extra . ')';
            }
            $strSpeed .= ', ';
        }
        $strSpeed = rtrim($strSpeed, ', ');
        ////////////////////////////////////////////////////////////////////////

        ////////////////////////////////////////////////////////////////////////
        // Facteur de Puisance
        $strFP = $this->monsterFormatter->formatCR($monster->cr);
        $strXp = ExperienceEnum::fromFactor($monster->cr)->xp();
        ////////////////////////////////////////////////////////////////////////

        ////////////////////////////////////////////////////////////////////////
        // Initiative
        $bonusInitiative = $monster->stats()->getDexterityModifier();
        $strInitiative = $this->formatModifier($bonusInitiative) . ' (' . (10 + $bonusInitiative) . ')';
        ////////////////////////////////////////////////////////////////////////

        $attributes = [
            $monster->ca,
            $strHp,
            $strSpeed,
            $strFP,
            $strXp,
            $strInitiative,
        ];

        return $this->renderer->render(
            T::MODAL_MONSTER_OVERVIEW,
            $attributes
        );
    }
}
