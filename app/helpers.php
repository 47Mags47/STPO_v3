<?php

use App\Classes\FileModel;
use App\Models\Base\File;
use App\Models\Base\User;
use Illuminate\Support\Facades\Auth;

if (! function_exists('user')) {
    /**
     * Возвращает текущего пользователя
     * @return User - текущий пользователь
     */
    function user(): User
    {
        $user = Auth::user() ?? new User();

        return $user;
    }
}

if (! function_exists('getRequestPaginate')) {
    function getRequestPaginate(): bool|int
    {
        if (request()->has('paginate')) {
            if (request()->input('paginate') === 'false')
                return false;

            if (((int) request()->input('paginate')) === 0)
                return false;

            return (int) request()->input('paginate');
        }

        return 25;
    }
}

if (! function_exists('return_bytes')) {
    function return_bytes(string $val)
    {
        $val = trim($val);
        $number = substr($val, 0, -1);
        $last = strtolower($val[strlen($val) - 1]);

        switch ($last) {
            case 'g':
                $number *= 1024;
            case 'm':
                $number *= 1024;
            case 'k':
                $number *= 1024;
        }
        return $number;
    }
}

if (! function_exists('PATTERNS')) {
    function PATTERNS(string $pattern)
    {
        return [
            'CSV_SEPARATOR' => "[.,; ]",
            'LAST_NAME'     => "[а-яА-ЯёЁ -]{0,255}",
            'FIRST_NAME'    => "[а-яА-ЯёЁ -]{0,255}",
            'MIDDLE_NAME'   => "[а-яА-ЯёЁ -]{0,255}",
            'DOT_DATE'      => "[0-9]{2}\.[0-9]{2}\.[0-9]{4}",
            'FLOAT'         => "[-]{0,1}[0-9]{1,8}\.[0-9]{2}",
            'SNILS'         => "[0-9]{3}-[0-9]{3}-[0-9]{3} [0-9]{2}",
            'TIMESTAMP'     => "[0-9]*",
            'ACCOUNT'       => "[0-9]{20}",
            'RU_TEXT'       => "[а-яА-ЯёЁ -]{0,255}",
        ][$pattern] ?? '//';
    }
}

if (! function_exists('getCSVSeparator')) {
    function getCSVSeparator(string $line)
    {
        $line = trim($line);

        if (count(str_getcsv($line, ';')) > 1)
            return ';';

        if (count(str_getcsv($line, '.')) > 1)
            return '.';

        if (count(str_getcsv($line, ',')) > 1)
            return ',';

        return false;
    }
}

if (! function_exists('clearString')) {
    function clearString(string $string)
    {
        return str_replace(["\r\n", "\r", "\n"], '', trim($string));
    }
}


if (! function_exists('random_str')) {
    function random_str(int $length = 40)
    {
        return \Illuminate\Support\Str::random($length);
    }
}

if (! function_exists('snakeCase')) {
    function snakeCase(string $string)
    {
        if (preg_match("/[A-Z]/", $string) !== false) {
            // Вставляем подчёркивание перед каждой заглавной буквой,
            // которая стоит после строчной буквы или цифры
            $result = preg_replace('/([a-z0-9])([A-Z])/', '$1_$2', $string);

            // Вставляем подчёркивание и перед последовательностями заглавных
            $result = preg_replace('/([A-Z]+)([A-Z][a-z])/', '$1_$2', $result);

            return strtolower($result);
        }

        // Стандартная логика для строк без последовательных заглавных букв
        return \Illuminate\support\Str::snake($string);
    }
}

if (! function_exists('stringDotToSlash')) {
    /**
     * Заменяет точки в строке на слеши
     *
     * @param string $string
     * @return string
     */
    function stringDotToSlash(string $string): string
    {
        return str_replace('.', '/', $string);
    }
}

