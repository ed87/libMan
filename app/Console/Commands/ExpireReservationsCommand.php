<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Reservation;
use Carbon\Carbon;

class ExpireReservationsCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'reservations:expire';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Automatically expire book reservations held for over 24 hours and notify the next member inline.';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $expiredCount = 0;

        // 1. Fetch all reservations currently 'ready' that crossed the 24-hour threshold
        $expiredReservations = Reservation::where('status', 'ready')
            ->where('notified_at', '<=', Carbon::now()->subHours(24))
            //->where('notified_at', '<=', Carbon::now()->subMinutes(1))
            ->get();

        if ($expiredReservations->isEmpty()) {
            $this->info('No expired reservations found today.');
            return Command::SUCCESS;
        }

        foreach ($expiredReservations as $reservation) {
            // 2. Mark this specific reservation line item as expired
            $reservation->update([
                'status' => 'expired'
            ]);
            $expiredCount++;

            // 3. Re-index the remaining pending queue positions for this book to keep line numbers accurate
            $remainingQueue = Reservation::where('isbn', $reservation->isbn)
                ->where('status', 'pending')
                ->orderBy('queue_position', 'asc')
                ->get();

            foreach ($remainingQueue as $index => $pendingReservation) {
                $pendingReservation->update([
                    'queue_position' => $index + 1
                ]);
            }

            // 4. Promote the next person who just moved to queue_position 1
            $nextInline = $remainingQueue->first();
            if ($nextInline) {
                $nextInline->update([
                    'status' => 'ready',
                    'notified_at' => Carbon::now(), //  Start their 24-hour countdown clock!
                    'queue_position' => 0           // Remove them from active line increments
                ]);
            }
        }

        $this->info("Execution complete. Expired {$expiredCount} reservations and advanced subsequent queues.");
        return Command::SUCCESS;
    }
}