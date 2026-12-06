<?php

namespace CloudStorageGateway;

class GetURLOptions
{
    protected ?string $contentDisposition = null;

    public function setContentDisposition(string $contentDisposition): void
    {
        $this->contentDisposition = $contentDisposition;
    }

    public function getContentDisposition(): ?string
    {
        return $this->contentDisposition;
    }
}
