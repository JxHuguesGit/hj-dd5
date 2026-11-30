<?php

namespace src\Factory;

use src\Constant\Constant as C;
use src\Factory\RepositoryFactory;

final class WriterFactory
{
    private array $cache = [];

    private const MAP = [
        C::MAP                    => [C::WRITER => 'MapWriter',                   C::REPO => C::MAP],
        C::MAPFOG                 => [C::WRITER => 'MapFogWriter',                C::REPO => C::MAPFOG],
        C::MAPTOKEN               => [C::WRITER => 'MapTokenWriter',              C::REPO => C::MAPTOKEN],
        C::TOKEN                  => [C::WRITER => 'TokenWriter',                 C::REPO => C::TOKEN],
        C::COMBAT                 => [C::WRITER => 'CombatWriter',                C::REPO => C::COMBAT],
        C::COMBAT_PARTICIPANT     => [C::WRITER => 'CombatParticipantWriter',     C::REPO => C::COMBAT_PARTICIPANT],
        C::FEAT                   => [C::WRITER => 'FeatWriter',                  C::REPO => C::FEAT],
        C::FEAT_ABILITY           => [C::WRITER => 'FeatAbilityWriter',           C::REPO => C::FEAT_ABILITY],
        C::FEAT_PREREQUIS         => [C::WRITER => 'FeatPreRequisWriter',         C::REPO => C::FEAT_PREREQUIS],
        C::SPELL                  => [C::WRITER => 'SpellWriter',                 C::REPO => C::SPELL],
        C::SPELL_CLASSE           => [C::WRITER => 'SpellClasseWriter',           C::REPO => C::SPELL_CLASSE],

        C::ITCHARACTER            => [C::WRITER => 'InitTrackCharacterWriter',    C::REPO => C::ITCHARACTER],
        C::INITTRACKER            => [C::WRITER => 'InitiativeTrackerWriter',     C::REPO => C::INITTRACKER],

        C::MONSTER                => [C::WRITER => 'MonsterWriter',               C::REPO => C::MONSTER],
        C::MONSTER_SPEED_TYPE     => [C::WRITER => 'MonsterSpeedTypeWriter',      C::REPO => C::MONSTER_SPEED_TYPE],
    ];

    public function __construct(
        private RepositoryFactory $repositories
    ) {}

    public function __call(string $name, array $args): object
    {
        if (!isset($this->cache[$name])) {
            $this->cache[$name] = $this->make($name);
        }

        return $this->cache[$name];
    }

    private function make(string $name): object
    {
        $config = self::MAP[$name]
            ?? throw new \BadMethodCallException("Writer inconnu : '$name'.");

        $writerClass = 'src\\Service\\Writer\\' . $config[C::WRITER];
        $repository  = $config[C::REPO];

        return new $writerClass(
            $this->repositories->$repository()
        );
    }
}
