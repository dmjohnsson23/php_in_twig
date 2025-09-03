<?php

/*
 * 
 */

namespace DMJohnson\PhpInTwig;

use Twig\Attribute\YieldReady;
use Twig\Compiler;
use Twig\Node\Expression\AssignNameExpression;
use Twig\Node\Node;
use Twig\Node\TextNode;

/**
 * Represents a block of raw PHP code embedded in Twig
 */
#[YieldReady]
class PhpNode extends Node{
    public function __construct(TextNode $body, ?Node $with, ?Node $set, bool $context, int $lineno){
        $nodes = ['body' => $body];
        if (!$context && null !== $with) {
            $nodes['with'] = $with;
        }
        if (null !== $set) {
            $nodes['set'] = $set;
        }

        parent::__construct($nodes, ['context'=>$context], $lineno);
    }

    public function compile(Compiler $compiler): void{
        $compiler->addDebugInfo($this);

        $compiler
            ->write("\$context = \\array_merge(\n")
            ->indent()
            ->write("\$context,\n")
            ->write("yield from \\call_user_func(\n")
            ->indent()
            ->write("function(){\n")
            ->indent()
            ->write("\\extract(\\func_get_arg(0));\n")
            ->write("\\ob_start();\n") // Capture echoes
            ->raw($this->getNode('body')->getAttribute('data'))
            ->raw("\n")
            ->write("yield \\ob_get_clean();\n") // Redirect captured echoes
        ;
        if ($this->hasNode('set')){
            // Return values to set
            $compiler->write('return \\compact([');
            foreach ($this->getNode('set') as $idx => $node) {
                if ($idx) {
                    $compiler->raw(', ');
                }

                $compiler->string($node->getAttribute('name'));
            }
            $compiler->raw("]);\n");
        }
        else{
            $compiler->write("return [];\n");
        }
        $compiler
            ->outdent()
            ->write("},\n") // End closure
        ;
        if ($this->hasNode('with')){
            // Context variables to inject
            $compiler->subcompile($this->getNode('with'));
        }
        elseif($this->hasAttribute('context') && $this->getAttribute('context')){
            $compiler->write("\$context\n");
        }
        else{
            $compiler->write("[]\n");
        }
        $compiler
            ->outdent()
            ->write(")\n") // End call_user_func()
            ->outdent()
            ->write(");\n") // End array_merge()
        ;
    }
}