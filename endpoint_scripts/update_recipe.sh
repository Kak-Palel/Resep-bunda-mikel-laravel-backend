#!/bin/bash

curl -X PUT localhost:8000/api/recipe/2 \
    -H "Authorization: Bearer 1|ZclgFanoSF8hlYp1UtdbGtY2Q7RfLB7goleeQWJL414c4001" \
    -H "Content-Type: application/json" \
    -H "Accept: application/json" \
-d '{
        "title":"Rawon setan"
    }'
