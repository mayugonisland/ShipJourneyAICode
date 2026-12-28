<?php
/**
 * Tests for ShipJourneyAICode
 */

use PHPUnit\Framework\TestCase;
use Shipjourneyaicode\Shipjourneyaicode;

class ShipjourneyaicodeTest extends TestCase {
    private Shipjourneyaicode $instance;

    protected function setUp(): void {
        $this->instance = new Shipjourneyaicode(['verbose' => false]);
    }

    public function testCanCreateInstance(): void {
        $this->assertInstanceOf(Shipjourneyaicode::class, $this->instance);
    }

    public function testExecuteReturnsSuccess(): void {
        $result = $this->instance->execute();
        $this->assertTrue($result['success']);
        $this->assertArrayHasKey('message', $result);
    }
}
