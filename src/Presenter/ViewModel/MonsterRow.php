<?php

namespace src\Presenter\ViewModel;

final class MonsterRow
{
    public function __construct(
        public int $id,
        public string $name,
        public string $ukTag,
        public string $cr,
        public string $type,
        public string $ca,
        public string $hp,
        public string $reference,
        public string $sourceCode
    ) {}
}
