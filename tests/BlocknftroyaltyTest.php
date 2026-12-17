<?php
/**
 * Tests for BlockNFTRoyalty
 */

use PHPUnit\Framework\TestCase;
use Blocknftroyalty\Blocknftroyalty;

class BlocknftroyaltyTest extends TestCase {
    private Blocknftroyalty $instance;

    protected function setUp(): void {
        $this->instance = new Blocknftroyalty(['verbose' => false]);
    }

    public function testCanCreateInstance(): void {
        $this->assertInstanceOf(Blocknftroyalty::class, $this->instance);
    }

    public function testExecuteReturnsSuccess(): void {
        $result = $this->instance->execute();
        $this->assertTrue($result['success']);
        $this->assertArrayHasKey('message', $result);
    }
}
