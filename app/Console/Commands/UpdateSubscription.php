<?php

namespace App\Console\Commands;

use App\Models\Base\Subscription;
use Carbon\Carbon;
use Illuminate\Console\Command;
use Illuminate\Support\Str;

class UpdateSubscription extends Command
{
    protected $signature = 'subscription:add';

    protected $description = 'Command description';

    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        $duration   = $this->ask('Enter active months? ');
        $activate   = $this->ask('Activate Subscription? Y|n ');
        $paid       = $this->ask('Mark Subscription as paid? Y|n ');
        $amount     = $this->ask('Enter amount paid: ');
        $invoice    = $this->ask('Would you like to send invoice now? Y|n ');

        $duration = intval($duration) > 0 ? intval($duration) : 1;

        $subscription = [
            'invoice_ref'   => 'INV/'.Carbon::now()->format('d/m/Y-').Str::upper(Str::random(3)),
            'start_date'    => Carbon::now()->startOfDay()->format('Y-m-d H:i:s'),
            'exp_date'      => Carbon::now()->addMonths($duration)->endOfDay()->format('Y-m-d H:i:s'),
            'paid_on'       => $paid == "Y" ? Carbon::now()->format('Y-m-d H:i:s') : null,
            'date_due'      => Carbon::now()->addDays(15)->endOfDay()->format('Y-m-d H:i:s'),
            'amount'        => floatval($amount),
            'user_id'       => '1',
            'is_current'    => $activate == "Y" ? 1 : 0,
        ];

        $item = Subscription::create($subscription);

        if($activate == "Y"){
            Subscription::where('id', '!=', $item->id)->update(["is_current"=>0]);
        }

        if($invoice == "Y"){
            #logic to send invoice to subscriber
        }

        $this->info('The subscription added successfully');
        return 0;
    }
}
