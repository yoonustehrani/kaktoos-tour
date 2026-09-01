<?php

namespace App\Jobs;

use Throwable;
use App\Enums\Currency;
use App\Models\CurrencyExchangeRate;
use Exception;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;

class UpdateCurrencyExchangeRates implements ShouldQueue
{
    use Queueable;

    /**
     * Create a new job instance.
     */
    public function __construct()
    {
        
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        $api_key = env('BRS_API_KEY');
        if (! $api_key) {
            throw new Exception('No BRS APIKEY Specified');
        }
        try {
            $currencies = Cache::remember('currency-brs-api-' . now()->format('Y-m-d'), 60 * 60 * 24, function() use(&$api_key) {
                return Http::get("https://brsapi.ir/Api/Market/Gold_Currency.php?key={$api_key}")->json()['currency'];
            });
            $currencies = collect($currencies);

            foreach (Currency::values() as $currency) {
                $data = $currencies->firstWhere('symbol', $currency);
                if ($data) {
                    $price = intval($data['price'] / 100) * 100;
                    CurrencyExchangeRate::updateOrCreate(
                        ['currency' => $currency],
                        ['rate_to_irt' => $price]
                    );
                }
            }
        } catch (Throwable $th) {
            throw $th;
        }
    }
}
