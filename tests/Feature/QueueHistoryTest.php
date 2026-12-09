<?php

namespace Tests\Feature;

use Tests\TestCase;

class QueueHistoryTest extends TestCase
{
    public function test_queue_history_requires_authentication(): void
    {
        $this->getJson('/api/v1/queues')->assertUnauthorized();
    }
}
