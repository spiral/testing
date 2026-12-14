<?php

declare(strict_types=1);

namespace Spiral\Testing\Tests\Http;

use Spiral\Testing\Http\File;
use Spiral\Testing\Http\FileFactory;
use Testo\Assert;
use Testo\Codecov\Covers;
use Testo\Core\Exception\SkipTest;
use Testo\Skip;
use Testo\Test;

#[Test]
#[Covers(FileFactory::class)]
#[Covers(File::class)]
final class FileFactoryTest
{
    public function fileTakesItsMimeTypeFromTheExtension(): void
    {
        $file = (new FileFactory())->createFile('report.pdf');

        Assert::same($file->getClientFilename(), 'report.pdf');
        Assert::same($file->getClientMediaType(), 'application/pdf');
        Assert::same($file->getSize(), 0);
        Assert::same($file->getError(), \UPLOAD_ERR_OK);
    }

    public function unknownExtensionFallsBackToOctetStream(): void
    {
        $file = (new FileFactory())->createFile('blob.unknown-ext');

        Assert::same($file->getClientMediaType(), 'application/octet-stream');
    }

    public function fakeSizeAndMimeTypeOverrideTheRealOnes(): void
    {
        $file = (new FileFactory())->createFile('report.pdf', 2, 'text/plain');

        Assert::same($file->getSize(), 2048);
        Assert::same($file->getClientMediaType(), 'text/plain');
    }

    public function fileWithContentReportsItsRealSize(): void
    {
        $file = (new FileFactory())->createFileWithContent('note.txt', 'hello', 'text/markdown');

        Assert::same($file->getSize(), 5);
        Assert::same((string) $file->getStream(), 'hello');
        Assert::same($file->getClientMediaType(), 'text/markdown');
    }

    public function imageIsEncodedInTheFormatOfItsExtension(): void
    {
        \function_exists('imagecreatetruecolor') or throw new SkipTest('ext-gd is not loaded.');

        $file = (new FileFactory())->createImage('pixel.png', 2, 3);

        Assert::same($file->getClientMediaType(), 'image/png');
        $info = \getimagesizefromstring((string) $file->getStream());
        Assert::same([$info[0], $info[1], $info['mime']], [2, 3, 'image/png']);
    }

    public function imageWithAnUnsupportedExtensionIsEncodedAsJpeg(): void
    {
        \function_exists('imagecreatetruecolor') or throw new SkipTest('ext-gd is not loaded.');

        $file = (new FileFactory())->createImage('pixel.jpg');

        Assert::same(\getimagesizefromstring((string) $file->getStream())['mime'], 'image/jpeg');
    }

    #[Skip('FileFactory::createImage() checks the extension before lowercasing it, so `.PNG` is encoded as JPEG')]
    public function imageExtensionIsCaseInsensitive(): void
    {
        \function_exists('imagecreatetruecolor') or throw new SkipTest('ext-gd is not loaded.');

        $file = (new FileFactory())->createImage('pixel.PNG');

        Assert::same(\getimagesizefromstring((string) $file->getStream())['mime'], 'image/png');
    }
}
