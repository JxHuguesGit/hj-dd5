<?php

namespace src\Presenter\FormBuilder;

use src\Collection\Collection;
use src\Constant\Constant as C;
use src\Utils\Html;

class InputGroupField extends FormField
{
    public function __construct(
        protected string $name,
        protected Collection $choices,
        protected array $params = []
    ) {
        parent::__construct($name, '', null, false, $this->params);
    }

    public function renderInput(): string
    {
        $content = '<div class="border rounded p-3">';

        foreach ($this->choices as $monsterSkill) {
            $content .= '<div class="input-group">
        <span class="input-group-text flex-grow-1">
            ' . $monsterSkill->skillId . '
        </span>
        <input
            type="text"
            class="form-control flex-grow-0"
            maxlength="3"
            style="width:4rem"
            value="' . $monsterSkill->value . '">
    </div>';
        }

        $content .= '</div><style>.jointMonsterSkill-fieldset .input-group {
    margin-bottom: -1px; /* fusionne les bordures */
}

.jointMonsterSkill-fieldset .input-group:not(:first-child) .input-group-text,
.jointMonsterSkill-fieldset .input-group:not(:first-child) .form-control {
    border-top-left-radius: 0;
    border-top-right-radius: 0;
}

.jointMonsterSkill-fieldset .input-group:not(:last-child) .input-group-text,
.jointMonsterSkill-fieldset .input-group:not(:last-child) .form-control {
    border-bottom-left-radius: 0;
    border-bottom-right-radius: 0;
}</style>';

        /*
        $params = [C::OUTERDIVCLASS => 'form-check d-flex align-items-center gap-2'];
        $i      = 0;
        foreach ($this->choices as $choice) {
            if ($choice->checked) {
                $params[C::CHECKED] = C::CHECKED;
            } else {
                unset($params[C::CHECKED]);
            }
            if (is_string($choice->slug)) {
                $checkboxField  = new CheckboxField($choice->slug, $choice->label, $choice->id, false, $params);
            } elseif ($choice instanceof CheckboxField) {
                $checkboxField  = $choice;
            } else {
                $checkboxField  = new CheckboxField($choice->slug->value, $choice->label, $choice->id, false, $params);
            }
            $content       .= Html::getDiv(
                $checkboxField->display(),
                [C::CSSCLASS => $this->params[C::CSSCLASS] ?? 'col-4' . ($i >= 3 ? ' mt-2' : '')]
            );
            $i++;
        }
        */

        return Html::getBalise(
            'fieldset',
            Html::getDiv($content, [C::CSSCLASS => 'row']),
            [C::CSSCLASS => 'fieldset ' . $this->name . '-fieldset px-3 py-0 ' . ($this->params['extraClass'] ?? '')]
        );
    }
}
