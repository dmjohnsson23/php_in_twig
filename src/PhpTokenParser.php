<?php

/*
 * 
 */

namespace DMJohnson\PhpInTwig;

use Twig\Node\Node;
use Twig\Token;
use Twig\TokenParser\AbstractTokenParser;

/**
 * Creates a nested scope containing raw PHP code
 *
 * @internal
 */
final class PhpTokenParser extends AbstractTokenParser{
    public function parse(Token $token): Node{
        $stream = $this->parser->getStream();

        $with = null;
        $context = false;
        if ($stream->nextIf(Token::NAME_TYPE, 'with')) {
            if ($stream->nextIf(Token::NAME_TYPE, 'context')) {
                $context = true;
            }
            else{
                $with = $this->parser->parseExpression();
            }
        }

        $stream->expect(Token::BLOCK_END_TYPE);

        $body = $this->parser->subparse([$this, 'decideWithEnd'], true);

        $set = null;
        if ($stream->nextIf(Token::NAME_TYPE, 'set')) {
            $set = $this->parseAssignmentExpression();
        }

        $stream->expect(Token::BLOCK_END_TYPE);

        return new PhpNode($body, $with, $set, $context, $token->getLine());
    }

    public function decideWithEnd(Token $token): bool{
        return $token->test('endphp');
    }

    public function getTag(): string{
        return 'php';
    }
}