<?php

namespace Tests;

use Illuminate\Foundation\Testing\TestCase as BaseTestCase;
use LaravelJsonApi\Testing\MakesJsonApiRequests;
use LaravelJsonApi\Testing\TestResponse;

abstract class TestCase extends BaseTestCase
{
    use MakesJsonApiRequests;

    /**
     * @param  array<int, array{detail: string, pointer: string}>  $errors
     */
    protected function assertValidationErrors(TestResponse $response, array $errors): void
    {
        $errors = array_map(
            fn (array $error): array => [
                'detail' => $error['detail'],
                'source' => [
                    'pointer' => $error['pointer'],
                ],
                'status' => '422',
                'title' => 'Unprocessable Entity',
            ],
            $errors,
        );

        $response->assertErrors(422, $errors);
    }
}
