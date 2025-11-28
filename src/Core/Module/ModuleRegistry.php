<?php

namespace App\Core\Module;

final class ModuleRegistry
{
    private array $modules = [];

    public function __construct(
        private readonly ModuleScanner $scanner
    ){}

    public function load(): void
    {
        $this->modules = $this->scanner->scan();
    }

    public function getAll(): array
    {
        return $this->modules;
    }

    public function getByName(string $name): ?ModuleManifest
    {
        foreach ($this->modules as $module) {
            if ($module->getName() === $name) {
                return $module;
            }
        }

        return null;
    }

    public function getActive(): array
    {
        $modules = [];

        foreach ($this->modules as $module) {
            if ($module->isActive()) {
                $modules[] = $module;
            }
        }

        return $modules;
    }
}
