# Thovex Web Developer Technical Task by Gareth Boucher
# The backend bit

- Built using Laravel and PHP 8.3
- Uses Postgres with PostGIS

# Setting up the environment
- Make a copy of .env for .env.local
- Update database credentials

# Setting up your Postgres database
CREATE DATABASE bethovex;
\c bethovex
CREATE EXTENSION IF NOT EXISTS postgis;