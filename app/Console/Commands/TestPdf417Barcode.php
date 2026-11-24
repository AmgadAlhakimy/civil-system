<?php

namespace App\Console\Commands;

use App\Services\BarcodeService;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Throwable;

class TestPdf417Barcode extends Command
{
    protected $signature = 'app:test-pdf417-barcode';

    protected $description = 'Test PDF417 barcode generation';

    public function handle(): int
    {
        try {
            $testId = Str::uuid()->toString();

            $barcodeService = app(BarcodeService::class);

            $barcodeBase64 = $barcodeService->generateIdentityCardBarcode($testId);

            $image = base64_decode($barcodeBase64, true);

            if ($image === false) {
                throw new \RuntimeException('Invalid barcode image data.');
            }

            Storage::disk('local')->put('test-pdf417.png', $image);

            $this->info('PDF417 barcode generated successfully.');
            $this->info('Test UUID: '.$testId);
            $this->info('Image path: '.Storage::disk('local')->path('test-pdf417.png'));

            return self::SUCCESS;
        } catch (Throwable $exception) {
            $this->error('Barcode generation failed: '.$exception->getMessage());

            return self::FAILURE;
        }
    }
}
