<?php

namespace App\Http\Controllers;
use App\Services\BranchContext;
class DashboardController extends Controller
{
 public function __construct(private BranchContext $branchContext) {}
 public function index()
 {
 return view('dashboard', [
 'activeBranch' => $this->branchContext->branch(),
 'user' => auth()->user(),
 ]);
 }
}

