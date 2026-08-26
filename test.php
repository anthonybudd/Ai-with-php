<?php
require './helpers.php';

$args = $_SERVER['argv'] ?? [];
if (!$args[1]) die('You must provide a network file as an argument' . PHP_EOL);
$networkFile = $args[1];
$tests = $args[2] ?? 100;
$trainingDataDir = '/var/www/html/by_class/';

if (!file_exists($networkFile)) die("Network file not found: {$networkFile}" . PHP_EOL);
$ann = fann_create_from_file($networkFile);
if (!$ann) die("Failed to load network: {$networkFile}" . PHP_EOL);

echo 'Bulk Testing...' . PHP_EOL;
echo "    tests = $tests;" . PHP_EOL;
echo "    networkFile = $networkFile;" . PHP_EOL;
echo PHP_EOL;

$results = [];
for ($i = 0; $i < $tests; $i++) { 
    $test = getRandomTestImage($trainingDataDir);

    $imageFile = $test['file'];
    $expected = $test['character'];

    $input = imageToArray($imageFile);
    $output = fann_run($ann, $input);

    if ($output === false || count($output) === 0) {
        fann_destroy($ann);
        die("Failed to run neural network." . PHP_EOL);
    }

    $index = array_search(max($output), $output);

    $predicted = $chars[$index];
    $correct = ($predicted === $expected);
    echo "$i:  {$predicted}:{$expected} " . (($correct)? "✓" :  "✗") . PHP_EOL;
    $results[] = ($correct)? 1 : 0;
}

$accuracy = (array_sum($results) / count($results)) * 100;
echo PHP_EOL . "Accuracy:  {$accuracy}%" . PHP_EOL;
fann_destroy($ann);
