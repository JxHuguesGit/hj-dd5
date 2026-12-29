<?php

namespace src\Action\Ajax\InitiativeTracker;

use src\Constant\Constant as C;
use src\Constant\Field as F;
use src\Domain\Entity\ITCharacter;
use src\Service\Domain\InitTrackCharacterService;
use src\Service\Reader\InitiativeTrackerReader;
use src\Service\Reader\InitTrackCharacterReader;
use src\Service\Writer\InitTrackCharacterWriter;
use src\Utils\Session;

final class ITLoadCharacter
{
    public function __construct(
        private InitiativeTrackerReader $itReader,
        private InitTrackCharacterReader $itcReader,
        private InitTrackCharacterWriter $writer,
        private InitTrackCharacterService $service
    ) {}

    public function execute(): array
    {
        $character = Session::fromPost(C::CHARACTER);
        $charId = $character['id'];
        $itCode = $character['initiativeTrackerId'];
        // On récupère la table associée
        $initiativeTracker = $this->itReader->initiativeTrackerByCode($itCode);
        // On récupère le personnage associé
        $itCharacter = $this->itcReader->itCharacterById($charId);
        $arrChar = $itCharacter->toArray();
        $arrChar['initiativeTrackerId'] = $initiativeTracker->id;
        unset($arrChar['id']);
        $newItChar = new ITCharacter($arrChar);
        // Si ça n'explose pas, on insère
        $this->writer->insert($newItChar);

        return [
            'asideCard' => $this->service->buildAsidePartyMember($newItChar)
        ];
    }
}
