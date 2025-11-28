<?php

namespace App\Core\Module;

use Symfony\Component\EventDispatcher\EventSubscriberInterface;
use Symfony\Component\HttpKernel\Event\RequestEvent;
use Twig\Loader\FilesystemLoader;

class ModuleTwigConfigurator implements EventSubscriberInterface
{
    private bool $initialized = false;

    public function __construct(
        private ModuleRegistry $registry,
        private FilesystemLoader $twigLoader,
    ){}

    public function onKernelRequest(
        RequestEvent $event
    ): void
    {
        if ($this->initialized) {
            return;
        }

        $this->registry->load();
        $modules = $this->registry->getActive();

        foreach ($modules as $module) {
            $templatesPath = $module->getPath() . '/templates';

            if (is_dir($templatesPath)) {
                $alias = $module->getName();
                $this->twigLoader->addPath($templatesPath, $alias);
            }
        }

        $this->initialized = true;
    }

    public static function getSubscribedEvents()
    {
        return [
            'kernel.request' => 'onKernelRequest',
        ];
    }
}
