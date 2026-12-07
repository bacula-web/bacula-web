<?php

declare(strict_types=1);

namespace App\Tests;

use PHPUnit\Framework\TestCase;
use Twig\Environment;
use Twig\Loader\ArrayLoader;
use Twig\Loader\ChainLoader;
use Twig\Loader\FilesystemLoader;
use Twig\TwigFilter;
use Twig\TwigFunction;

final class JobNameLinksTest extends TestCase
{
    private function renderJobs(string $basePath): string
    {
        // Render the actual jobs template, isolating the shared layout and
        // unrelated partials so no database, session or HTTP server is needed.
        $loader = new ChainLoader([
            new ArrayLoader([
                'layouts/default.html.twig' => '{% block title %}{% endblock %}{% block body %}{% endblock %}',
                'partials/_page_header.html.twig' => '',
                'partials/pagination.html.twig' => '',
            ]),
            new FilesystemLoader(__DIR__ . '/../application/views/templates'),
        ]);
        $twig = new Environment($loader, ['autoescape' => 'html']);
        $twig->addFilter(new TwigFilter('trans', static function (string $value): string {
            return $value;
        }));
        $twig->addFunction(new TwigFunction('base_path', static function () use ($basePath): string {
            return $basePath;
        }));
        $twig->addFunction(new TwigFunction('url_for', static function (string $route) use ($basePath): string {
            return $basePath . '/' . $route;
        }));
        $twig->addFunction(new TwigFunction('transform_bytes', static function (int $bytes): string {
            return (string) $bytes;
        }));

        $jobs = [];
        foreach (['B', 'C', 'c', 'M', 'R', 'D', 'V', 'A', 'g', 'X'] as $index => $type) {
            $jobs[] = [
                'id' => 100 + $index,
                'type' => $type,
                'name' => $type === 'R' ? '<script>alert("x")</script>&' : 'Job-' . $type,
                'status' => ['statuslong' => 'Completed'],
                'statusIcon' => 'fa-solid fa-check',
                'scheduledTime' => '2026-01-01 12:00:00',
                'starttime' => null,
                'endtime' => null,
                'elapsedTime' => '',
                'level' => 'None',
                'jobbytes' => 0,
                'jobfiles' => 0,
                'bitrate' => 0,
                'compression' => 0,
                'pool' => null,
            ];
        }

        return $twig->render('pages/jobs.html.twig', [
            'last_jobs' => $jobs,
            'app_datetime_format' => 'Y-m-d H:i:s',
            'csrf' => '<input type="hidden" name="csrf_name" value="test-token"/>',
        ]);
    }

    /**
     * @dataProvider basePathProvider
     */
    public function testJobNameNavigation(string $basePath): void
    {
        $html = $this->renderJobs($basePath);
        $document = new \DOMDocument();
        self::assertTrue($document->loadHTML($html, LIBXML_NOERROR | LIBXML_NOWARNING | LIBXML_NONET));
        $xpath = new \DOMXPath($document);

        $rows = $xpath->query('//table/tbody/tr | //table/tr[td]');
        self::assertCount(10, $rows);

        $backup = $rows->item(0);
        self::assertSame($basePath . '/backupjob', $xpath->evaluate('string(td[3]/form/@action)', $backup));
        self::assertSame('post', $xpath->evaluate('string(td[3]/form/@method)', $backup));
        self::assertSame('Job-B', $xpath->evaluate('string(td[3]/form/input[@name="backupjob_name"]/@value)', $backup));
        self::assertSame('7', $xpath->evaluate('string(td[3]/form/input[@name="backupjob_period"]/@value)', $backup));
        self::assertSame('test-token', $xpath->evaluate('string(td[3]/form/input[@name="csrf_name"]/@value)', $backup));
        self::assertSame('Job-B', trim($xpath->evaluate('string(td[3]/form/button)', $backup)));
        self::assertCount(0, $xpath->query('td[3]/a', $backup));

        foreach (['C', 'c', 'M', 'R', 'D', 'V', 'A', 'g', 'X'] as $index => $type) {
            $row = $rows->item($index + 1);
            $expectedUrl = $basePath . '/joblog/' . (101 + $index);
            $expectedName = $type === 'R' ? '<script>alert("x")</script>&' : 'Job-' . $type;

            self::assertCount(1, $xpath->query('td[3]/a', $row));
            self::assertSame($expectedUrl, $xpath->evaluate('string(td[3]/a/@href)', $row));
            self::assertSame($expectedName, $xpath->evaluate('string(td[3]/a)', $row));
            self::assertSame('Show job logs', $xpath->evaluate('string(td[3]/a/@title)', $row));
            self::assertCount(0, $xpath->query('td[3]/a/* | td[3]/form', $row));
            self::assertSame($expectedUrl, $xpath->evaluate('string(td[15]/a/@href)', $row));
        }

        self::assertSame($basePath . '/joblog/100', $xpath->evaluate('string(td[15]/a/@href)', $backup));
    }

    public function basePathProvider(): array
    {
        return [
            'root installation' => [''],
            'subdirectory installation' => ['/bacula-web'],
        ];
    }
}
