# AI with PHP

<p align="center">
  <img src="https://raw.githubusercontent.com/anthonybudd/anthonybudd/master/img/ai-with-php.png" alt="Screenshot">
  </br>
</p>

Some experiments using PHP with the [PHP-FANN](https://github.com/bukka/php-fann) extension.


<p align="center">
    <a href="https://youtu.be/sh04d1Z8Qgg">
        <img width="300" src="https://raw.githubusercontent.com/anthonybudd/anthonybudd/master/img/ai-with-php-yt-video.png" alt="YouTube Video">
    </a>
    </br>
    <a href="https://youtu.be/sh04d1Z8Qgg">
    Watch On YouTube: youtu.be/sh04d1Z8Qgg
    </a>
</p>



```sh
git clone git@github.com:anthonybudd/Ai-with-php.git
cd Ai-with-php

wget https://s3.amazonaws.com/nist-srd/SD19/by_class.zip
unzip by_class.zip

docker build -t php-fann .

# Train a network
docker run -v "$(pwd):/var/www/html" --rm php-fann php train.php 

# Test the accuracy of the network.
docker run -v "$(pwd):/var/www/html" --rm php-fann php test.php output.network

# Interactive web UI
docker run -v "$(pwd):/var/www/html" -p 80:80 --rm php-fann
open http://localhost
```



# Links

- FANN Website - [https://leenissen.dk/](https://leenissen.dk/)
- FANN GitHub Repo - [https://github.com/libfann/fann](https://github.com/libfann/fann) 
- NIST Handprinted Characters Database - [https://www.nist.gov/srd/nist-special-database-19](https://www.nist.gov/srd/nist-special-database-19)
- Steffen Nissen 2003 - Implementation of a Fast Artificial Neural Network Library (Fann) - [https://fann.sourceforge.net/report/](https://fann.sourceforge.net/report/)



# Training Notes



### Test 1

Control test.

```php
$numSamples = 1000;
$maxEpochs = 5000;
$learningRate = 0.01;
$layers = [
    4096,
    256,
    128,
    62,
];
```

Results

- Accuracy: `12%`
- File: `2026-08-22--00-46-i4096-h4-o62.network`
- Training: `55 min`



### Test 2

Testing how doubling `$numsamples` effects accuracy and training time.

```php
$numSamples = 2000;
$maxEpochs = 5000;
$learningRate = 0.01;
$layers = [
    4096,
    256,
    128,
    62,
];
```

Results

- Accuracy: `30% to 40%`
- File: `2026-08-22-20-21--i4096-h4-o62.network`
- Training: `4hrs`



### Test 3

Testing how using ~100 samples per char effects accuracy.

```php
$numSamples = 6200;
$maxEpochs = 5000;
$learningRate = 0.01;
$layers = [
    4096, // 64x64
    256,
    128,
    62,   // AKA strlen($chars)
];
```

Results 

- Accuracy: `32%`
- File: `2026-08-23-19-42--i4096-h2-o62.network`
- Training: `114min`



### Test 4

Testing how network hidden layer size affects accuracy. 

```php
$numSamples = 1000;
$maxEpochs = 5000;
$learningRate = 0.01;
$layers = [
    4096, // 64x64
    512,
    256,
    62,   // AKA strlen($chars)
];
```

Results 

- Accuracy: `12%`
- File: `2026-08-24-13-53--i4096-h2-o62.network`
- Training: `42 min`



### Test 5

