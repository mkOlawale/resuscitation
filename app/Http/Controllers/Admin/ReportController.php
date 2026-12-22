<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Certificate;
use App\Models\Course;
use App\Models\Enrollment;
use App\Models\Payment;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $from = $request->filled('from') ? $request->date('from') : now()->subDays(30);
        $to = $request->filled('to') ? $request->date('to') : now();

        // Ensure proper order
        if ($from > $to) [$from, $to] = [$to, $from];

        $stats = [
            'new_students' => User::whereBetween('created_at', [$from, $to])->where('is_admin', false)->where('is_instructor', false)->count(),
            'new_enrollments' => Enrollment::whereBetween('created_at', [$from, $to])->count(),
            'completions' => Enrollment::whereBetween('completed_at', [$from, $to])->whereNotNull('completed_at')->count(),
            'revenue' => Payment::whereBetween('paid_at', [$from, $to])->where('status', 'success')->sum('amount'),
            'certificates' => Certificate::whereBetween('issued_at', [$from, $to])->count(),
        ];

        // Enrollments per day
        $enrollmentTrend = Enrollment::whereBetween('created_at', [$from, $to])
            ->selectRaw('DATE(created_at) as date, COUNT(*) as count')
            ->groupBy('date')
            ->orderBy('date')
            ->get();

        // Revenue per day
        $revenueTrend = Payment::whereBetween('paid_at', [$from, $to])
            ->where('status', 'success')
            ->selectRaw('DATE(paid_at) as date, SUM(amount) as total')
            ->groupBy('date')
            ->orderBy('date')
            ->get();

        // Top courses
        $topCourses = Course::withCount('enrollments')
            ->withSum(['payments as revenue' => fn($q) => $q->where('status', 'success')], 'amount')
            ->orderByDesc('enrollments_count')
            ->take(10)
            ->get();

        return view('admin.reports.index', compact(
            'from', 'to', 'stats', 'enrollmentTrend', 'revenueTrend', 'topCourses'
        ));
    }
}