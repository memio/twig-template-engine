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

use Memio\Model\Enum;
use Memio\PrettyPrinter\Exception\InvalidArgumentException;

class EnumLineStrategy implements LineStrategy
{
    public const CASES_BLOCK = 'cases';
    public const CONSTANTS_BLOCK = 'constants';
    public const MIXINS_BLOCK = 'mixins';

    public function supports($model): bool
    {
        return $model instanceof Enum;
    }

    public function needsLineAfter($model, string $block): bool
    {
        if (self::MIXINS_BLOCK === $block) {
            return [] !== $model->mixins && ([] !== $model->cases || [] !== $model->constants || [] !== $model->methods);
        }
        if (self::CASES_BLOCK === $block) {
            return [] !== $model->cases && ([] !== $model->constants || [] !== $model->methods);
        }
        if (self::CONSTANTS_BLOCK === $block) {
            return [] !== $model->constants && [] !== $model->methods;
        }

        throw new InvalidArgumentException('The function needs_line_after does not support given "'.$block.'"');
    }
}
