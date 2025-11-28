<?php

namespace App\Core\Module;

final class ModuleManifest
{
    public function __construct(
        private string $name,
        private string $version,
        private string $author,
        private string $license,
        private bool $defaultActive,
        private string $path,

        private ?string $displayName = null,
        private ?string $description = "",
        private array $dependencies = [],
        private array $contributors = [],
        private ?string $category = "",
        private ?string $support = "",
    ){
        if ($this->displayName === null) {
            $this->displayName = $this->name;
        }
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function getVersion(): string
    {
        return $this->version;
    }

    public function getAuthor(): string
    {
        return $this->author;
    }

    public function getLicense(): string
    {
        return $this->license;
    }

    public function getDefaultActive(): bool
    {
        return $this->defaultActive;
    }

    public function getPath(): string
    {
        return $this->path;
    }

    public function getDisplayName(): ?string
    {
        return $this->displayName;
    }

    public function getDescription(): ?string
    {
        return $this->description;
    }

    public function getDependencies(): array
    {
        return $this->dependencies;
    }

    public function getContributors(): array
    {
        return $this->contributors;
    }

    public function getCategory(): string
    {
        return $this->category;
    }

    public function getSupport(): string
    {
        return $this->support;
    }

    public function isActive(): bool
    {
        return $this->defaultActive;
    }

    public static function fromArray(string $path, array $data): self
    {
        if (empty($data['name'])) {
            throw new \InvalidArgumentException("The module manifest name can't be empty");
        }
        if (empty($data['version'])) {
            throw new \InvalidArgumentException("The module manifest version can't be empty");
        }
        if (empty($data['author'])) {
            throw new \InvalidArgumentException("The module manifest author can't be empty");
        }
        if (empty($data['license'])) {
            throw new \InvalidArgumentException("The module manifest license can't be empty");
        }

        $displayName = $data['displayName'] ?? $data['name'];
        $description = $data['description'] ?? "";
        $dependencies = $data['dependencies'] ?? [];
        $contributors = $data['contributors'] ?? [];
        $defaultActive = $data['defaultActive'] ?? true;
        $category = $data['category'] ?? "";
        $support = $data['support'] ?? "";

        return new self(
            name: $data['name'],
            version: $data['version'],
            author: $data['author'],
            license: $data['license'],
            defaultActive: $defaultActive,
            path: $path,
            displayName: $displayName,
            description: $description,
            dependencies: $dependencies,
            contributors: $contributors,
            category: $category,
            support: $support
        );
    }
}
