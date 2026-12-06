<?php

namespace CloudStorageGateway\Tests;

use CloudStorageGateway\GetURLOptions;

class GetURLOptionsTest extends \PHPUnit\Framework\TestCase
{
    public function testContentDispositionDefaultsToNull()
    {
        $options = new GetURLOptions();
        $this->assertNull($options->getContentDisposition());
    }

    public function testGetContentDispositionReturnsSetContentDisposition()
    {
        $options = new GetURLOptions();
        $options->setContentDisposition('attachment; filename="file.pdf"');
        $this->assertEquals('attachment; filename="file.pdf"', $options->getContentDisposition());
    }

    public function testSetContentDispositionThrowsOnEmptyString()
    {
        $options = new GetURLOptions();
        $this->expectException(\InvalidArgumentException::class);
        $options->setContentDisposition('');
    }

    public function testSetContentDispositionThrowsOnWhitespaceOnlyString()
    {
        $options = new GetURLOptions();
        $this->expectException(\InvalidArgumentException::class);
        $options->setContentDisposition("  \t\n ");
    }

    public function testSetContentDispositionWithInvalidValueKeepsPreviousValue()
    {
        $options = new GetURLOptions();
        $options->setContentDisposition('inline');

        try {
            $options->setContentDisposition('');
            $this->fail('Expected InvalidArgumentException');
        } catch (\InvalidArgumentException $e) {
            $this->assertEquals('inline', $options->getContentDisposition());
        }
    }

    public function testContentTypeDefaultsToNull()
    {
        $options = new GetURLOptions();
        $this->assertNull($options->getContentType());
    }

    public function testGetContentTypeReturnsSetContentType()
    {
        $options = new GetURLOptions();
        $options->setContentType('application/pdf');
        $this->assertEquals('application/pdf', $options->getContentType());
    }

    public function testSetContentTypeThrowsOnEmptyString()
    {
        $options = new GetURLOptions();
        $this->expectException(\InvalidArgumentException::class);
        $options->setContentType('');
    }

    public function testSetContentTypeThrowsOnWhitespaceOnlyString()
    {
        $options = new GetURLOptions();
        $this->expectException(\InvalidArgumentException::class);
        $options->setContentType("  \t\n ");
    }

    public function testSetContentTypeWithInvalidValueKeepsPreviousValue()
    {
        $options = new GetURLOptions();
        $options->setContentType('application/pdf');

        try {
            $options->setContentType('');
            $this->fail('Expected InvalidArgumentException');
        } catch (\InvalidArgumentException $e) {
            $this->assertEquals('application/pdf', $options->getContentType());
        }
    }
}
