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

use LogicException;

use function sprintf;

/**
 * Two icon names would be dumped under the same export name (e.g. "sub:check" and the alias "sub-check").
 */
final class ExportNameCollisionException extends LogicException implements UxIconsJsExceptionInterface
{
    public function __construct(string $name, string $otherName, string $exportName)
    {
        parent::__construct(sprintf('Icons "%s" and "%s" would both be exported as "%s", rename one of them.', $name, $otherName, $exportName));
    }
}
