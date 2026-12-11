<?php

declare(strict_types=1);

namespace CatastroSDK\Collections;

/** @extends \TypedArray\TypedArray<\CatastroSDK\DTOs\Error> */
final class ErrorArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \CatastroSDK\DTOs\Error::class;
}
