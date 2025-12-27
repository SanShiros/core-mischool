<?php

namespace App\Console\Commands;

use App\Models\Attendance;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class FillDateAttendancesCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:fill-date-attendances';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Fill date column in attendances table';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        Attendance::whereNull('date')->update([
            'date' => DB::raw('DATE(created_at)')
        ]);

        $this->info('Kolom date berhasil diisi dari created_at');
    }
}
