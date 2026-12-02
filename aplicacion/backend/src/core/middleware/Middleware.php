<?php
namespace core\middleware;
use core\Request;
/**
 * Acciones a realizar por el middleware.
 */
interface Middleware{
    public function handle(Request $request);
}