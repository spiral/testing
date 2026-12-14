<?php

declare(strict_types=1);

namespace Spiral\Testing\Http;

use Nyholm\Psr7\UploadedFile;
use Symfony\Component\Mime\MimeTypes;

/**
 * Nyholm marks UploadedFile `@final`; dropping the inheritance would break code that expects one.
 *
 * @psalm-suppress InvalidExtendClass, MethodSignatureMismatch, ConstructorSignatureMismatch, MoreSpecificImplementedParamType, ParamNameMismatch, ImplementedParamTypeMismatch
 */
class File extends UploadedFile
{
    /**
     * The fake file size
     */
    public ?int $fakeSize = null;

    /**
     * The fake file size
     */
    public ?string $fakeMimeType = null;

    /**
     * @param resource $tempFile
     */
    public function __construct(
        private string $filename,
        private $tempFile,
    ) {
        $extension = pathinfo($filename, PATHINFO_EXTENSION);
        $mimeType = (new MimeTypes())->getMimeTypes($extension)[0] ?? 'application/octet-stream';
        $stat = fstat($tempFile);

        parent::__construct(
            $this->tempFilePath(),
            $stat === false ? 0 : $stat['size'],
            UPLOAD_ERR_OK,
            $filename,
            $mimeType,
        );
    }

    /**
     * Set the fake size of the file in kilobytes.
     */
    public function setSize(int $kilobytes): void
    {
        $this->fakeSize = $kilobytes * 1024;
    }

    /**
     * Set the fake MIME type for the file.
     */
    public function setMimeType(string $mimeType): void
    {
        $this->fakeMimeType = $mimeType;
    }

    /**
     * @psalm-mutation-free
     */
    #[\Override]
    public function getClientMediaType(): ?string
    {
        if ($this->fakeMimeType !== null) {
            return $this->fakeMimeType;
        }

        return parent::getClientMediaType();
    }

    /**
     * @psalm-mutation-free
     */
    #[\Override]
    public function getSize(): int
    {
        if ($this->fakeSize !== null) {
            return $this->fakeSize;
        }

        return parent::getSize();
    }

    /**
     * Get the path to the temporary file.
     */
    protected function tempFilePath(): string
    {
        return stream_get_meta_data($this->tempFile)['uri']
            ?? throw new \RuntimeException('The temporary file has no path.');
    }
}
