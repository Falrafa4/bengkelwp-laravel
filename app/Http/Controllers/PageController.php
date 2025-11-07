<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PageController extends Controller
{
    public function home()
    {
        return view("index");
    }

    public function services()
    {
        return view("pages.services.index");
    }

    public function gallery()
    {
        return view("pages.gallery.index");
    }

    public function contact()
    {
        return view("pages.contact.index");
    }

    public function about()
    {
        return view("pages.about.index");
    }

    public function login()
    {
        return view("auth.login.index");
    }

    public function register()
    {
        return view("auth.register.index");
    }
}
