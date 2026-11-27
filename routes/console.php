<?php
use Illuminate\Support\Facades\Artisan;
Artisan::command('app:export-mysql', function () {
 $path = app(App\Services\MySqlExport::class)->export();
 $this->info('Private MySQL export: '.$path);
 $this->warn('Contains account password hashes. Import privately into a NEW EMPTY database; never upload this SQL to GitHub or public/.');
})->purpose('Export current records for a new hosting database');
