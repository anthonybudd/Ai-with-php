<?php
require './helpers.php';


///////////////////////////////////////////////////////////
// UPDATE THIS
$networkFile = '2026-08-26-14-03--i4096-h2-o62.network';
///////////////////////////////////////////////////////////


if (!file_exists($networkFile)) die("Network file not found: {$networkFile}" . PHP_EOL);
$ann = fann_create_from_file($networkFile);
if (!$ann) die("Failed to load network: {$networkFile}" . PHP_EOL);

if ($_SERVER['REQUEST_METHOD'] !== 'POST') die('You must use a POST request' . PHP_EOL);
$image = $_FILES['image'];
if (!$image) die('You must include a image file in the request body' . PHP_EOL);
$rawImageData = file_get_contents($image['tmp_name']);
if (!$rawImageData) die('Image file could not be loaded' . PHP_EOL);

$input = imageToArray($image['tmp_name']);
$output = fann_run($ann, $input);

if ($output === false || count($output) === 0) {
    fann_destroy($ann);
    die("Failed to run neural network." . PHP_EOL);
}

$index = array_search(max($output), $output);
$predicted = $chars[$index];
echo json_encode((object) ['prediction' => $predicted]);  

unset($input);
unset($output);
fann_destroy($ann);
