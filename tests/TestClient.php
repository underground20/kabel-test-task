<?php

namespace App\Tests;

use Symfony\Bundle\FrameworkBundle\KernelBrowser;

final class TestClient extends KernelBrowser
{
    public function get(string $url): void
    {
        $this->request('GET', $url);
    }

    /** @param array<string, mixed> $body */
    public function post(string $url, array $body): void
    {
        $this->request(
            'POST',
            $url,
            [],
            [],
            ['CONTENT_TYPE' => 'application/json'],
            json_encode($body, JSON_THROW_ON_ERROR),
        );
    }
}
