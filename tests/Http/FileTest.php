<?php

use PHPUnit\Framework\TestCase;

use SigmaPHP\Core\Http\File;
use SigmaPHP\Core\Exceptions\PathNotFoundException;
use SigmaPHP\Core\Exceptions\InvalidArgumentException;

/**
 * File Test
 */
class FileTest extends TestCase
{
    /**
     * @var File $file
     */
    private $file;

    /**
     * @var string $testFile
     */
    private $testFile;

    /**
     * FileTest SetUp
     *
     * @return void
     */
    public function setUp(): void
    {
        // input field
        $this->testFile = 'user_notes';

        $_FILES[$this->testFile] = [
            'name' => 'test.txt',
            'type' => 'text/plain',
            'tmp_name' => 'file12345',
            'size' => 11,
            'error' => UPLOAD_ERR_OK
        ];

        $this->file = new File('uploads');
    }

    /**
     * Test file is saved to storage.
     *
     * @return void
     */
    public function testFileIsSavedToStorage(): void
    {
        $this->file->save($_FILES[$this->testFile]);
        $this->assertTrue(file_exists('uploads/test.txt'));
    }

    /**
     * Test get file content.
     *
     * @return void
     */
    public function testGetFileContent(): void
    {
        $this->assertEquals(
            'My Book',
            $this->file->get('book.txt')
        );
    }

    /**
     * Test check if file exists in the storage.
     *
     * @return void
     */
    public function testCheckIfFileExistsInTheStorage(): void
    {
        $this->assertTrue($this->file->has('book.txt'));
    }

    /**
     * Test throws exception if invalid path was provided to the file service.
     *
     * @return void
     */
    public function testThrowsIfInvalidPathWasProvidedToFileService(): void
    {
        $this->expectException(InvalidArgumentException::class);

        $testFile = new File('xyz/');
    }

    /**
     * Test throws exception if invalid file was provided for save.
     *
     * @return void
     */
    public function testThrowsExceptionIfInvalidFileWasProvidedForSave(): void
    {
        $this->expectException(PathNotFoundException::class);
        $this->file->save([
            'name' => 'test.txt',
            'type' => 'text/plain',
            'size' => 11,
            'error' => UPLOAD_ERR_OK
        ]);
    }

    /**
     * Test throws exception if no file was provided for save.
     *
     * @return void
     */
    public function testThrowsExceptionIfNoFileWasProvidedForSave(): void
    {
        $this->expectException(InvalidArgumentException::class);
        $this->file->save(null);
    }

    /**
     * Test throws exception if file could not be saved.
     *
     * @return void
     */
    public function testThrowsExceptionIfFileCouldNotBeSaved(): void
    {
        $this->expectException(InvalidArgumentException::class);

        $this->file->save('not_found');
    }

    /**
     * Test throws exception if trying to get content of non exists file.
     *
     * @return void
     */
    public function testThrowsIfTryingToGetContentOfNonExistsFile(): void
    {
        $this->expectException(PathNotFoundException::class);

        $this->file->get('not_found');
    }
}
