<?php

namespace App\Attributes;

use Attribute;

#[Attribute]
class EnumIcon {
    public function __construct(public string $value) { }
} 