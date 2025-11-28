<?php

namespace App\Controller;

use App\Core\Module\ModuleRegistry;
use App\Core\Module\ModuleScanner;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class TestModuleController extends AbstractController
{
    #[Route('/test/module/scanner', 'test_module_scanner')]
    public function testScanner(
        ModuleScanner $scanner
    ): Response
    {
        $modules = $scanner->scan();

        dd($modules);
    }

    #[Route('/test/module/registry', 'test_module_registry')]
    public function testRegistry(
        ModuleRegistry $registry
    ): Response
    {
        $registry->load();
        dd([
            "all" => $registry->getAll(),
            "test" => $registry->getByName("test"),
            "active" => $registry->getActive(),
        ]);
    }
}
