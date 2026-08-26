<?php
require './helpers.php';

// Training Config
$trainingDataDir = '/var/www/html/by_class/';
$numSamples = 1000;
$maxEpochs = 10000;
$learningRate = 0.01;
$desiredError = 0.001;
$generateNewTrainingDataOnNthEpoch = 200;
$checkpointOnNthEpoch = 100;

// Network Layers
$network = [
    4096, // Input Layer = 64x64
    256,
    128,
    62,   // Output Layer = strlen($chars)
];


$start = microtime(true);
$inputLayer = $network[0]; 
$outputLayer = $network[count($network)-1]; 
$numLayers = count($network)-2;
$timestamp = date('Y-m-d-H-i');
$outputNetworkFile = "{$timestamp}--i{$inputLayer}-h{$numLayers}-o{$outputLayer}.network";

echo 'Starting Training...' . PHP_EOL;
echo "    numSamples = $numSamples;" . PHP_EOL;
echo "    maxEpochs = $maxEpochs;" . PHP_EOL;
echo "    desiredError = $desiredError;" . PHP_EOL;
echo "    layers = [" . join(', ', $network) ."];". PHP_EOL;
echo "    outputFile = {$outputNetworkFile};". PHP_EOL;
echo PHP_EOL;


$ann = fann_create_standard(count($network), ...$network);
fann_set_activation_function_hidden($ann, FANN_SIGMOID_SYMMETRIC);
fann_set_activation_function_output($ann, FANN_SIGMOID);
fann_set_training_algorithm($ann, FANN_TRAIN_RPROP);
fann_set_learning_rate($ann, $learningRate);

function generateTrainingSample(): array
{
    global $chars;
    global $outputLayer;
    global $trainingDataDir;

    while (true) {

        $characterDirectory = getRandomDirectory($trainingDataDir);

        if ($characterDirectory === null) throw new Exception('No character directories found');

        $hexCharacter = basename($characterDirectory);
        
        $character = hex2bin($hexCharacter);

        if ($character === false) continue;
        
        echo $character;

        $characterPosition = strpos($chars, $character);

        if ($characterPosition === false) continue;

        $trainingDirectory = $characterDirectory . "/train_{$hexCharacter}";

        $image = getRandomFileInDir($trainingDirectory);

        if ($image === null) continue;

        $input = imageToArray($image);

        $output = array_replace(
            array_fill(0, $outputLayer, 0),
            [$characterPosition => 1]
        );
        
        return [$input, $output];
    }
}

$epoch = 0;
$mse = 1;
$traingData = false;
while (($epoch <= $maxEpochs) && ($mse > $desiredError)) {
    $epoch++;
    echo "Epoch: {$epoch}" . PHP_EOL;

    if (!$traingData || ($epoch % $generateNewTrainingDataOnNthEpoch === 0)) {
        echo "Generating training data" . PHP_EOL;
        $traingData = fann_create_train_from_callback(
            $numSamples,
            $inputLayer,
            $outputLayer,
            function (int $_, int $__, int $___) {
                [$input, $output] = generateTrainingSample();
                return [
                    'input' => $input,
                    'output' => $output,
                ];
            }
        );
        echo PHP_EOL;
    }

    $mse = fann_train_epoch($ann, $traingData);
    echo "MSE: {$mse}" . PHP_EOL . PHP_EOL;
    
    if ($epoch % $checkpointOnNthEpoch === 0) {
      fann_save($ann, $outputNetworkFile);
      echo "Checkpoint saved: {$outputNetworkFile}" . PHP_EOL . PHP_EOL;
    }
}

if (!fann_save($ann, $outputNetworkFile)) throw new Exception("Failed to save network to {$outputNetworkFile}");
fann_destroy($ann);
$end = (microtime(true) - $start);
$executionTime = ceil($end/60);
echo "Training Complete" . PHP_EOL;
echo "  Samples:        {$numSamples}" . PHP_EOL;
echo "  Max epochs:     {$maxEpochs}" . PHP_EOL;
echo "  Training time:  {$executionTime} min" . PHP_EOL;
echo "  Network file:   {$outputNetworkFile}" . PHP_EOL;
