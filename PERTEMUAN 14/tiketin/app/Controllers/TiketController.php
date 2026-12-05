<?php

namespace App\Controllers;

/** Controller dasar TIKETIN: memuat helper yang dipakai di semua view. */
abstract class TiketController extends BaseController
{
    protected $helpers = ['url', 'form', 'tiketin'];
}
