<?php

namespace src\Domain\Monster;

use src\Constant\Field as F;

/*==============================================================================
Classe utilitaire d'accès aux scores d'un monstre. On a un triplet pour chaque
caractéristique, le nombre de méthodes est volontairement élevé.
==============================================================================*/

/** @SuppressWarnings("php:S1448") */
final class CharacterStats
{
    private const SCORES = [
        'str' => F::STRSCORE,
        'dex' => F::DEXSCORE,
        'con' => F::CONSCORE,
        'int' => F::INTSCORE,
        'wis' => F::WISSCORE,
        'cha' => F::CHASCORE,
    ];

    public function __construct(
        private Monster $monster
    ) {}

    public function getScore(string $carac): int
    {
        return $this->monster->getField(
            self::SCORES[$carac] ?? 0
        );
    }

    public function getExtra(string $carac): ?int
    {
        return $this->monster->getExtra($carac);
    }

    public function getModifier(int $score): int
    {
        return intdiv($score - 10, 2);
    }

    public function getModifierByStat(string $carac): int
    {
        return $this->getModifier(
            $this->getScore($carac)
        );
    }

    public function getSavingThrow(string $carac): int
    {
        return $this->getModifierByStat($carac)
            + ($this->getExtra('js' . $carac) ?? 0);
    }

    public function getProficiencyBonus(): int
    {
        return $this->monster->getField(F::PROFBONUS);
    }

    public function getPassivePerception(): int
    {
        return $this->monster->getField(F::PERCPASSIVE);
    }

    // =====================================================
    // Façades métier lisibles
    // =====================================================
    public function getStrength(): int
    {
        return $this->getScore('str');
    }

    public function getDexterity(): int
    {
        return $this->getScore('dex');
    }

    public function getConstitution(): int
    {
        return $this->getScore('con');
    }

    public function getIntelligence(): int
    {
        return $this->getScore('int');
    }

    public function getWisdom(): int
    {
        return $this->getScore('wis');
    }

    public function getCharisma(): int
    {
        return $this->getScore('cha');
    }

    /* =========================
       Méthodes métier utiles
       ========================= */
    public function getStrengthModifier(): int
    {
        return $this->getModifierByStat('str');
    }

    public function getDexterityModifier(): int
    {
        return $this->getModifierByStat('dex');
    }

    public function getConstitutionModifier(): int
    {
        return $this->getModifierByStat('con');
    }

    public function getIntelligenceModifier(): int
    {
        return $this->getModifierByStat('int');
    }

    public function getWisdomModifier(): int
    {
        return $this->getModifierByStat('wis');
    }

    public function getCharismaModifier(): int
    {
        return $this->getModifierByStat('cha');
    }

    public function getStrengthJS(): int
    {
        return $this->getSavingThrow('str');
    }

    public function getDexterityJS(): int
    {
        return $this->getSavingThrow('dex');
    }

    public function getConstitutionJS(): int
    {
        return $this->getSavingThrow('con');
    }

    public function getIntelligenceJS(): int
    {
        return $this->getSavingThrow('int');
    }

    public function getWisdomJS(): int
    {
        return $this->getSavingThrow('wis');
    }

    public function getCharismaJS(): int
    {
        return $this->getSavingThrow('cha');
    }
}
