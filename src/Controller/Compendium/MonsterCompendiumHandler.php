<?php

namespace src\Controller\Compendium;

use src\Collection\Collection;
use src\Constant\Constant as C;
use src\Constant\Field as F;
use src\Domain\Criteria\MonsterCriteria;
use src\Domain\Entity\MonsterSpeedType;
use src\Domain\Monster\Monster;
use src\Factory\ReaderFactory;
use src\Factory\WriterFactory;
use src\Page\PageForm;
use src\Page\PageGrid;
use src\Presenter\FormBuilder\MonsterFormBuilder\MonsterFormBuilder;
use src\Presenter\ListPresenter\MonsterListPresenter;
use src\Presenter\ToastBuilder;
use src\Renderer\TemplateRenderer;
use src\Utils\Session;

class MonsterCompendiumHandler implements CompendiumHandlerInterface
{
    private string $toastContent = '';
    private ?Collection $speedTypes = null;
    private bool $speedChanged = false;

    public function __construct(
        private MonsterListPresenter $presenter,
        private PageGrid $page,
        private ToastBuilder $toastBuilder,
        private TemplateRenderer $templateRenderer,
        private ReaderFactory $readerFactory,
        private WriterFactory $writerFactory,
    ) {}

    public function render(): string
    {
        $action = Session::fromGet(C::ACTION);
        $slug   = (int) Session::fromGet(C::SLUG);

        $monster = $this->readerFactory->monster()->monsterById($slug);

        if (Session::isPostSubmitted()) {
            return $this->handleSubmit($action, $monster);
        }

        return match (true) {
            $action === C::EDIT && $slug !== '' => $this->renderEdit($monster),
            $action === C::NEW                  => $this->renderEdit($monster),
            default                             => $this->renderGrid(),
        };
    }

    protected function handleSubmit(string $action, Monster $monster): string
    {
        return match ($action) {
            C::EDIT => $this->handleEditSubmit($monster),
            //C::NEW  => $this->handleNewSubmit($monster),
            default => $this->renderGrid(),
        };
    }

    private function initBoolean(
        Monster &$monster,
        bool &$hasChanged,
        string $field,
        $value
    ): void {
        // Gestion des booléens
        $boolValue = ($value === $field ? 1 : 0);
        if ($monster->$field != ($value === $field ? 1 : 0)) {
            $monster->$field = $boolValue;
            $hasChanged = true;
        }
    }

    private function initEntity(Monster &$monster, bool &$hasChanged): void
    {
        foreach (Monster::EDITABLE_FIELDS as $field) {
            $value = Session::fromPost($field, 'err');
            if (in_array($field, [F::LEGENDARY])) {
                $this->initBoolean($monster, $hasChanged, $field, $value);
                continue;
            }

            if (F::MSTTYPEID === $field) {
                [$typeId, $subTypeId] = explode('|', $value);
                if ($monster->monstreTypeId != $typeId || (0 + $monster->monsterSubTypeId) != $subTypeId) {
                    $monster->monstreTypeId = $typeId;
                    $monster->monsterSubTypeId = $subTypeId;
                    $hasChanged = true;
                }
                continue;
            }

            if ($value === 'err' || $monster->$field == $value) {
                continue;
            }

            // Champ standard
            $monster->$field    = $value;
            $hasChanged = true;
        }

        $this->initExtra($monster, $hasChanged);
        $this->initSpeed($monster, $hasChanged);
        $this->initSkill($monster, $hasChanged);
        $this->initLanguage($monster, $hasChanged);
    }

    private function initExtra(Monster &$monster, bool &$hasChanged): void
    {
        $extra = Session::fromPost(F::EXTRA);
        foreach ($extra as $key => $value) {
            $stored = $monster->getExtra($key);
            if ('' !== $value && $stored != $value) {
                $monster->setExtra($key, $value);
                $hasChanged = true;
                $this->toastContent .= $this->toastBuilder->debug("Mise à jour du champ extra.");
            }
        }
    }

