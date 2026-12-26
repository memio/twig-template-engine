<?php

/*
 * This file is part of the memio/twig-template-engine package.
 *
 * (c) Loïc Faugeron <faugeron.loic@gmail.com>
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace Memio\TwigTemplateEngine\TwigExtension\Line;

use Memio\Model\Phpdoc\StructurePhpdoc;

class StructurePhpdocLineStrategy implements LineStrategy
{
    public const DESCRIPTION = 'description';
    public const DEPRECATION_TAG = 'deprecation_tag';

    public function supports($model): bool
    {
        return $model instanceof StructurePhpdoc;
    }

    public function needsLineAfter($model, string $block): bool
    {
        $hasDescription = (null !== $model->description);
        $hasApiTag = (null !== $model->apiTag);
        $hasDeprecationTag = (null !== $model->deprecationTag);

        if (self::DESCRIPTION === $block) {
            return $hasDescription && ($hasApiTag || $hasDeprecationTag);
        }
        if (self::DEPRECATION_TAG === $block) {
            return $hasApiTag && $hasDeprecationTag;
        }

        return false;
    }
}
