<?php

declare(strict_types=1);

namespace App\Tests;

use Core\Helpers\Sanitizer;
use PHPUnit\Framework\TestCase;

final class SanitizerTest extends TestCase
{
    public function testSanitizerWithBadinput(): void
    {
        $notSafeInput = "<script>alert('Hello world!');</script>";
        $output = Sanitizer::sanitize($notSafeInput);
        $this->assertEquals('&lt;script&gt;alert(&#039;Hello world!&#039;);&lt;/script&gt;', $output);
    }

    public function testSanitizerWithGoodinput(): void
    {
        $safeInput = "Hello world!";
        $output = Sanitizer::sanitize($safeInput);
        $this->assertEquals('Hello world!', $output);
    }
}
