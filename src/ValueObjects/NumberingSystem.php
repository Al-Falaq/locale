<?php

declare(strict_types=1);

namespace AlFalaq\Locale\ValueObjects;

/**
 * Digit systems owned by the optional locale package (not by the core).
 */
enum NumberingSystem: string
{
    case LATN = 'latn';
    case ARAB = 'arab';
    case ARABEXT = 'arabext';
}
