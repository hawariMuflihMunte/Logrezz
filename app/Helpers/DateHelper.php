<?php

namespace App\Helpers;

use IntlDateFormatter;
use DateTime;

class DateHelper
{
    /**
     * Format tanggal ke dalam format Indonesia.
     *
     * @param string $dateString
     * @param string $pattern
     * @return string
     */
    public static function formatTanggalIndonesia($dateString, $pattern = 'dd-MM-yyyy')
    {
        // Buat formatter untuk format tanggal Indonesia
        $formatter = new IntlDateFormatter(
            'id_ID', // Lokalisasi bahasa Indonesia
            IntlDateFormatter::FULL,
            IntlDateFormatter::NONE
        );

        // Atur pola format sesuai kebutuhan
        $formatter->setPattern($pattern);

        // Ubah string tanggal menjadi objek DateTime
        $date = new DateTime($dateString);

        // Format tanggal dan kembalikan hasilnya
        return $formatter->format($date);
    }
}
