@echo off
title FreelancePro Starter

echo Starting Laravel...
start cmd /k "cd /d C:\Users\Neel K. Shah\Herd\freelance && php artisan serve"

echo Starting Flask AI...
start cmd /k "cd /d C:\Users\Neel K. Shah\Herd\freelance\python-ai && py app.py"

echo Checking Ollama...
start cmd /k "ollama list"

echo All services started.
pause