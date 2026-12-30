#!/bin/bash

curl -X PUT localhost:8000/api/recipe/2/comment/2 \
    -H "Authorization: Bearer 2|QhTGPcH2yh75vIvrRCIcSowBeF7s8CjsmDDDVhxU31195e8a" \
    -H "Content-Type: application/json" \
    -H "Accept: application/json" \
-d '{
        "content":"sshhhh"
    }'
