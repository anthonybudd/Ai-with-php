<?php

$chars = '0123456789ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz';

// Select a random file in a directory
function getRandomFileInDir(
    string $directory
): ?string {

    $count = 0;
    $selected = null;

    foreach (new DirectoryIterator($directory) as $file) {
        if ($file->isDot() || !$file->isFile()) continue;
        $count++;
        if (random_int(1, $count) === 1) $selected = $file->getPathname();
    }

    return $selected;
}


// Select a random directory
function getRandomDirectory(
    string $directory
): ?string
{
    $count = 0;
    $selected = null;

    foreach (new DirectoryIterator($directory) as $item) {
        if (!$item->isDir() || $item->isDot()) continue;
        $count++;
        if (random_int(1, $count) === 1) $selected = $item->getPathname();
    }

    return $selected;
}


// Convert image to 4096-element (64*64) 1D array
function imageToArray(
    string $filename,
    int $width = 64,
    int $height = 64
): array {

    $image = new Imagick($filename);

    try {
        $image->setImageColorspace(Imagick::COLORSPACE_GRAY);
        $image->resizeImage($width, $height, Imagick::FILTER_LANCZOS, 1);

        $input = [];

        foreach ($image->getPixelIterator() as $row) {
            foreach ($row as $pixel) {
                $color = $pixel->getColor();
                $input[] = ($color['r'] > 127) ? 0.0 : 1.0;
            }
        }

        return $input;

    } finally {
        $image->clear();
        $image->destroy();
    }
}

// Get a random image from traing data
function getRandomTestImage($trainingDataDir): array
{
    global $chars;

    while (true) {

        $characterDirectory = getRandomDirectory($trainingDataDir);

        if ($characterDirectory === null) throw new Exception('No character directories found');

        $hexCharacter = basename($characterDirectory);

        $character = hex2bin($hexCharacter);

        if ($character === false) continue;

        if (strpos($chars, $character) === false) continue;

        $testDirectory =  "{$characterDirectory}/train_{$hexCharacter}";

        $image = getRandomFileInDir($testDirectory);

        if ($image === null) continue;

        return [
            'file' => $image,
            'character' => $character,
        ];
    }
}