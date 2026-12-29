<?php

/*
 * This file is part of the memio/twig-template-engine package.
 *
 * (c) Loïc Faugeron <faugeron.loic@gmail.com>
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace spec\Memio\TwigTemplateEngine\TwigExtension\Line;

use Memio\Model\Constant;
use Memio\Model\Enum;
use Memio\Model\EnumCase;
use Memio\Model\Method;
use Memio\Model\Mixin;
use Memio\TwigTemplateEngine\TwigExtension\Line\EnumLineStrategy;
use Memio\TwigTemplateEngine\TwigExtension\Line\LineStrategy;
use PhpSpec\ObjectBehavior;

class EnumLineStrategySpec extends ObjectBehavior
{
    public function it_is_a_line_strategy()
    {
        $this->shouldImplement(LineStrategy::class);
    }

    public function it_supports_enums()
    {
        $enum = (new Enum('Vendor\Project\Status'));

        $this->supports($enum)->shouldBe(true);
    }

    public function it_needs_an_empty_line_after_constants_if_it_also_has_methods()
    {
        $enum = (new Enum('Vendor\Project\Status'))
            ->addConstant(new Constant('CONSTANT_ONE', 1))
            ->addMethod(new Method('methodOne'))
        ;

        $this->needsLineAfter($enum, EnumLineStrategy::CONSTANTS_BLOCK)->shouldBe(true);
    }

    public function it_needs_an_empty_line_after_cases_if_it_also_has_constants_or_methods()
    {
        $enum = (new Enum('Vendor\Project\Status'))
            ->addCase(new EnumCase('Draft'))
        ;
        $this->needsLineAfter($enum, EnumLineStrategy::CASES_BLOCK)->shouldBe(false);

        $enum->addMethod(new Method('methodOne'));
        $this->needsLineAfter($enum, EnumLineStrategy::CASES_BLOCK)->shouldBe(true);
    }

    public function it_needs_an_empty_line_after_mixins_if_it_also_has_something_else()
    {
        $enum = (new Enum('Vendor\Project\MyStructure'))
            ->addMixin(new Mixin('Vendor\Project\HasName'))
        ;
        $this->needsLineAfter($enum, EnumLineStrategy::MIXINS_BLOCK)->shouldBe(false);

        $enum->addCase(new EnumCase('Draft'));
        $this->needsLineAfter($enum, EnumLineStrategy::MIXINS_BLOCK)->shouldBe(true);
    }
}
