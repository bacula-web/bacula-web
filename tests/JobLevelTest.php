<?php

declare(strict_types=1);

namespace App\Tests;

use App\Entity\Bacula\Job;
use PHPUnit\Framework\TestCase;
use ReflectionProperty;

final class JobLevelTest extends TestCase
{
    /**
     * @dataProvider levelProvider
     */
    public function testGetLevel(string $level, string $expected): void
    {
        $job = new Job();
        $property = new ReflectionProperty(Job::class, 'level');
        $property->setValue($job, $level);

        self::assertSame($expected, $job->getLevel());
    }

    public function levelProvider(): array
    {
        return [
            'differential' => ['D', 'Differential'],
            'incremental' => ['I', 'Incremental'],
            'full' => ['F', 'Full'],
            'init catalog' => ['V', 'InitCatalog'],
            'catalog' => ['C', 'Catalog'],
            'volume to catalog' => ['O', 'VolumeToCatalog'],
            'disk to catalog' => ['d', 'DiskToCatalog'],
            'data' => ['A', 'Data'],
            'empty' => ['', 'None'],
            'space' => [' ', 'None'],
            'null byte' => ["\0", 'None'],
            'unknown' => ['Z', 'Unknown'],
            'padded full' => [' F ', 'Full'],
        ];
    }
}
