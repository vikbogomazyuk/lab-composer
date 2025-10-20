<?php
namespace Hp250g7\LabComposer;

use Carbon\Carbon; // Клас Carbon використовується для демонстрації, навіть якщо він тимчасово не завантажений

class TimeApp
{
    public function getCurrentTime(): string
    {
        // Якщо Carbon завантажиться, цей код спрацює.
        // Якщо ні - буде помилка, але ми демонструємо, як він має бути використаний.
        if (class_exists('Carbon\Carbon')) {
            Carbon::setLocale('uk');
            $now = Carbon::now();
            return "Поточний час (Carbon): **" . $now->isoFormat('dddd, D MMMM YYYY, HH:mm:ss') . "** <br>";
        } else {
             return "Помилка: Бібліотека Carbon не завантажена. Але клас TimeApp ініціалізовано. <br>";
        }
    }
}