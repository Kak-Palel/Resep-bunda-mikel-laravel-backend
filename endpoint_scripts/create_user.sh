#!/bin/bash

curl -X POST localhost:8000/api/user/register \
    -H "Content-Type: application/json" \
    -H "Accept: application/json" \
-d '{
        "name":"palel",
        "email":"farrelganen@gmail.com",
        "password":"12345678"
    }'
