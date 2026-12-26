<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Project;
use Barryvdh\DomPDF\Facade\Pdf;

class ReportController extends Controller
{
    public function projectsPdf()
    {
        $projects = Project::with('milestones')->get();

        $pdf = Pdf::loadView('reports.projects-pdf', compact('projects'));

        return $pdf->download('ProjectMilestone-Report.pdf');
    }
}