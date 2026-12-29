#!/bin/bash

curl -X POST localhost:8000/api/recipe \
    -H "Authorization: Bearer 1|ZclgFanoSF8hlYp1UtdbGtY2Q7RfLB7goleeQWJL414c4001" \
    -H "Content-Type: application/json" \
    -H "Accept: application/json" \
-d '{
        "title":"Rawon Pak Pangat",
        "description":"Rawon pak pangan ada di ketintang rasanya enak sekali. Berikut resep nya ya bun, saya malam malam nyelinap masukk ke rumah karyawan gaji dibawah umr buat di introgasi apa resepnya. selamat memasak dan menikmatiii",
        "image":"https://gofood.co.id/surabaya/restaurant/rawon-pak-pangat-ruko-lotus-regency-16af167d-cf08-4791-8379-ced67f2dda5b",
        "ingredients": [
            "daging sapi",
            "kentang",
            "bumbu rawon asli pak pangat"
        ],
        "instructions": [
            "daging sapi direbus",
            "kentang direbus",
            "bumbu rawon asli pak pangat dicampur"
        ],
        "time_to_create": 120,
        "difficulty": 3,
        "servings": 4
    }'
