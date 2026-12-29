<?php

namespace src\Presenter\GridBuilder;

abstract class AbstractGridBuilder implements GridBuilderInterface
{
    /*
    protected function addGroupRow(Table $table, string $label, int $colspan): void
    {
        $table->addBodyRow([C::CSSCLASS => B::ROW_DARK_STRIPED])
            ->addBodyCell([
                C::CONTENT    => $label,
                C::ATTRIBUTES => [
                    C::COLSPAN => $colspan,
                    C::CSSCLASS   => B::FONT_ITALIC,
                ],
            ]);
    }

    protected function addHeader(Table $table, array $headers): self
    {
        foreach ($headers as $data) {
            if (! is_array($data)) {
                $table->addHeaderCell([C::CONTENT => $data]);
            } else {
                if (isset($data['abbr'])) {
                    $strContent = Html::getBalise('abbr', $data[C::LABEL], [C::TITLE => $data['abbr']]);
                } else {
                    $strContent = $data[C::LABEL];
                }

                if ($data['filter'] ?? false) {
                    $strContent = Html::getDiv(
                        $strContent . ' ' . Html::getIcon(
                            I::FILTER,
                            I::SOLID,
                            [
                                C::CSSCLASS => 'modal-tooltip ajaxAction',
                                C::DATA  => [
                                    C::TRIGGER => C::CLICK,
                                    C::ACTION  => C::OPENMODAL,
                                    C::TARGET  => $table->attributes[C::TARGET],
                                ],
                            ]
                        ),
                        [C::CSSCLASS => B::TEXT_NOWRAP]
                    );
                }
                $table->addHeaderCell([
                    C::CONTENT => $strContent,
                    C::ATTRIBUTES => [
                        C::CSSCLASS => $data[C::CSSCLASS] ?? '',
                    ],
                ]);

            }
        }
        return $this;
    }
    */
}
