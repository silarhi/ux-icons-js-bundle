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

/**
 * The bundle is registered without Symfony\UX\Icons\UXIconsBundle, whose configuration it reuses.
 */
final class MissingUxIconsBundleException extends LogicException implements UxIconsJsExceptionInterface
{
    public function __construct()
    {
        parent::__construct('SilarhiUxIconsJsBundle requires Symfony\UX\Icons\UXIconsBundle: enable it in config/bundles.php.');
    }
}
