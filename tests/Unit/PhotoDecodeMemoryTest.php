<?php

use App\Support\PhotoCheck\BasicPhotoChecker;
use App\Support\PhotoCheck\ClaudePhotoChecker;

/** A PNG header that says the image is $width x $height, without the pixel data. */
function pngHeaderFile(int $width, int $height): string
{
    $ihdr = 'IHDR'.pack('NN', $width, $height)."\x08\x02\x00\x00\x00";
    $path = tempnam(sys_get_temp_dir(), 'png');
    file_put_contents($path, "\x89PNG\r\n\x1a\n".pack('N', 13).$ihdr.pack('N', crc32($ihdr)));

    return $path;
}

test('a photo too large to open safely is not opened', function () {
    $path = pngHeaderFile(20000, 20000); // 400 megapixels, about 2 GB once opened

    expect(BasicPhotoChecker::reserveMemoryFor($path))->toBeFalse()
        ->and(BasicPhotoChecker::dhash($path))->toBeNull();

    unlink($path);
});

test('the AI copy refuses a photo too large to open, so the check falls back to basic', function () {
    $path = pngHeaderFile(20000, 20000);

    expect(fn () => ClaudePhotoChecker::jpegCopy($path, 1568))
        ->toThrow(RuntimeException::class, 'too large');

    unlink($path);
});

test('a normal phone-sized photo still gets a hash', function () {
    $path = tempnam(sys_get_temp_dir(), 'jpg');
    $image = imagecreatetruecolor(400, 300);
    imagejpeg($image, $path);

    expect(BasicPhotoChecker::reserveMemoryFor($path))->toBeTrue()
        ->and(BasicPhotoChecker::dhash($path))->toHaveLength(16);

    unlink($path);
});
