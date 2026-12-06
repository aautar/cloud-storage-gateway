<?php

namespace CloudStorageGateway;

class GetURLOptions
{
    /**
     * Content-Disposition to request in the URL's response
     *
     * Default is to respect whatever content-disposition may already exist on the object (null)
     *
     * Browsers usually display files as inline when content-disposition isn't set, but we don't
     * want to assume that behavior or force an override of any content-disposition that may
     * already be set on the object
     *
     * @var string|null
     *
     */
    protected ?string $contentDisposition = null;

    /**
     * Content-Type to request in the URL's response
     *
     * Default is to respect whatever content-type may already exist on the object (null)
     *
     * The content-type stored on the object is usually what's wanted, so we don't want to
     * force an override of it unless explicitly requested
     *
     * @var string|null
     *
     */
    protected ?string $contentType = null;

    public function setContentDisposition(string $contentDisposition): void
    {
        $this->contentDisposition = $contentDisposition;
    }

    public function getContentDisposition(): ?string
    {
        return $this->contentDisposition;
    }

    public function setContentType(string $contentType): void
    {
        $this->contentType = $contentType;
    }

    public function getContentType(): ?string
    {
        return $this->contentType;
    }
}
