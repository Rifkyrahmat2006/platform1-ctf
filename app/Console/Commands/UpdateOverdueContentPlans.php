<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Carbon\Carbon;
use App\Models\DigitalMarketing\ContentPlan;
use App\Models\DigitalMarketing\ContentStatus;

class UpdateOverdueContentPlans extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'content-plan:update-overdue';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Update content plans status to Overdue if post_date is past and not yet Published/Cancelled';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        // Get the Overdue status
        $overdueStatus = ContentStatus::where('name', 'Overdue')->first();
        
        if (!$overdueStatus) {
            $this->error('Overdue status not found in database. Please run the seeder first.');
            return 1;
        }

        // Get status IDs that should NOT be changed to Overdue
        $excludedStatuses = ContentStatus::whereIn('name', ['Published', 'Cancelled', 'Overdue'])->pluck('id')->toArray();

        // Find content plans that are overdue
        $today = Carbon::today();
        
        $overduePlans = ContentPlan::whereDate('planned_post_date', '<', $today)
            ->whereNotIn('status_id', $excludedStatuses)
            ->get();

        $count = 0;
        foreach ($overduePlans as $plan) {
            $plan->status_id = $overdueStatus->id;
            $plan->save();
            $count++;
        }

        if ($count > 0) {
            $this->info("Successfully updated {$count} content plan(s) to Overdue status.");
        } else {
            $this->info('No content plans need to be updated.');
        }

        return 0;
    }
}
