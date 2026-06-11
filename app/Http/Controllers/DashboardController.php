<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;

class DashboardController extends Controller
{
    public function index(Request $request): RedirectResponse
    {
        return match ($request->user()->role) {

            'admin' =>
                redirect()->route('admin.panel'),

            'docente' =>
                redirect()->route('docente.panel'),

            default =>
                redirect()->route('estudiante.panel'),
        };
    }
}