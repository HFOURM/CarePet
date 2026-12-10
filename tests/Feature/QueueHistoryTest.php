<?php

namespace Tests\Feature;

use Tests\TestCase;

class QueueHistoryTest extends TestCase
{
    public function test_queue_history_requires_authentication(): void
    {
        $this->getJson('/api/v1/queues')->assertUnauthorized();
    }

    public function test_queue_cancellation_requires_authentication(): void
    {
        $this->patchJson('/api/v1/queues/1/cancel')->assertUnauthorized();
    }
}