if (! function_exists('openFile')) {
    function openFile(File|FileModel $file, ?string $mod = 'rb')
    {
        $fromPath = $file->fullPath;

        if (!is_file($fromPath) and in_array($mod, ['rb', 'r'])) {
            $file->setStatus('error');
            $file->addError('Ошибка чтения файла');
            throw new \RuntimeException('Исходный файл не найден: ' . $fromPath);
        }

        if (!is_readable($fromPath) and in_array($mod, ['rb', 'r'])) {
            $file->setStatus('error');
            $file->addError('Ошибка чтения файла');
            throw new \RuntimeException('Исходный файл недоступен для чтения: ' . $fromPath);
        }

        $from = @fopen($fromPath, $mod);
        if ($from === false) {
            $file->setStatus('error');
            $file->addError('Ошибка чтения файла');
            throw new \RuntimeException('Не удалось открыть исходный файл: ' . $fromPath);
        }

        return $from;
    }
}

if (! function_exists('numberToStr')) {
    /**
     * Возвращает текстовое представление числа (без «рублей» и «копеек»).
     *
     * @param int|float $num    число (дробная часть отбрасывается)
     * @param string    $gender 'man' — мужской род (рубли), 'woman' — женский (копейки)
     */
    function numberToStr(int|float $num = 0, string $gender = 'man'): string
    {
        $nul = 'ноль';
        $ten = array(
            'man'   => array('', 'один', 'два', 'три', 'четыре', 'пять', 'шесть', 'семь', 'восемь', 'девять'),
            'woman' => array('', 'одна', 'две', 'три', 'четыре', 'пять', 'шесть', 'семь', 'восемь', 'девять'),
        );
        $a20 = array('десять', 'одиннадцать', 'двенадцать', 'тринадцать', 'четырнадцать', 'пятнадцать', 'шестнадцать', 'семнадцать', 'восемнадцать', 'девятнадцать');
        $tens = array(2 => 'двадцать', 'тридцать', 'сорок', 'пятьдесят', 'шестьдесят', 'семьдесят', 'восемьдесят', 'девяносто');
        $hundred = array('', 'сто', 'двести', 'триста', 'четыреста', 'пятьсот', 'шестьсот', 'семьсот', 'восемьсот', 'девятьсот');

        // Разряды: ключ — степень тысячи (1 — единицы, 2 — тысячи и т. д.)
        // Для единиц слово не нужно, поэтому пустые строки
        $unit = array(
            1 => array('', '', '', 'man'),
            2 => array('тысяча', 'тысячи', 'тысяч', 'woman'),
            3 => array('миллион', 'миллиона', 'миллионов', 'man'),
            4 => array('миллиард', 'миллиарда', 'миллиардов', 'man'),
        );

        $rub = (string) intval(floor($num));

        if ($rub === '0') {
            return $nul;
        }

        // Добиваем нулями слева до длины, кратной 3, чтобы группы были ровные
        $rub = str_pad($rub, (int) (ceil(strlen($rub) / 3) * 3), '0', STR_PAD_LEFT);
        $groupCount = strlen($rub) / 3;

        $out = array();
        foreach (str_split($rub, 3) as $i => $v) { // по 3 цифры слева направо
            if (!intval($v)) continue;

            $uk = $groupCount - $i; // степень тысячи текущей группы

            // для единиц (uk == 1) род берём из параметра,
            // для остальных разрядов — свой род из $unit
            $g = $uk === 1 ? $gender : $unit[$uk][3];

            list($i1, $i2, $i3) = array_map('intval', str_split($v, 1));

            // mega-logic
            $out[] = $hundred[$i1]; # 1xx-9xx
            if ($i2 > 1) $out[] = $tens[$i2] . ' ' . $ten[$g][$i3]; # 20-99
            else $out[] = $i2 > 0 ? $a20[$i3] : $ten[$g][$i3]; # 10-19 | 1-9

            // слово разряда (тысяча / миллион / миллиард), для единиц — пусто
            if ($unit[$uk][0] !== '') {
                $out[] = morphStr($v, $unit[$uk][0], $unit[$uk][1], $unit[$uk][2]);
            }
        }

        return trim(preg_replace('/ {2,}/', ' ', join(' ', $out)));
    }
}

if (! function_exists('morphStr')) {
    /**
     * Склоняем словоформу
     * @author runcore
     */
    function morphStr($n, $f1, $f2, $f5)
    {
        $n = abs(intval($n)) % 100;
        if ($n > 10 && $n < 20) return $f5;
        $n = $n % 10;
        if ($n > 1 && $n < 5) return $f2;
        if ($n == 1) return $f1;
        return $f5;
    }
}
