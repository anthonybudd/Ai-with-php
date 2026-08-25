<?php
require './helpers.php';

$args = $_SERVER['argv'] ?? [];
if (!$args[1]) die('You must provide a network file as an argument' . PHP_EOL);
$networkFile = $args[1];
if (!$args[2]) die('You must provide a path to a image file as an argument' . PHP_EOL);
$imageFile = $args[2];

if (!file_exists($networkFile)) die("Network file not found: {$networkFile}" . PHP_EOL);
$ann = fann_create_from_file($networkFile);
if (!$ann) die("Failed to load network: {$networkFile}" . PHP_EOL);

$input = imageToArray($imageFile);
$output = fann_run($ann, $input);

if ($output === false || count($output) === 0) {
    fann_destroy($ann);
    die("Failed to run neural network." . PHP_EOL);
}

$index = array_search(max($output), $output);
$predicted = $chars[$index];

echo PHP_EOL;
echo "Prediction:    {$predicted}" . PHP_EOL;

unset($input);
unset($output);
fann_destroy($ann);
