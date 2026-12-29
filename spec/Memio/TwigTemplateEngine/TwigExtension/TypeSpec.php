<?php

/*
 * This file is part of the memio/twig-template-engine package.
 *
 * (c) Loïc Faugeron <faugeron.loic@gmail.com>
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace spec\Memio\TwigTemplateEngine\TwigExtension;

use Memio\Model\Contract;
use Memio\Model\Enum;
use Memio\Model\Mixin;
use Memio\Model\Objekt;
use PhpSpec\ObjectBehavior;

class TypeSpec extends ObjectBehavior
{
    public function it_can_be_a_non_object()
    {
        $this->filterNamespace('int')->shouldBe('int');
    }

    public function it_can_be_a_nullable_non_object()
    {
        $this->filterNamespace('?int')->shouldBe('?int');
    }

    public function it_can_be_an_object()
    {
        $this->filterNamespace('Vendor\Project\MyClass')->shouldBe('MyClass');
    }

    public function it_can_be_a_nullable_object()
    {
        $this->filterNamespace('?Vendor\Project\MyClass')->shouldBe('?MyClass');
    }

    public function it_strips_namespaces_from_union_type_parts()
    {
        $this->filterNamespace('Vendor\Project\Foo|string|null')->shouldBe('Foo|string|null');
    }

    public function it_passes_through_non_object_union_types()
    {
        $this->filterNamespace('string|int')->shouldBe('string|int');
    }

    public function it_strips_namespaces_from_intersection_type_parts()
    {
        $this->filterNamespace('Countable&Vendor\Project\Foo')->shouldBe('Countable&Foo');
    }

    public function it_strips_namespaces_from_unions_of_intersection_types()
    {
        $this->filterNamespace('(Countable&Vendor\Project\Foo)|Vendor\Project\Bar|null')->shouldBe('(Countable&Foo)|Bar|null');
    }

    public function it_can_tell_if_a_model_is_an_enum()
    {
        $this->isEnum(new Enum('Vendor\Project\Status'))->shouldBe(true);
        $this->isEnum(new Contract('Vendor\Project\MyInterface'))->shouldBe(false);
    }

    public function it_can_tell_if_a_model_is_a_mixin()
    {
        $this->isMixin(new Mixin('Vendor\Project\HasName'))->shouldBe(true);
        $this->isMixin(new Objekt('Vendor\Project\User'))->shouldBe(false);
    }
}
