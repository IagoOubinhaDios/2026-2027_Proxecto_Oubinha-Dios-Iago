<?php
namespace controller;
use view\View;
class Controller
{
    protected View $vista;

    public function __construct()
    {
        $this->vista = new View();
    }
}