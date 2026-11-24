<?php

namespace App\Services;

use Com\Tecnick\Barcode\Barcode;
use Illuminate\Support\Facades\Crypt;
use InvalidArgumentException;

class BarcodeService
{
    public function generateIdentityCardBarcode(string $identityCardId): string
    {
        $encryptedValue = Crypt::encryptString($identityCardId);

        $barcode = new Barcode();

        $barcodeObject = $barcode->getBarcodeObj(
            'PDF417',
            $encryptedValue,
            -4,
            -4,
            'black',
            [2, 2, 2, 2]
        );

        return base64_encode($barcodeObject->getPngData());
    }

    public function generateNationalIdBarcode(string $nationalId): string
    {
        if ($nationalId === '') {
            throw new InvalidArgumentException('الرقم الوطني غير موجود.');
        }

        $barcode = new Barcode();

        $barcodeObject = $barcode->getBarcodeObj(
            'C128',
            $nationalId,
            -2,
            -30,
            'black',
            [2, 2, 2, 2]
        );

        return base64_encode($barcodeObject->getPngData());
    }
}
