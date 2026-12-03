<?php
namespace src\Service\Formatter;

use src\Constant\Bootstrap as B;
use src\Constant\Constant as C;
use src\Service\Domain\WpPostService;
use src\Utils\Html;
use src\Utils\UrlGenerator;

final class ShortcodeFormatter
{
    public function __construct(
        private WpPostService $wpPostService
    ) {
    }

    public function parse(string $content): string
    {
        $content = $this->parseSpell($content);
        $content = $this->parseFeat($content);
        $content = $this->parseRoll($content);
        $content = $this->parseBbcode($content);

        return $content;
    }

    private function parseRoll(string $content): string
    {
        return preg_replace_callback(
            '/\[roll="([+-]\d+|\d+d\d+(?:[+-]\d+)?)"\/\]/',
            function (array $matches): string {
                $displayedRoll = $matches[1];

                if (str_starts_with($displayedRoll, '+')) {
                    $roll = '1d20'.$displayedRoll;
                } else {
                    $roll = $displayedRoll;
                }

                return Html::getButton(
                    $displayedRoll,
                    [
                        C::CSSCLASS => 'dice-btn',
                        'data-dice' => $roll
                    ]
                );
            },
            $content
        );
    }

    private function parseBbcode(string $content): string
    {
        /*
        $search = ['[u]', '[/u]'];//, "\n"
        $replace = ['<u>', '</u>'];//, '<br/>'
        */
        $search = ['[b]', '[/b]', '[i]', '[/i]', '[br]'];
        $replace = ['<strong>', '</strong>', '<em>', '</em>', '<br/>'];

        return str_ireplace($search, $replace, $content);

    }

    private function parseSpell(string $content): string
    {
        return preg_replace_callback(
            '/\[spell="(.*?)"\/\]/',
            function (array $matches): string {

                $title = trim($matches[1]);

                $post = $this->wpPostService->getByTitle(ucfirst($title), 'sort');

                if ($post === null) {
                    return htmlspecialchars($title);
                }

                return Html::getLink(
                    htmlspecialchars($title),
                    UrlGenerator::spell($post->post_name)
                );
            },
            $content
        );
    }

    private function oldparseSpell(string $content): string
    {
        return preg_replace_callback(
            '/\[spell\](.*?)\[\/spell\]/',
            function (array $matches): string {

                $title = trim($matches[1]);

                $post = $this->wpPostService->getByTitle(ucfirst($title), 'sort');

                if ($post === null) {
                    return htmlspecialchars($title);
                }

                return Html::getLink(
                    htmlspecialchars($title),
                    UrlGenerator::spell($post->post_name),
                    B::TEXT_DARK
                );
            },
            $content
        );
    }

    private function parseFeat(string $content): string
    {
        return preg_replace_callback(
            '/\[feat\](.*?)\[\/feat\]/',
            function (array $matches): string {

                $title = trim($matches[1]);

                $post = $this->wpPostService->getByTitle(ucfirst($title), 'feat');

                if ($post === null) {
                    return htmlspecialchars($title);
                }

                return Html::getLink(
                    htmlspecialchars($title),
                    UrlGenerator::feat($post->post_name)
                );
            },
            $content
        );
    }
}
