<?php

namespace Tests\Feature\Api;

use Illuminate\Support\Facades\Route;
use Tests\TestCase;

class ApiDocumentationTest extends TestCase
{
    public function test_swagger_ui_is_publicly_accessible(): void
    {
        $this->get('/api/documentation')
            ->assertOk()
            ->assertSee('SwaggerUIBundle', escape: false)
            ->assertSee('openapi.json', escape: false);
    }

    public function test_openapi_document_covers_all_api_routes_and_their_authentication(): void
    {
        $response = $this->get('/api/openapi.json')
            ->assertOk()
            ->assertHeader('Content-Type', 'application/json');

        $document = json_decode($response->baseResponse->getFile()->getContent(), true, flags: JSON_THROW_ON_ERROR);

        $this->assertSame('3.0.3', $document['openapi']);
        $this->assertSame('/api/v1', $document['servers'][0]['url']);
        $documentedOperations = [];
        $registeredOperations = [];
        $operationIds = [];

        foreach ($document['paths'] as $path => $operations) {
            foreach ($operations as $method => $operation) {
                $documentedOperations[] = strtoupper($method).' /api/v1'.$path;
                $operationIds[] = $operation['operationId'];
            }
        }

        foreach (Route::getRoutes() as $route) {
            if (! str_starts_with($route->uri(), 'api/v1/')) {
                continue;
            }

            $path = substr($route->uri(), strlen('api/v1'));

            foreach (array_diff($route->methods(), ['HEAD']) as $method) {
                $registeredOperations[] = $method.' /'.$route->uri();
                $operation = $document['paths'][$path][strtolower($method)] ?? null;

                $this->assertNotNull($operation, 'Missing documentation: '.$method.' '.$path);
                $this->assertSame(
                    in_array('auth:sanctum', $route->gatherMiddleware(), true) ? [['bearerAuth' => []]] : [],
                    $operation['security'],
                    'Incorrect authentication: '.$method.' '.$path,
                );
            }
        }

        $this->assertNotEmpty($registeredOperations);
        $this->assertEqualsCanonicalizing($registeredOperations, $documentedOperations);
        $this->assertSameSize(array_unique($operationIds), $operationIds);
        $this->assertReferencesResolve($document, $document);
    }

    /**
     * @param  array<string, mixed>  $node
     * @param  array<string, mixed>  $document
     */
    private function assertReferencesResolve(array $node, array $document): void
    {
        foreach ($node as $key => $value) {
            if ($key === '$ref') {
                $this->assertStringStartsWith('#/', $value);
                $target = $document;

                foreach (explode('/', substr($value, 2)) as $segment) {
                    $segment = str_replace(['~1', '~0'], ['/', '~'], $segment);
                    $this->assertArrayHasKey($segment, $target, 'Unresolved reference: '.$value);
                    $target = $target[$segment];
                }
            } elseif (is_array($value)) {
                $this->assertReferencesResolve($value, $document);
            }
        }
    }
}
