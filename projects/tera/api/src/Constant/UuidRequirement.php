<?php

namespace App\Constant;

/**
 * The route requirement of a `{uuid}` path variable: any 8-4-4-4-12 hexadecimal string.
 *
 * Not Symfony's Requirement::UUID, which also checks the version and variant digits: the
 * rows created while tera identified them by ULID kept their 128 bits when their column
 * became a uuid one (Version20261129120000), and their version digit is then anything.
 */
final class UuidRequirement
{
    public const string PATTERN = '[0-9a-fA-F]{8}(?:-[0-9a-fA-F]{4}){3}-[0-9a-fA-F]{12}';
}
