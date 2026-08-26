FROM php:8.5-apache

# Install dependencies
RUN apt-get update && apt-get install -y \
    git \
    build-essential \
    autoconf \
    automake \
    libtool \
    cmake \
    g++ \
    pkg-config \
    imagemagick \
    libmagickwand-dev --no-install-recommends \
    && rm -rf /var/lib/apt/lists/*

# Build and install FANN from source
RUN git clone https://github.com/libfann/fann.git /tmp/fann && \
    cd /tmp/fann && \
    cmake -S /tmp/fann -B /tmp/fann/build -DCMAKE_BUILD_TYPE=Release -DBUILD_SHARED_LIBS=ON && \
    cmake --build /tmp/fann/build -j"$(nproc)" && \
    cmake --install /tmp/fann/build && \
    ldconfig && \
    rm -rf /tmp/fann

# Build PHP-FANN extension
RUN git clone --recursive https://github.com/bukka/php-fann.git /app/php-fann && \
    cd /app/php-fann && \
    phpize && \
    ./configure --with-fann && \
    make -j"$(nproc)"  && \
    make install  && \
    docker-php-ext-enable fann

# Install imagick
RUN pecl install imagick \
    && docker-php-ext-enable imagick

# Copy files
COPY * /var/www/html
WORKDIR /var/www/html
EXPOSE 80
