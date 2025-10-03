<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ErrorController extends Controller
{
    /**
     * Afficher la page 404
     */
    public function notFound()
    {
        return response()->view('errors.404', [], 404);
    }

    /**
     * Afficher la page 500
     */
    public function serverError()
    {
        return response()->view('errors.500', [], 500);
    }

    /**
     * Afficher la page 403
     */
    public function forbidden()
    {
        return response()->view('errors.403', [], 403);
    }

    /**
     * Afficher la page 419 (CSRF Token Mismatch)
     */
    public function csrfMismatch()
    {
        return response()->view('errors.419', [], 419);
    }

    /**
     * Afficher la page 429 (Too Many Requests)
     */
    public function tooManyRequests()
    {
        return response()->view('errors.429', [], 429);
    }
}