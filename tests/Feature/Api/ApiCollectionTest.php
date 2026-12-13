<?php

namespace Tests\Feature\Api;

use Tests\TestCase;

class ApiCollectionTest extends TestCase
{
    public function test_collection_covers_the_documented_api_and_ships_no_credentials(): void
    {
        $collection = json_decode(file_get_contents(resource_path('backend-qa.postman_collection.json')), true, flags: JSON_THROW_ON_ERROR);
        $environment = json_decode(file_get_contents(resource_path('backend-qa.postman_environment.json')), true, flags: JSON_THROW_ON_ERROR);
        $spec = json_decode(file_get_contents(resource_path('openapi.json')), true, flags: JSON_THROW_ON_ERROR);
        $operations = [];

        foreach ($collection['item'] as $folder) {
            foreach ($folder['item'] as $item) {
                $request = $item['request'];
                $path = str_replace('{{base_url}}', '', $request['url']);
                $path = preg_replace('/\{\{[^}]+\}\}/', '{}', $path);
                $operations[] = $request['method'].' '.$path;
                $this->assertSame('test', $item['event'][0]['listen']);
                $this->assertNotEmpty($item['event'][0]['script']['exec']);
            }
        }

        foreach ($spec['paths'] as $path => $methods) {
            $path = preg_replace('/\{[^}]+\}/', '{}', $path);
            foreach (array_keys($methods) as $method) {
                $this->assertContains(strtoupper($method).' '.$path, $operations);
            }
        }
        foreach ($environment['values'] as $variable) {
            if ($variable['key'] !== 'base_url') {
                $this->assertSame('', $variable['value'], 'Exported environment contains data: '.$variable['key']);
            }
        }
    }
}
