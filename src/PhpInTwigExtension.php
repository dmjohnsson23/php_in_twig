<?php
namespace DMJohnson\PhpInTwig;

use Twig\Extension\AbstractExtension;

class PhpInTwigExtension extends AbstractExtension{
    public function getTokenParsers(){
        return [
            new PhpTokenParser(),
            new PhpMacroTokenParser(),
        ];
    }
}