<?php

namespace src\Domain\Criteria;

use src\Constant\Constant as C;
use src\Constant\Field as F;
use src\Domain\Criteria\Attributes\Compare;
use src\Domain\Criteria\Attributes\Equals;

final class ITCharacterCriteria extends BaseCriteria
{
    #[Equals(F::ITID)]
    public ?int $initiativeTrackerId = null;

    #[Compare(field: F::ITID, operator: Compare::NEQ)]
    public ?int $neqInitiativeTrackerId = null;

    #[Equals(F::ACTIVE)]
    public ?int $active = null;

    #[Equals(F::CHARACTERTYPE)]
    public ?string $characterType = null;

    public array $orderBy = [
        F::NAME => C::ASC
    ];
}
