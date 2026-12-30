#!/bin/bash

curl -X POST localhost:8000/api/user/register \
    -H "Content-Type: application/json" \
    -H "Accept: application/json" \
-d '{
        "name":"papa olel",
        "email":"yerosaka@gmail.com",
        "password":"12345678"
    }'

# olel: 1|ZclgFanoSF8hlYp1UtdbGtY2Q7RfLB7goleeQWJL414c4001
# papa: 2|QhTGPcH2yh75vIvrRCIcSowBeF7s8CjsmDDDVhxU31195e8a
