#!/bin/bash

curl -X DELETE localhost:8000/api/auth/logout_all \
    -H "Content-Type: application/json" \
    -H "Accept: application/json" \
    -H "Authorization: BEARER 12|MTl8XyYPpmXX4IJ7oV1AOhfXxYe7vdQ4CagNqpO9744a16e8"
