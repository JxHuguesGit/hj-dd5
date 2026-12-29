<?php

namespace src\Controller\Compendium;

use src\Constant\Field as F;
use src\Domain\Criteria\WeaponCriteria;
use src\Page\PageList;
use src\Presenter\ListPresenter\WeaponListPresenter;
use src\Service\Reader\WeaponReader;
use src\Utils\Session;

final class WeaponCompendiumHandler implements CompendiumHandlerInterface
{
    public function __construct(
        private WeaponReader $weaponReader,
        private WeaponListPresenter $presenter,
        private PageList $page,
    ) {}

    public function render(): string
    {
        $criteria = new WeaponCriteria();
        $sourceId = Session::fromGet(F::SOURCEID, 2);
        $criteria->sourceId = $sourceId;
        $weapons = $this->weaponReader->allWeapons($criteria);
        $content = $this->presenter->present($weapons);
        return $this->page->renderAdmin('', $content);
    }
}
