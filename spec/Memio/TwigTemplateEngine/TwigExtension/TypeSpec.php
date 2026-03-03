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
}
