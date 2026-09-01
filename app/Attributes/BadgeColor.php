<?php

namespace App\Attributes;

use Attribute;

#[Attribute]
class BadgeColor {
    public function __construct(public string $value) { }
} 