<?php

namespace src\Factory;

use src\Presenter\ToastBuilder;
use src\Renderer\TemplateRenderer;
use src\Service\Formatter\MonsterFormatter;
use src\Service\Formatter\ShortcodeFormatter;

final class AjaxActionFactory
{
    public function __construct(
        private ReaderFactory $readerFactory,
        private ServiceFactory $serviceFactory,
        private WriterFactory $writerFactory,
        private TemplateRenderer $renderer,
        private PresenterFactory $presenterFactory,
        private MonsterFormatter $monsterFormatter,
        private ShortcodeFormatter $shortCodeFormatter,
        private ToastBuilder $toastBuilder
    ) {}


    public function make(string $className): object
    {
        $reflection = new \ReflectionClass($className);
        $constructor = $reflection->getConstructor();

        if ($constructor === null) {
            return new $className();
        }

        $arguments = [];

        foreach ($constructor->getParameters() as $parameter) {
            $type = $parameter->getType();

            if (! $type instanceof \ReflectionNamedType || $type->isBuiltin()) {
                throw new \LogicException(
                    sprintf(
                        'Impossible de résoudre la dépendance $%s de %s.',
                        $parameter->getName(),
                        $className
                    )
                );
            }

            $arguments[] = $this->resolve($type->getName());
        }

        return $reflection->newInstanceArgs($arguments);
    }


    private function resolve(string $className): object
    {
        return match ($className) {
            ReaderFactory::class => $this->readerFactory,
            ServiceFactory::class => $this->serviceFactory,
            WriterFactory::class => $this->writerFactory,
            TemplateRenderer::class => $this->renderer,
            PresenterFactory::class => $this->presenterFactory,
            MonsterFormatter::class => $this->monsterFormatter,
            ShortcodeFormatter::class => $this->shortCodeFormatter,
            ToastBuilder::class => $this->toastBuilder,

            default => $this->serviceFactory->get($className),
        };
    }
}
