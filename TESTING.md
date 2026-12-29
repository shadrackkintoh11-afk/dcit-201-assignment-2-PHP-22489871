# PHP Assignment Testing Guide

## PHP Version
PHP 8.6.1 CLI

## Syntax Testing
Run this command from the project root:

```powershell
Get-ChildItem -Recurse -Filter *.php | ForEach-Object { php -l $_.FullName }
