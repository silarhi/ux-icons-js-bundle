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

use Throwable;

/**
 * Implemented by every exception the package throws, to catch them all with one type.
 */
interface UxIconsJsExceptionInterface extends Throwable
{
}
