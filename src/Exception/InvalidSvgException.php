<?php

declare(strict_types=1);

/*
 * This file is part of the UX Icons JS Bundle package.
 *
 * (c) SILARHI <dev@silarhi.fr>
 *
 * This source file is subject to the MIT license that is bundled
 * with this source code in the file LICENSE.
 */

namespace Silarhi\UxIconsJsBundle\Exception;

use RuntimeException;

/**
 * The body of an icon cannot be parsed as SVG.
 */
final class InvalidSvgException extends RuntimeException implements UxIconsJsExceptionInterface
{
    public function __construct()
    {
        parent::__construct('The icon body is not valid SVG.');
    }
}
