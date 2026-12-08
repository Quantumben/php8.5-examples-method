<?php

namespace App\Services;

use Uri\WhatWg\Url;
use Illuminate\Validation\ValidationException;

class WebsiteService
{
    public function normalize(string $website): string
    {
        $website = trim($website);

        $url = Url::parse($website);

        if (
            $url === null ||
            !in_array($url->getScheme(), ['http', 'https'], true) ||
            !$url->getAsciiHost() ||
            $url->getUsername() !== null ||
            $url->getPassword() !== null
        ) {
            throw ValidationException::withMessages([
                'website' => 'Enter a valid HTTP or HTTPS website URL.'
            ]);
        }

        return $url->toAsciiString();
    }

    public function extractDomain(string $website): string
    {
        $normalized = $this->normalize($website);

        return Url::parse($normalized)->getAsciiHost();
    }
}