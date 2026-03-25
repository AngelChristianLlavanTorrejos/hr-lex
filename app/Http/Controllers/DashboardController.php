<?php

namespace App\Http\Controllers;

use App\Services\DashboardService;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __construct(
        private readonly DashboardService $service
    ) {}

    public function index(): View
    {
        $data = $this->service->getData();

        return view('dashboard.index', $data);
    }
}
