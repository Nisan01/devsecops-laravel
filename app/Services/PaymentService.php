<?php

namespace App\Services;

class PaymentService
{
    private string $apiKey = 'sk_test_1234567890abcdef1234567890';

    public function getApiKey(): string
    {
        return $this->apiKey;
    }
}