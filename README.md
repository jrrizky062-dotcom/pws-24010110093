# Tugas 1 & 2 Pemrograman Web Service

Nama : (nama lengkap Anda)
NIM  : 24010110093

## Perhitungan Nomor Provinsi

93 mod 38 = 17 → 17 + 1 = 18 → Nusa Tenggara Barat (kode 52)

## Endpoint City

| Method    | URL                              |
|-----------|----------------------------------|
| GET       | /api/cities                      |
| GET       | /api/provinces/{province}/cities |
| GET       | /api/cities/{city}               |
| POST      | /api/cities                      |
| PUT/PATCH | /api/cities/{city}               |
| DELETE    | /api/cities/{city}               |

## Endpoint District

| Method    | URL                              |
|-----------|----------------------------------|
| GET       | /api/districts                   |
| GET       | /api/cities/{city}/districts     |
| GET       | /api/districts/{district}        |
| POST      | /api/districts                   |
| PUT/PATCH | /api/districts/{district}        |
| DELETE    | /api/districts/{district}        |