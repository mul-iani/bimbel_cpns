<?php

namespace App\Helpers;

use App\Models\Setting;

class SettingHelper
{
    public static function whatsapp()
    {
        return optional(
            Setting::first()
        )->whatsapp_admin;
    }

    public static function namaAplikasi()
    {
        return optional(
            Setting::first()
        )->nama_aplikasi;
    }

    public static function alamat()
    {
        return optional(
            Setting::first()
        )->alamat;
    }

    public static function email()
    {
        return optional(
            Setting::first()
        )->email;
    }

    public static function logo()
    {
        return optional(
            Setting::first()
        )->logo;
    }
}