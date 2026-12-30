<?php

/**
 * This file is part of the mimmi20/ua-architecture package.
 *
 * Copyright (c) 2026-2026, Thomas Mueller <mimmi20@live.de>
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

declare(strict_types = 1);

namespace UaArchitecture;

use function mb_strtolower;

enum Architecture: string
{
    case x86 = 'x86';

    case x64 = 'x64';

    case arm = 'arm';

    case unknown = '';

    /**
     * @throws void
     *
     * @api
     */
    public static function fromName(string | null $name): self
    {
        if ($name === null) {
            return self::unknown;
        }

        return match (mb_strtolower($name)) {
            'x64', 'amd64', 'x86_64' => self::x64,
            'x86', 'ia32' => self::x86,
            'arm', 'arm64' => self::arm,
            default => self::unknown,
        };
    }
}
