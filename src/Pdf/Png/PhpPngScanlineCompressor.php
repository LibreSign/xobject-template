<?php

// SPDX-FileCopyrightText: 2026 LibreSign
// SPDX-License-Identifier: AGPL-3.0-or-later

declare(strict_types=1);

namespace LibreSign\XObjectTemplate\Pdf\Png;

/** @internal */
final class PhpPngScanlineCompressor implements PngScanlineCompressorInterface
{
    #[\Override]
    public function compress(string $scanlines): string|false
    {
        return gzcompress($scanlines);
    }
}
