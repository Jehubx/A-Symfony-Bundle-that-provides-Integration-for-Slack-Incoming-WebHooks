<?php

$header = <<<'HEADER'
This file is part of the iXluda-Tech packages.

(c) iXluda-Tech <contact@ixluda.tech>

For the full copyright and license information, please view the LICENSE
file that was distributed with this source code.
HEADER;

$rules = [
    '@Symfony' => true,
    '@Symfony:risky' => true,
    '@PHP81Migration' => true,
    '@PHP80Migration:risky' => true,
    'array_syntax' => [
        'syntax' => 'short',
    ],
    'combine_consecutive_issets' => true,
    'combine_consecutive_unsets' => true,
    'header_comment' => [
        'header' => $header,
    ],
    'no_extra_blank_lines' => true,
    'no_php4_constructor' => true,
    'no_useless_else' => true,
    'no_useless_return' => true,
    'ordered_class_elements' => true,
    'ordered_imports' => true,
    'phpdoc_order' => true,
    'php_unit_strict' => true,
    'declare_strict_types' => true,
];

$finder = PhpCsFixer\Finder::create()
    ->in([
        __DIR__.'/src',
    ])
;

return (new PhpCsFixer\Config())
    ->setFinder($finder)
    ->setRiskyAllowed(true)
    ->setRules($rules)
    ->setUsingCache(true)
;
