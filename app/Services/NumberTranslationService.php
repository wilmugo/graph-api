<?php

namespace App\Services;

class NumberTranslationService
{
    private static array $translations = [
        'en' => [
            1 => 'one', 2 => 'two', 3 => 'three', 4 => 'four', 5 => 'five',
            6 => 'six', 7 => 'seven', 8 => 'eight', 9 => 'nine', 10 => 'ten',
            11 => 'eleven', 12 => 'twelve', 13 => 'thirteen', 14 => 'fourteen', 15 => 'fifteen',
            16 => 'sixteen', 17 => 'seventeen', 18 => 'eighteen', 19 => 'nineteen', 20 => 'twenty',
            21 => 'twenty-one', 22 => 'twenty-two', 23 => 'twenty-three', 24 => 'twenty-four', 25 => 'twenty-five',
            26 => 'twenty-six', 27 => 'twenty-seven', 28 => 'twenty-eight', 29 => 'twenty-nine', 30 => 'thirty',
            31 => 'thirty-one', 32 => 'thirty-two', 33 => 'thirty-three', 34 => 'thirty-four', 35 => 'thirty-five',
            36 => 'thirty-six', 37 => 'thirty-seven', 38 => 'thirty-eight', 39 => 'thirty-nine', 40 => 'forty',
            41 => 'forty-one', 42 => 'forty-two', 43 => 'forty-three', 44 => 'forty-four', 45 => 'forty-five',
            46 => 'forty-six', 47 => 'forty-seven', 48 => 'forty-eight', 49 => 'forty-nine', 50 => 'fifty',
            51 => 'fifty-one', 52 => 'fifty-two', 53 => 'fifty-three', 54 => 'fifty-four', 55 => 'fifty-five',
            56 => 'fifty-six', 57 => 'fifty-seven', 58 => 'fifty-eight', 59 => 'fifty-nine', 60 => 'sixty',
            61 => 'sixty-one', 62 => 'sixty-two', 63 => 'sixty-three', 64 => 'sixty-four', 65 => 'sixty-five',
            66 => 'sixty-six', 67 => 'sixty-seven', 68 => 'sixty-eight', 69 => 'sixty-nine', 70 => 'seventy',
            71 => 'seventy-one', 72 => 'seventy-two', 73 => 'seventy-three', 74 => 'seventy-four', 75 => 'seventy-five',
            76 => 'seventy-six', 77 => 'seventy-seven', 78 => 'seventy-eight', 79 => 'seventy-nine', 80 => 'eighty',
            81 => 'eighty-one', 82 => 'eighty-two', 83 => 'eighty-three', 84 => 'eighty-four', 85 => 'eighty-five',
            86 => 'eighty-six', 87 => 'eighty-seven', 88 => 'eighty-eight', 89 => 'eighty-nine', 90 => 'ninety',
            91 => 'ninety-one', 92 => 'ninety-two', 93 => 'ninety-three', 94 => 'ninety-four', 95 => 'ninety-five',
            96 => 'ninety-six', 97 => 'ninety-seven', 98 => 'ninety-eight', 99 => 'ninety-nine', 100 => 'one hundred',
        ],
        'es' => [
            1 => 'uno', 2 => 'dos', 3 => 'tres', 4 => 'cuatro', 5 => 'cinco',
            6 => 'seis', 7 => 'siete', 8 => 'ocho', 9 => 'nueve', 10 => 'diez',
            11 => 'once', 12 => 'doce', 13 => 'trece', 14 => 'catorce', 15 => 'quince',
            16 => 'dieciséis', 17 => 'diecisiete', 18 => 'dieciocho', 19 => 'diecinueve', 20 => 'veinte',
            21 => 'veintiuno', 22 => 'veintidós', 23 => 'veintitrés', 24 => 'veinticuatro', 25 => 'veinticinco',
            26 => 'veintiséis', 27 => 'veintisiete', 28 => 'veintiocho', 29 => 'veintinueve', 30 => 'treinta',
            31 => 'treinta y uno', 32 => 'treinta y dos', 33 => 'treinta y tres', 34 => 'treinta y cuatro', 35 => 'treinta y cinco',
            36 => 'treinta y seis', 37 => 'treinta y siete', 38 => 'treinta y ocho', 39 => 'treinta y nueve', 40 => 'cuarenta',
            41 => 'cuarenta y uno', 42 => 'cuarenta y dos', 43 => 'cuarenta y tres', 44 => 'cuarenta y cuatro', 45 => 'cuarenta y cinco',
            46 => 'cuarenta y seis', 47 => 'cuarenta y siete', 48 => 'cuarenta y ocho', 49 => 'cuarenta y nueve', 50 => 'cincuenta',
            51 => 'cincuenta y uno', 52 => 'cincuenta y dos', 53 => 'cincuenta y tres', 54 => 'cincuenta y cuatro', 55 => 'cincuenta y cinco',
            56 => 'cincuenta y seis', 57 => 'cincuenta y siete', 58 => 'cincuenta y ocho', 59 => 'cincuenta y nueve', 60 => 'sesenta',
            61 => 'sesenta y uno', 62 => 'sesenta y dos', 63 => 'sesenta y tres', 64 => 'sesenta y cuatro', 65 => 'sesenta y cinco',
            66 => 'sesenta y seis', 67 => 'sesenta y siete', 68 => 'sesenta y ocho', 69 => 'sesenta y nueve', 70 => 'setenta',
            71 => 'setenta y uno', 72 => 'setenta y dos', 73 => 'setenta y tres', 74 => 'setenta y cuatro', 75 => 'setenta y cinco',
            76 => 'setenta y seis', 77 => 'setenta y siete', 78 => 'setenta y ocho', 79 => 'setenta y nueve', 80 => 'ochenta',
            81 => 'ochenta y uno', 82 => 'ochenta y dos', 83 => 'ochenta y tres', 84 => 'ochenta y cuatro', 85 => 'ochenta y cinco',
            86 => 'ochenta y seis', 87 => 'ochenta y siete', 88 => 'ochenta y ocho', 89 => 'ochenta y nueve', 90 => 'noventa',
            91 => 'noventa y uno', 92 => 'noventa y dos', 93 => 'noventa y tres', 94 => 'noventa y cuatro', 95 => 'noventa y cinco',
            96 => 'noventa y seis', 97 => 'noventa y siete', 98 => 'noventa y ocho', 99 => 'noventa y nueve', 100 => 'cien',
        ],
        'fr' => [
            1 => 'un', 2 => 'deux', 3 => 'trois', 4 => 'quatre', 5 => 'cinq',
            6 => 'six', 7 => 'sept', 8 => 'huit', 9 => 'neuf', 10 => 'dix',
            11 => 'onze', 12 => 'douze', 13 => 'treize', 14 => 'quatorze', 15 => 'quinze',
            16 => 'seize', 17 => 'dix-sept', 18 => 'dix-huit', 19 => 'dix-neuf', 20 => 'vingt',
            21 => 'vingt et un', 22 => 'vingt-deux', 23 => 'vingt-trois', 24 => 'vingt-quatre', 25 => 'vingt-cinq',
            26 => 'vingt-six', 27 => 'vingt-sept', 28 => 'vingt-huit', 29 => 'vingt-neuf', 30 => 'trente',
            31 => 'trente et un', 32 => 'trente-deux', 33 => 'trente-trois', 34 => 'trente-quatre', 35 => 'trente-cinq',
            36 => 'trente-six', 37 => 'trente-sept', 38 => 'trente-huit', 39 => 'trente-neuf', 40 => 'quarante',
            41 => 'quarante et un', 42 => 'quarante-deux', 43 => 'quarante-trois', 44 => 'quarante-quatre', 45 => 'quarante-cinq',
            46 => 'quarante-six', 47 => 'quarante-sept', 48 => 'quarante-huit', 49 => 'quarante-neuf', 50 => 'cinquante',
            51 => 'cinquante et un', 52 => 'cinquante-deux', 53 => 'cinquante-trois', 54 => 'cinquante-quatre', 55 => 'cinquante-cinq',
            56 => 'cinquante-six', 57 => 'cinquante-sept', 58 => 'cinquante-huit', 59 => 'cinquante-neuf', 60 => 'soixante',
            61 => 'soixante et un', 62 => 'soixante-deux', 63 => 'soixante-trois', 64 => 'soixante-quatre', 65 => 'soixante-cinq',
            66 => 'soixante-six', 67 => 'soixante-sept', 68 => 'soixante-huit', 69 => 'soixante-neuf', 70 => 'soixante-dix',
            71 => 'soixante et onze', 72 => 'soixante-douze', 73 => 'soixante-treize', 74 => 'soixante-quatorze', 75 => 'soixante-quinze',
            76 => 'soixante-seize', 77 => 'soixante-dix-sept', 78 => 'soixante-dix-huit', 79 => 'soixante-dix-neuf', 80 => 'quatre-vingts',
            81 => 'quatre-vingt-un', 82 => 'quatre-vingt-deux', 83 => 'quatre-vingt-trois', 84 => 'quatre-vingt-quatre', 85 => 'quatre-vingt-cinq',
            86 => 'quatre-vingt-six', 87 => 'quatre-vingt-sept', 88 => 'quatre-vingt-huit', 89 => 'quatre-vingt-neuf', 90 => 'quatre-vingt-dix',
            91 => 'quatre-vingt-onze', 92 => 'quatre-vingt-douze', 93 => 'quatre-vingt-treize', 94 => 'quatre-vingt-quatorze', 95 => 'quatre-vingt-quinze',
            96 => 'quatre-vingt-seize', 97 => 'quatre-vingt-dix-sept', 98 => 'quatre-vingt-dix-huit', 99 => 'quatre-vingt-dix-neuf', 100 => 'cent',
        ],
    ];

    /**
     * Translate a number to its textual representation
     */
    public static function translate(int $number, string $locale = 'en'): string
    {
        // Default to English if locale not supported
        if (!isset(self::$translations[$locale])) {
            $locale = 'en';
        }

        return self::$translations[$locale][$number] ?? (string) $number;
    }

    /**
     * Get the numeric value from a textual representation
     */
    public static function toNumber(string $text, string $locale = 'en'): ?int
    {
        if (!isset(self::$translations[$locale])) {
            $locale = 'en';
        }

        $flipped = array_flip(self::$translations[$locale]);
        return $flipped[$text] ?? null;
    }
}
