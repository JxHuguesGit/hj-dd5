<?php
namespace src\Service\Writer;

use src\Collection\Collection;
use src\Domain\Criteria\MonsterSpeedTypeCriteria;
use src\Repository\MonsterSpeedTypeRepositoryInterface;

class MonsterSpeedTypeWriter
{
    public function __construct(
        private MonsterSpeedTypeRepositoryInterface $repository,
    ) {}

    private function deleteMonsterSpeedTypes(Collection $monsterSpeedTypes): void
    {
        foreach ($monsterSpeedTypes as $monsterSpeedType) {
            $obj = new MonsterSpeedTypeCriteria();
            $obj->monsterId = $monsterSpeedType->monsterId;
            $this->repository->deleteByCriteria($obj);
        }
    }

    public function replaceMonsterSpeedTypes(
        int $monsterId,
        Collection $monsterSpeedTypes
    ): void {
        $this->repository->beginTransaction();

        try {
            $criteria = new MonsterSpeedTypeCriteria();
            $criteria->monsterId = $monsterId;
            $existing = $this->repository->findAllWithCriteria($criteria);
            $this->deleteMonsterSpeedTypes($existing);

            foreach ($monsterSpeedTypes as $monsterSpeedType) {
                $this->repository->insert($monsterSpeedType);
            }
            $this->repository->commit();
        } catch (\Throwable $e) {
            $this->repository->rollBack();
            throw $e;
        }
    }
}
