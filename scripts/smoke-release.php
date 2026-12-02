<?php

use Illuminate\Contracts\Http\Kernel;
use Illuminate\Http\Request;

require getcwd().'/vendor/autoload.php';
$app = require getcwd().'/bootstrap/app.php';
$kernel = $app->make(Kernel::class);

foreach (['/', '/about', '/admissions', '/admissions/apply', '/news', '/contact', '/admin/login', '/robots.txt', '/sitemap.xml'] as $path) {
    $request = Request::create('https://staging.example.test'.$path);
    $response = $kernel->handle($request);
    $kernel->terminate($request, $response);

    if ($response->getStatusCode() !== 200 || $response->headers->get('X-Robots-Tag') !== 'noindex, nofollow') {
        fwrite(STDERR, "Staging smoke check failed for $path ({$response->getStatusCode()}).\n");
        exit(1);
    }

    if ($path === '/admissions' && ! str_contains($response->getContent(), 'School requirements and rules')) {
        fwrite(STDERR, "The admissions guide is missing from the packaged page.\n");
        exit(1);
    }

    if ($path === '/robots.txt' && ! str_contains($response->getContent(), 'Disallow: /')) {
        fwrite(STDERR, "Staging robots directives are invalid.\n");
        exit(1);
    }
}

echo "Packaged routes and staging indexing checks passed.\n";
