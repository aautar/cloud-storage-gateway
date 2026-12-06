<?php

namespace CloudStorageGateway\Tests;

use CloudStorageGateway\Driver;
use CloudStorageGateway\Gateway;
use CloudStorageGateway\GetURLOptions;
use Mockery as m;
use Mockery\Adapter\Phpunit\MockeryPHPUnitIntegration;

class GatewayTest extends \PHPUnit\Framework\TestCase
{
    use MockeryPHPUnitIntegration;

    private $driverMock;

    public function setUp(): void
    {
        $this->driverMock = m::mock(Driver::class);
    }

    public function testGetObjectPresignedURLDelegatesToDriver()
    {
        $options = new GetURLOptions();

        $this->driverMock
           ->shouldReceive('getObjectPresignedURL')
           ->once()
           ->with("testBucket", "path/to/file", 500, $options)
           ->andReturn("https://presigned-url");

        $gateway = new Gateway($this->driverMock);
        $this->assertEquals("https://presigned-url", $gateway->getObjectPresignedURL("testBucket", "path/to/file", 500, $options));
    }

    public function testGetObjectPresignedURLPassesDefaultsToDriver()
    {
        $this->driverMock
           ->shouldReceive('getObjectPresignedURL')
           ->once()
           ->with("testBucket", "path/to/file", 300, null)
           ->andReturn("https://presigned-url");

        $gateway = new Gateway($this->driverMock);
        $this->assertEquals("https://presigned-url", $gateway->getObjectPresignedURL("testBucket", "path/to/file"));
    }

    public function testDeprecatedGetObjectAuthenticatedURLDelegatesToGetObjectPresignedURL()
    {
        $options = new GetURLOptions();

        $this->driverMock
           ->shouldReceive('getObjectPresignedURL')
           ->once()
           ->with("testBucket", "path/to/file", 500, $options)
           ->andReturn("https://presigned-url");

        $gateway = new Gateway($this->driverMock);
        $this->assertEquals("https://presigned-url", $gateway->getObjectAuthenticatedURL("testBucket", "path/to/file", 500, $options));
    }

    public function testDeprecatedGetObjectAuthenticatedURLPassesDefaultsToDriver()
    {
        $this->driverMock
           ->shouldReceive('getObjectPresignedURL')
           ->once()
           ->with("testBucket", "path/to/file", 300, null)
           ->andReturn("https://presigned-url");

        $gateway = new Gateway($this->driverMock);
        $this->assertEquals("https://presigned-url", $gateway->getObjectAuthenticatedURL("testBucket", "path/to/file"));
    }
}
