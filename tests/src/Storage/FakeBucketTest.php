<?php

declare(strict_types=1);

namespace Spiral\Testing\Tests\Storage;

use League\Flysystem\Filesystem;
use League\Flysystem\Local\LocalFilesystemAdapter;
use Spiral\Testing\Storage\FakeBucket;
use Testo\Assert\State\Assertion\AssertionException;
use Testo\Codecov\Covers;
use Testo\Expect;
use Testo\Lifecycle\AfterTest;
use Testo\Lifecycle\BeforeTest;
use Testo\Test;

#[Test]
#[Covers(FakeBucket::class)]
final class FakeBucketTest
{
    private string $root;
    private FakeBucket $bucket;

    public function writtenFileExistsAndIsCreated(): void
    {
        $this->bucket->write('a.txt', 'content');

        $this->bucket->assertExists('a.txt');
        $this->bucket->assertCreated('a.txt');
        $this->bucket->assertNotExist('b.txt');
        $this->bucket->assertNotCreated('b.txt');
    }

    public function createdFileIsTracked(): void
    {
        $this->bucket->create('empty.txt');

        $this->bucket->assertExists('empty.txt');
        $this->bucket->assertCreated('empty.txt');
    }

    public function copyIsTrackedByPathAndDestination(): void
    {
        $this->bucket->write('a.txt', 'content');

        $this->bucket->copy('a.txt', 'b.txt');

        $this->bucket->assertCopied('a.txt', 'b.txt');
        $this->bucket->assertNotCopied('a.txt', 'c.txt');
        $this->bucket->assertExists('a.txt');
        $this->bucket->assertExists('b.txt');
    }

    public function moveIsTrackedByPathAndDestination(): void
    {
        $this->bucket->write('a.txt', 'content');

        $this->bucket->move('a.txt', 'b.txt');

        $this->bucket->assertMoved('a.txt', 'b.txt');
        $this->bucket->assertNotMoved('b.txt', 'a.txt');
        $this->bucket->assertNotExist('a.txt');
        $this->bucket->assertExists('b.txt');
    }

    public function deleteIsTracked(): void
    {
        $this->bucket->write('a.txt', 'content');
        $this->bucket->write('b.txt', 'content');

        $this->bucket->delete('a.txt');

        $this->bucket->assertDeleted('a.txt');
        $this->bucket->assertNotDeleted('b.txt');
        $this->bucket->assertNotExist('a.txt');
    }

    public function visibilityChangeIsTracked(): void
    {
        $this->bucket->write('a.txt', 'content');
        $this->bucket->write('b.txt', 'content');

        $this->bucket->setVisibility('a.txt', 'private');

        $this->bucket->assertVisibilityChanged('a.txt');
        $this->bucket->assertVisibilityNotChanged('b.txt');
    }

    public function assertCreatedFailsForAFileNeverWritten(): never
    {
        Expect::exception(AssertionException::class)
            ->withMessageContaining('The expected [a.txt] files was not created.');

        $this->bucket->assertCreated('a.txt');
    }

    public function assertNotDeletedFailsForADeletedFile(): never
    {
        $this->bucket->write('a.txt', 'content');
        $this->bucket->delete('a.txt');

        Expect::exception(AssertionException::class)
            ->withMessageContaining('The expected [a.txt] files was deleted.');

        $this->bucket->assertNotDeleted('a.txt');
    }

    #[BeforeTest]
    public function createBucket(): void
    {
        $this->root = \sys_get_temp_dir() . '/spiral-testing-bucket-' . \bin2hex(\random_bytes(6));
        \mkdir($this->root);
        $this->bucket = new FakeBucket(new Filesystem(new LocalFilesystemAdapter($this->root)), 'test');
    }

    #[AfterTest]
    public function removeRoot(): void
    {
        $files = new \RecursiveIteratorIterator(
            new \RecursiveDirectoryIterator($this->root, \FilesystemIterator::SKIP_DOTS),
            \RecursiveIteratorIterator::CHILD_FIRST,
        );
        foreach ($files as $file) {
            \assert($file instanceof \SplFileInfo);
            $file->isDir() ? \rmdir($file->getPathname()) : \unlink($file->getPathname());
        }

        \rmdir($this->root);
    }
}
