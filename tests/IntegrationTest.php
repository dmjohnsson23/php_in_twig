<?php
namespace DMJohnson\PhpInTwig\Tests;

use Twig\Test\IntegrationTestCase;
use DMJohnson\PhpInTwig\PhpInTwigExtension;

class IntegrationTest extends IntegrationTestCase{
    public function getExtensions(){
        return [
            new PhpInTwigExtension(),
        ];
    }

    public static function getFixturesDirectory(): string{
        return __DIR__.'/Fixtures/';
    }
}