    private function initSpeed(Monster &$monster, bool &$hasChanged): void
    {
        $speed = Session::fromPost(F::SPEED);
        $value = Session::fromPost(F::VALUE);
        $comp  = Session::fromPost('comp');
        // On a la liste des identifiants dans les value et les types de déplacement dans les key
        $speedTypes = $this->speedTypes ?? $this->readerFactory->speedType()->allSpeedTypes();

        $newMonsterTypeSpeeds = new Collection();
        foreach ($speedTypes as $speedType) {
            $monsterSpeedType = $monster->speed($speedType->id);
            if (
                // Si elle existait et n'existe plus
                $speed[$speedType->frTag] === null && $monsterSpeedType !== null ||
                // Si elle n'existait pas et existe maintenant
                $speed[$speedType->frTag] !== null && $monsterSpeedType === null ||
                // Si elle existait mais a évolué
                $value[$speedType->frTag] != $monsterSpeedType->value ||
                $comp[$speedType->frTag] != $monsterSpeedType->extra
            ) {
                $hasChanged = true;
                $this->speedChanged = true;
            }

            if ($speed[$speedType->frTag] === null) {
                // Si elle n'existe plus, on n'a pas besoin de l'ajouter à la liste des existantes
                continue;
            }
            $attributes = [
                F::MONSTERID   => $monster->id,
                F::TYPESPEEDID => $speedType->id,
                F::VALUE       => (float) $value[$speedType->frTag],
                F::EXTRA       => $comp[$speedType->frTag]
            ];
            $newMonsterTypeSpeeds->add(new MonsterSpeedType($attributes));
        }

        if ($this->speedChanged) {
            $monster->setSpeedTypeEntities($newMonsterTypeSpeeds);
        }
    }

    private function initSkill(Monster &$monster, bool &$hasChanged): void
    {
        $jointMonsterSkill = Session::fromPost('jointMonsterSkill');
        var_dump($jointMonsterSkill);
    }

    private function initLanguage(Monster &$monster, bool &$hasChanged): void
    {
        $jointMonsterLanguage = Session::fromPost('jointMonsterLanguage');
        var_dump($jointMonsterLanguage);
    }

    private function controlSpeed(Monster $monster): bool
    {
        $blnOk = true;
        $speedTypes = $this->speedTypes ?? $this->readerFactory->speedType()->allSpeedTypes();
        foreach ($speedTypes as $speedType) {
            $monsterSpeedType = $monster->speed($speedType->id);
            if ($monsterSpeedType !== null && $monsterSpeedType->value == 0) {
                $this->toastContent .= $this->toastBuilder->warning("La Vitesse ne peut pas être nulle.");
                $blnOk = false;
            }
        }
        return $blnOk;
    }

    private function controlEntity(Monster $monster): bool
    {
        $blnOk = true;
        if ($monster->frName == '') {
            $this->toastContent .= $this->toastBuilder->warning("Le nom français doit être saisi.");
            $blnOk = false;
        }
        if ($monster->reference()->getId() == 0) {
            $this->toastContent .= $this->toastBuilder->warning("La source doit être saisie.");
            $blnOk = false;
        }
        return $blnOk;
    }

    protected function handleEditSubmit(Monster $monster): string
    {
        $hasChanged = false;
        $this->initEntity($monster, $hasChanged);

        if (!$hasChanged) {
            $this->toastContent .= $this->toastBuilder->info("Aucun changement détecté. La mise à jour n'a pas été faite.");
            return $this->renderEdit($monster);
        }

        $doUpdate = true;
        if (!$this->controlEntity($monster)) {
            $this->toastContent .= $this->toastBuilder->error("Un champ obligatoire n'a pas été saisi ou a une valeur erronnée.");
            $doUpdate = false;
        }
        if (!$this->controlSpeed($monster)) {
            $this->toastContent .= $this->toastBuilder->error("Une Vitesse a été mal saisie.");
            $doUpdate = false;
        }

        if (!$doUpdate) {
            return $this->renderEdit($monster);
        }


        $this->writerFactory
            ->monster()
            ->updatePartial($monster, array_merge([F::EXTRA], Monster::EDITABLE_FIELDS));
        if ($this->speedChanged) {
            $this->writerFactory
                ->monsterSpeedType()
                ->replaceMonsterSpeedTypes(
                    $monster->id,
                    $monster->getSpeedTypeEntities()
                );
        }
        $this->toastContent .= $this->toastBuilder->success("Le monstre a été correctement mis à jour.");
        return $this->renderEdit($monster);
    }

    protected function renderEdit(Monster $monster): string
    {
        $page = new PageForm(
            $this->templateRenderer,
            new MonsterFormBuilder($this->readerFactory),
            $this->toastContent
        );
        return $page->renderAdmin('', $monster);
    }

    protected function renderGrid(): string
    {
        $criteria = new MonsterCriteria();
        $criteria->limit = 12;
        $monsters       = $this->readerFactory->monster()->allMonsters($criteria);
        $presentContent = $this->presenter->present($monsters);
        return $this->page->renderAdmin('', $presentContent, $this->toastContent);
    }
}
