<?php

namespace App\Core\Module;

use Symfony\Component\Config\Loader\Loader;
use Symfony\Component\Routing\Loader\AttributeDirectoryLoader;
use Symfony\Component\Routing\RouteCollection;

class ModuleRouteLoader extends Loader
{
    private bool $loaded = false;

    public function __construct(
        public ModuleRegistry $registry,
    ){}

    public function load(mixed $resource, ?string $type = null): mixed
    {
        $routes = new RouteCollection();

        if ($this->loaded) {
            return $routes;
        }

        $this->registry->load();
        $modules = $this->registry->getAll();

        foreach ($modules as $module) {
            $controllerDir = $module->getPath() . '/Controller';
            if (is_dir($controllerDir)) {
                $modulesRoutes = $this->import($controllerDir, 'attribute');
                if ($modulesRoutes instanceof RouteCollection) {
                    $routes->addCollection($modulesRoutes);
                }
            }
        }

        $this->loaded = true;

        return $routes;
    }

    public function supports(mixed $resource, ?string $type = null): bool
    {
        return $type === 'synergy_module';
    }
}
