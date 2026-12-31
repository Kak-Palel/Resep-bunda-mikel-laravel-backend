#!/bin/bash

curl -X POST localhost:8000/api/auth/login \
    -H "Content-Type: application/json" \
    -H "Accept: application/json" \
-d '{
        "email":"farrelganen@gmail.com",
        "password":"12345678",
        "device_name":"rogflow",
        "keep_me_logged_in": true
    }'

# olel: 15|F3zzJtb6Jhd4Oxq1LN5CAAsgX7ZxxzeGGWjLZYEBc9911530
# papa: 2|QhTGPcH2yh75vIvrRCIcSowBeF7s8CjsmDDDVhxU31195e8a
# risu: 3|KJp81KFRDJnj2sJzczlKq5tQGfnvnhQDniVJhVGP6cc13bd3
