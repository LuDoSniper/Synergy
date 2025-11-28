<?php

namespace App\Core\Module;

use Psr\Log\LoggerInterface;
use Symfony\Component\Yaml\Yaml;

final class ModuleScanner
{
    public function __construct(
        private string $moduleBasePath,
        private readonly LoggerInterface $logger
    ){}

    public function scan(): array
    {
        $this->logger->info("Scanning modules");

        $manifests = [];

        foreach ($this->findManifestFiles() as $manifestPath) {
            $manifest = $this->buildManifestFromFile($manifestPath);
            if ($manifest != null) {
                $this->logger->info("manifest found and validated {$manifestPath}");
                $manifests[] = $manifest;
            }
        }

        return $manifests;
    }

    private function findManifestFiles(): array
    {
        $yamlManifestFiles = glob($this->moduleBasePath . '/*/manifest.yaml');
        $ymlManifestFiles = glob($this->moduleBasePath . '/*/manifest.yml');

        return array_unique(array_merge($yamlManifestFiles, $ymlManifestFiles));
    }

    private function buildManifestFromFile(string $manifestPath): ?ModuleManifest
    {
        $data = Yaml::parseFile($manifestPath);
        $modulePath = \dirname($manifestPath);

        try {
            return ModuleManifest::fromArray($modulePath, $data);
        } catch (\Throwable $exception) {
            $this->logger->warning($exception->getMessage());
            $this->logger->warning('Skipping module: '.$modulePath);

            return null;
        }
    }

}
