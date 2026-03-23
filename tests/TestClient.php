<?php

namespace Modular\Tests;

use Symfony\Bundle\FrameworkBundle\KernelBrowser;
use Symfony\Component\HttpFoundation\Response;

final class TestClient extends KernelBrowser
{
    public function get(string $url): Response
    {
        $this->request('GET', $url);

        return $this->getResponse();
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
