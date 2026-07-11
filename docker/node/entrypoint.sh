#!/bin/sh
# Node entrypoint - runs Vite dev server for hot reload
cd /var/www
npm install
npx vite --host 0.0.0.0 --port 5173
