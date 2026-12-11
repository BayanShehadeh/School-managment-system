@echo off
rem Runs artisan with PHP 8.4 (Laravel 13 needs PHP 8.3+; XAMPP ships 8.2).
rem Examples:  art serve    art migrate:fresh --seed    art test
if "%1"=="test" ( C:\php84\php.exe vendor\bin\phpunit ) else ( C:\php84\php.exe artisan %* )
