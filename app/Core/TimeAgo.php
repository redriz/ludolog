<?php

namespace App\Core;

class TimeAgo
{
    private const UNITS = [
        [31536000, 'ano', 'anos'],
        [2592000, 'mês', 'meses'],
        [604800, 'semana', 'semanas'],
        [86400, 'dia', 'dias'],
        [3600, 'hora', 'horas'],
        [60, 'minuto', 'minutos'],
    ];

    public static function text(string $datetime): string
    {
        $seconds = time() - strtotime($datetime);

        foreach (self::UNITS as [$size, $singular, $plural]) {
            if ($seconds >= $size) {
                $amount = intdiv($seconds, $size);

                return "Há $amount " . ($amount === 1 ? $singular : $plural);
            }
        }

        return 'Há poucos segundos';
    }

    public static function html(string $datetime): string
    {
        $timestamp = strtotime($datetime);
        $relative = self::text($datetime);
        $exact = date('d/m/Y', $timestamp) . ' às ' . date('H:i', $timestamp);

        return '<button type="button" class="block text-sm text-left whitespace-nowrap text-base-content/70 cursor-pointer" data-other-time="' . $exact . '">'
            . '<time datetime="' . date('c', $timestamp) . '">' . $relative . '</time></button>';
    }
}
