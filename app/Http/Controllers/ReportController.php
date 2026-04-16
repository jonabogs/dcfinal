<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\Shift;
use App\Models\Schedule;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;
use Carbon\Carbon;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Storage;

class ReportController extends Controller
{
    /**
     * Display the admin report page.
     */
    public function index(Request $request)
    {
        $user = $request->user();
        
        // Check if user is admin
        if ($user->role !== 'admin') {
            return redirect()->route('dashboard')
                ->with('error', 'You do not have permission to access reports.');
        }

        // Get date range from request or default to last 30 days
        $startDate = $request->input('start_date', Carbon::now()->subDays(30)->format('Y-m-d'));
        $endDate = $request->input('end_date', Carbon::now()->format('Y-m-d'));

        // Validate dates
        $request->validate([
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
        ]);

        // Gather comprehensive data
        $reportData = $this->generateReportData($startDate, $endDate);

        return Inertia::render('Reports/Index', [
            'reportData' => $reportData,
            'filters' => [
                'start_date' => $startDate,
                'end_date' => $endDate,
            ],
        ]);
    }

    /**
     * Generate comprehensive report data.
     */
    private function generateReportData($startDate, $endDate)
    {
        // Parse dates for querying
        $startDateTime = Carbon::parse($startDate)->startOfDay();
        $endDateTime = Carbon::parse($endDate)->endOfDay();

        // Employee Statistics
        $employeeStats = [
            'total_employees' => Employee::count(),
            'active_employees' => Employee::where('status', 'active')->count(),
            'inactive_employees' => Employee::where('status', 'inactive')->count(),
            'on_leave_employees' => Employee::where('status', 'on_leave')->count(),
            'new_employees_this_period' => Employee::whereBetween('created_at', [$startDateTime, $endDateTime])->count(),
            'terminated_this_period' => Employee::whereBetween('updated_at', [$startDateTime, $endDateTime])
                ->where('status', 'inactive')
                ->count(),
        ];

        // Department Statistics
        $departmentStats = Employee::whereNotNull('department')
            ->select('department', DB::raw('count(*) as count'))
            ->groupBy('department')
            ->orderBy('count', 'desc')
            ->get()
            ->map(function($item) use ($employeeStats) {
                $item->percentage = $employeeStats['total_employees'] > 0 
                    ? round(($item->count / $employeeStats['total_employees']) * 100, 1) 
                    : 0;
                return $item;
            });

        // Position Distribution
        $positionStats = Employee::whereNotNull('position')
            ->select('position', DB::raw('count(*) as count'))
            ->groupBy('position')
            ->orderBy('count', 'desc')
            ->take(10)
            ->get();

        // Shift Statistics
        $shiftStats = [
            'total_shifts' => Shift::count(),
            'shift_types' => Shift::select('name', 'start_time', 'end_time', DB::raw('count(*) as count'))
                ->groupBy('name', 'start_time', 'end_time')
                ->orderBy('count', 'desc')
                ->get(),
            'active_shifts' => Shift::where('is_active', true)->count(),
            'inactive_shifts' => Shift::where('is_active', false)->count(),
        ];

        // Schedule Statistics
        $scheduleStats = [
            'total_schedules' => Schedule::whereBetween('date', [$startDateTime, $endDateTime])->count(),
            'schedules_by_status' => Schedule::whereBetween('date', [$startDateTime, $endDateTime])
                ->select('status', DB::raw('count(*) as count'))
                ->groupBy('status')
                ->get(),
            'upcoming_schedules' => Schedule::where('date', '>=', Carbon::now())
                ->where('date', '<=', $endDateTime)
                ->count(),
            'completed_schedules' => Schedule::where('date', '<', Carbon::now())
                ->whereBetween('date', [$startDateTime, $endDateTime])
                ->count(),
        ];

        // Daily Schedule Trends
        $dailyTrends = Schedule::whereBetween('date', [$startDateTime, $endDateTime])
    ->select(
        DB::raw('DATE(date) as date'),
        DB::raw('count(*) as total')
    )
    ->groupBy(DB::raw('DATE(date)'))
    ->orderBy('date')
    ->get()
    ->map(function($item) {
        $item->completed = 0;
        $item->pending = 0;
        $item->cancelled = 0;
        return $item;
    });

        // Employee Performance with actual completion tracking
        $employeePerformance = Employee::with(['schedules' => function($query) use ($startDateTime, $endDateTime) {
                $query->whereBetween('date', [$startDateTime, $endDateTime]);
            }])
            ->get()
            ->map(function($employee) {
                $schedules = $employee->schedules;
                $totalSchedules = $schedules->count();
                $completedSchedules = $schedules->where('status', 'completed')->count();
                $pendingSchedules = $schedules->where('status', 'pending')->count();
                $cancelledSchedules = $schedules->where('status', 'cancelled')->count();
                
                return [
                    'id' => $employee->id,
                    'name' => $employee->first_name . ' ' . $employee->last_name,
                    'department' => $employee->department,
                    'position' => $employee->position,
                    'status' => $employee->status,
                    'total_schedules' => $totalSchedules,
                    'completed_schedules' => $completedSchedules,
                    'pending_schedules' => $pendingSchedules,
                    'cancelled_schedules' => $cancelledSchedules,
                    'completion_rate' => $totalSchedules > 0 
                        ? round(($completedSchedules / $totalSchedules) * 100, 1) 
                        : 0,
                ];
            })
            ->sortByDesc('completion_rate')
            ->values();

        // Recent Activities with better details
        $recentActivities = Schedule::with(['employee', 'shift'])
            ->whereBetween('date', [$startDateTime, $endDateTime])
            ->orderBy('date', 'desc')
            ->orderBy('created_at', 'desc')
            ->limit(50)
            ->get()
            ->map(function($schedule) {
                return [
                    'id' => $schedule->id,
                    'date' => $schedule->date,
                    'employee_name' => $schedule->employee ? $schedule->employee->first_name . ' ' . $schedule->employee->last_name : 'Unknown',
                    'employee_id' => $schedule->employee_id,
                    'shift_name' => $schedule->shift ? $schedule->shift->name : 'Unknown',
                    'shift_time' => $schedule->shift ? $schedule->shift->start_time . ' - ' . $schedule->shift->end_time : 'Unknown',
                    'status' => $schedule->status ?? 'scheduled',
                    'notes' => $schedule->notes,
                    'created_at' => $schedule->created_at,
                ];
            });

        // Summary statistics
        $summaryStats = [
            'avg_schedules_per_day' => $dailyTrends->count() > 0 
                ? round($scheduleStats['total_schedules'] / $dailyTrends->count(), 1) 
                : 0,
            'most_active_department' => $departmentStats->first() ? $departmentStats->first()->department : 'N/A',
            'most_common_shift' => $shiftStats['shift_types']->first() ? $shiftStats['shift_types']->first()->name : 'N/A',
            'employee_attendance_rate' => $employeePerformance->avg('completion_rate'),
        ];

        return [
            'period' => [
                'start_date' => $startDate,
                'end_date' => $endDate,
                'total_days' => Carbon::parse($startDate)->diffInDays(Carbon::parse($endDate)) + 1,
            ],
            'employee_stats' => $employeeStats,
            'department_stats' => $departmentStats,
            'position_stats' => $positionStats,
            'shift_stats' => $shiftStats,
            'schedule_stats' => $scheduleStats,
            'daily_trends' => $dailyTrends,
            'employee_performance' => $employeePerformance,
            'recent_activities' => $recentActivities,
            'summary_stats' => $summaryStats,
            'generated_at' => Carbon::now()->toIso8601String(),
        ];
    }

