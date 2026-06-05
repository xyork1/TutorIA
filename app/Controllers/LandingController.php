<?php

namespace App\Controllers;

class LandingController extends BaseController
{
    public function index()
    {
        if (session()->get('is_logged_in')) {
            return redirect()->to(base_url('dashboard'));
        }

        return view('landing/index');
    }
}
