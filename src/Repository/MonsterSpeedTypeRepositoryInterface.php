<?php
namespace src\Repository;

use src\Collection\Collection;
use src\Domain\Criteria\MonsterSpeedTypeCriteria;
use src\Domain\Entity\MonsterSpeedType;

interface MonsterSpeedTypeRepositoryInterface
{
    public function beginTransaction(): void;
    public function commit(): void;
    public function rollBack(): void;

    public function insert(MonsterSpeedType $monsterSpeedType): void;
    public function deleteByCriteria(MonsterSpeedTypeCriteria $criteria): void;

    /**
     * @return Collection<MonsterSpeedType>
     */
    public function findAllWithCriteria(MonsterSpeedTypeCriteria $criteria): Collection;
}
