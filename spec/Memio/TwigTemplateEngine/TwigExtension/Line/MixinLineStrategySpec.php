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
use Memio\Model\Method;
use Memio\Model\Mixin;
use Memio\Model\Property;
use Memio\TwigTemplateEngine\TwigExtension\Line\LineStrategy;
use Memio\TwigTemplateEngine\TwigExtension\Line\MixinLineStrategy;
use PhpSpec\ObjectBehavior;

class MixinLineStrategySpec extends ObjectBehavior
{
    public function it_is_a_line_strategy()
    {
        $this->shouldImplement(LineStrategy::class);
    }

    public function it_supports_mixins()
    {
        $mixin = new Mixin('Vendor\Project\HasName');

        $this->supports($mixin)->shouldBe(true);
    }

    public function it_needs_an_empty_line_after_constants_if_it_also_has_properties()
    {
        $mixin = (new Mixin('Vendor\Project\HasName'))
            ->addConstant(new Constant('CONSTANT_ONE', 1))
            ->addProperty(new Property('filename'))
            ->addProperty(new Property('content'))
        ;

        $this->needsLineAfter($mixin, MixinLineStrategy::CONSTANTS_BLOCK)->shouldBe(true);
    }

    public function it_needs_an_empty_line_after_constants_if_it_also_has_methods()
    {
        $mixin = (new Mixin('Vendor\Project\HasName'))
            ->addConstant(new Constant('CONSTANT_ONE', 1))
            ->addMethod(new Method('write'))
        ;

        $this->needsLineAfter($mixin, MixinLineStrategy::CONSTANTS_BLOCK)->shouldBe(true);
    }

    public function it_needs_an_empty_line_after_properties_if_it_also_has_methods()
    {
        $mixin = (new Mixin('Vendor\Project\HasName'))
            ->addProperty(new Property('filename'))
            ->addMethod(new Method('write'))
        ;

        $this->needsLineAfter($mixin, MixinLineStrategy::PROPERTIES_BLOCK)->shouldBe(true);
    }

    public function it_needs_an_empty_line_after_mixins_if_it_also_has_something_else()
    {
        $mixin = (new Mixin('Vendor\Project\MyStructure'))
            ->addMixin(new Mixin('Vendor\Project\HasName'))
        ;
        $this->needsLineAfter($mixin, MixinLineStrategy::MIXINS_BLOCK)->shouldBe(false);

        $mixin->addProperty(new Property('name'));
        $this->needsLineAfter($mixin, MixinLineStrategy::MIXINS_BLOCK)->shouldBe(true);
    }
}
