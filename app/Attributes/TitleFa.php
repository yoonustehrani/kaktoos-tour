<?php

namespace App\Attributes;

use Attribute;

#[Attribute]
class TitleFa {
    public function __construct(public string $value) { }
} 