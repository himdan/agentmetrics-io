#!/bin/bash

mkdir -p ./docker/nginx/ssl

if [ ! -f ./docker/nginx/ssl/cert.pem ]; then
    openssl req -x509 -nodes -days 365 \
        -subj "/CN=agentmetrics.loc/O=agentmetrics/C=US" \
        -newkey rsa:2048 \
        -keyout ./docker/nginx/ssl/key.pem \
        -out ./docker/nginx/ssl/cert.pem
fi
