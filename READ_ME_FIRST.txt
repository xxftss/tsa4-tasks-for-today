IT0049 TSA4 Tasks for Today

Open START_HERE.html for the complete Windows setup, screenshots, GitHub and hosting walkthrough.

This ZIP is the new application source. Inside its extracted folder run:
  composer install
  php tools/setup.php
  php artisan test
  php artisan serve

Setup imports the official Breeze auth backend from the installed package.
Run setup before the GitHub packaging command, so the finished source includes auth controllers and composer.lock.

GitHub upload: php tools/package.php github
Hosting instructions: docs/HOSTING_INFINITYFREE.html

PHP tests were not executed in the preparation environment; run them on your PC.
Never publish .env, private SQL, SQLite databases, credentials or logs.