    /**
     * Export report as PDF using DomPDF.
     */
    public function exportPdf(Request $request)
    {
        $user = $request->user();
        
        // Check if user is admin
        if ($user->role !== 'admin') {
            return redirect()->route('dashboard')
                ->with('error', 'You do not have permission to export reports.');
        }

        $startDate = $request->input('start_date', Carbon::now()->subDays(30)->format('Y-m-d'));
        $endDate = $request->input('end_date', Carbon::now()->format('Y-m-d'));

        // Validate dates
        $request->validate([
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
        ]);

        $reportData = $this->generateReportData($startDate, $endDate);
        
        // Add user info for PDF
        $reportData['generated_by'] = $user->name;
        $reportData['generated_by_email'] = $user->email;

        // Generate PDF using DomPDF
        $pdf = Pdf::loadView('pdf.report-pdf', ['reportData' => $reportData]);
        $pdf->setPaper('A4', 'portrait');
        
        // Download the PDF
        $filename = 'smartshift_report_' . $startDate . 'to' . $endDate . '.pdf';
        
        return $pdf->download($filename);
    }

    /**
     * Export report as CSV.
     */
    public function exportCsv(Request $request)
    {
        $user = $request->user();
        
        if ($user->role !== 'admin') {
            return redirect()->route('dashboard')
                ->with('error', 'You do not have permission to export reports.');
        }

        $startDate = $request->input('start_date', Carbon::now()->subDays(30)->format('Y-m-d'));
        $endDate = $request->input('end_date', Carbon::now()->format('Y-m-d'));

        $reportData = $this->generateReportData($startDate, $endDate);
        
        // Create CSV content
        $filename = 'smartshift_report_' . $startDate . 'to' . $endDate . '.csv';
        
        $handle = fopen('php://temp', 'w+');
        
        // Add headers
        fputcsv($handle, ['SmartShift Report Export']);
        fputcsv($handle, ['Generated:', Carbon::now()->format('Y-m-d H:i:s')]);
        fputcsv($handle, ['Period:', $startDate, 'to', $endDate]);
        fputcsv($handle, []);
        
        // Employee Performance
        fputcsv($handle, ['Employee Performance Report']);
        fputcsv($handle, ['Name', 'Department', 'Position', 'Total Schedules', 'Completed', 'Completion Rate']);
        
        foreach ($reportData['employee_performance'] as $employee) {
            fputcsv($handle, [
                $employee['name'],
                $employee['department'] ?? 'N/A',
                $employee['position'] ?? 'N/A',
                $employee['total_schedules'],
                $employee['completed_schedules'],
                $employee['completion_rate'] . '%'
            ]);
        }
        
        fputcsv($handle, []);
        
        // Department Distribution
        fputcsv($handle, ['Department Distribution']);
        fputcsv($handle, ['Department', 'Employee Count', 'Percentage']);
        
        foreach ($reportData['department_stats'] as $dept) {
            fputcsv($handle, [
                $dept->department,
                $dept->count,
                $dept->percentage . '%'
            ]);
        }
        
        rewind($handle);
        $csvContent = stream_get_contents($handle);
        fclose($handle);
        
        return response($csvContent)
            ->header('Content-Type', 'text/csv')
            ->header('Content-Disposition', 'attachment; filename="' . $filename . '"');
    }

    /**
     * Generate API-friendly report data for charts.
     */
    public function apiData(Request $request)
    {
        $user = $request->user();
        
        if ($user->role !== 'admin') {
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        $startDate = $request->input('start_date', Carbon::now()->subDays(30)->format('Y-m-d'));
        $endDate = $request->input('end_date', Carbon::now()->format('Y-m-d'));

        $reportData = $this->generateReportData($startDate, $endDate);
        
        // Return only necessary data for charts
        return response()->json([
            'daily_trends' => $reportData['daily_trends'],
            'department_stats' => $reportData['department_stats'],
            'employee_performance' => $reportData['employee_performance']->take(10),
            'shift_distribution' => $reportData['shift_stats']['shift_types'],
            'summary' => $reportData['summary_stats'],
        ]);
    }
}