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

namespace Silarhi\UxIconsJsBundle\Tests\Exception;

use LogicException;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use RuntimeException;
use Silarhi\UxIconsJsBundle\Exception\ExportNameCollisionException;
use Silarhi\UxIconsJsBundle\Exception\InvalidSvgException;
use Silarhi\UxIconsJsBundle\Exception\MissingUxIconsBundleException;
use Silarhi\UxIconsJsBundle\Exception\UxIconsJsExceptionInterface;
use Throwable;

/**
 * Each exception extends the SPL exception thrown at its place before 1.1, so existing catch blocks still catch it.
 */
final class ExceptionsTest extends TestCase
{
    /**
     * @param class-string<Throwable> $parent
     */
    #[DataProvider('provideExceptions')]
    public function testHierarchy(Throwable $exception, string $parent, string $message): void
    {
        self::assertInstanceOf(UxIconsJsExceptionInterface::class, $exception);
        self::assertInstanceOf($parent, $exception);
        self::assertSame($message, $exception->getMessage());
    }

    /**
     * @return iterable<string, array{Throwable, class-string<Throwable>, string}>
     */
    public static function provideExceptions(): iterable
    {
        yield 'export name collision' => [
            new ExportNameCollisionException('sub:check', 'sub-check', 'SubCheckIcon'),
            LogicException::class,
            'Icons "sub:check" and "sub-check" would both be exported as "SubCheckIcon", rename one of them.',
        ];
        yield 'invalid SVG' => [
            new InvalidSvgException(),
            RuntimeException::class,
            'The icon body is not valid SVG.',
        ];
        yield 'missing UXIconsBundle' => [
            new MissingUxIconsBundleException(),
            LogicException::class,
            'SilarhiUxIconsJsBundle requires Symfony\UX\Icons\UXIconsBundle: enable it in config/bundles.php.',
        ];
    }
}
