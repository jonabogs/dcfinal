<!-- resources/views/pdf/report-pdf.blade.php -->
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>SmartShift Management Report</title>
    <style>
        @page { 
            margin: 1.5cm; 
            size: A4;
            @top-center {
                content: "SmartShift Management Report";
                font-size: 9px;
                color: #64748b;
            }
            @bottom-center {
                content: "Page " counter(page) " of " counter(pages);
                font-size: 9px;
                color: #64748b;
            }
        }
        
        body { 
            font-family: 'Helvetica', 'Arial', sans-serif; 
            margin: 0; 
            padding: 0;
            font-size: 11px;
            line-height: 1.4;
            color: #1f2937;
        }
        
        /* Header Styles */
        .header { 
            text-align: center; 
            margin-bottom: 25px; 
            border-bottom: 2px solid #3b82f6; 
            padding-bottom: 15px;
        }
        
        .header h1 { 
            color: #1e40af; 
            margin: 0 0 8px 0; 
            font-size: 22px;
            font-weight: bold;
        }
        
        .header p { 
            margin: 3px 0; 
            color: #6b7280; 
            font-size: 11px;
        }
        
        /* Section Styles */
        .section { 
            margin-bottom: 20px; 
            page-break-inside: avoid;
        }
        
        .section h2 { 
            color: #1e40af; 
            border-bottom: 1.5px solid #e5e7eb; 
            padding-bottom: 4px; 
            margin-bottom: 12px;
            font-size: 16px;
            font-weight: bold;
        }
        
        /* Stats Grid */
        .stats-grid { 
            display: grid; 
            grid-template-columns: repeat(2, 1fr); 
            gap: 12px; 
            margin: 12px 0; 
        }
        
        .stat-card { 
            background: #f8fafc; 
            padding: 12px; 
            border-radius: 6px; 
            border-left: 3px solid #3b82f6; 
            page-break-inside: avoid;
        }
        
        .stat-value { 
            font-size: 20px; 
            font-weight: bold; 
            color: #1e40af; 
            margin-bottom: 4px;
        }
        
        .stat-label { 
            font-size: 10px; 
            color: #6b7280; 
        }
        
        /* Table Styles */
        table { 
            width: 100%; 
            border-collapse: collapse; 
            margin: 12px 0; 
            page-break-inside: avoid;
        }
        
        th, td { 
            padding: 6px 8px; 
            text-align: left; 
            border-bottom: 0.5px solid #e5e7eb; 
            font-size: 10px;
        }
        
        th { 
            background: #f3f4f6; 
            font-weight: 600; 
            color: #374151;
            font-size: 10px;
        }
        
        /* Utility Classes */
        .text-center { text-align: center; }
        .text-right { text-align: right; }
        .font-bold { font-weight: bold; }
        .text-blue { color: #1e40af; }
        .text-gray { color: #6b7280; }
        .text-emerald { color: #059669; }
        .text-amber { color: #d97706; }
        
        .badge {
            display: inline-block;
            padding: 2px 6px;
            border-radius: 12px;
            font-size: 9px;
            font-weight: 600;
        }
        
        .badge-active { background: #d1fae5; color: #065f46; }
        .badge-inactive { background: #f3f4f6; color: #374151; }
        .badge-completed { background: #d1fae5; color: #065f46; }
        .badge-pending { background: #fef3c7; color: #92400e; }
        .badge-cancelled { background: #fee2e2; color: #991b1b; }
        
        /* Footer */
        .footer { 
            margin-top: 30px; 
            text-align: center; 
            color: #6b7280; 
            font-size: 9px; 
            border-top: 0.5px solid #e5e7eb;
            padding-top: 12px;
        }
        
        /* Progress Bar */
        .progress-bar {
            background: #e5e7eb;
            border-radius: 4px;
            height: 6px;
            overflow: hidden;
        }
        
        .progress-fill {
            background: #3b82f6;
            height: 100%;
            border-radius: 4px;
        }
        
        /* Print optimizations */
        @media print {
            body { margin: 0; padding: 0; }
            .section { margin-bottom: 15px; }
            .stats-grid { gap: 8px; }
            .stat-card { padding: 8px; }
            .stat-value { font-size: 16px; }
            th, td { font-size: 9px; padding: 4px 6px; }
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>SmartShift Management Report</h1>
        <p><strong>Report Period:</strong> {{ \Carbon\Carbon::parse($reportData['period']['start_date'])->format('F d, Y') }} - {{ \Carbon\Carbon::parse($reportData['period']['end_date'])->format('F d, Y') }}</p>
        <p><strong>Generated:</strong> {{ \Carbon\Carbon::parse($reportData['generated_at'])->format('F d, Y H:i:s') }}</p>
        <p><strong>Generated by:</strong> {{ $reportData['generated_by'] }} ({{ $reportData['generated_by_email'] }})</p>
        <p><strong>Total Days Analyzed:</strong> {{ $reportData['period']['total_days'] }} days</p>
    </div>

    <!-- Executive Summary -->
    <div class="section">
        <h2>Executive Summary</h2>
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-value">{{ $reportData['employee_stats']['total_employees'] }}</div>
                <div class="stat-label">Total Employees</div>
                <div class="stat-label text-emerald">+{{ $reportData['employee_stats']['active_employees'] }} active</div>
            </div>
            <div class="stat-card">
                <div class="stat-value">{{ $reportData['schedule_stats']['total_schedules'] }}</div>
                <div class="stat-label">Total Schedules</div>
                <div class="stat-label text-emerald">{{ $reportData['schedule_stats']['completed_schedules'] ?? 0 }} completed</div>
            </div>
            <div class="stat-card">
                <div class="stat-value">{{ round($reportData['summary_stats']['employee_attendance_rate'], 1) }}%</div>
                <div class="stat-label">Attendance Rate</div>
                <div class="progress-bar mt-1">
                    <div class="progress-fill" style="width: {{ round($reportData['summary_stats']['employee_attendance_rate'], 1) }}%"></div>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-value">{{ $reportData['summary_stats']['avg_schedules_per_day'] }}</div>
                <div class="stat-label">Avg Schedules/Day</div>
                <div class="stat-label text-gray">Most active: {{ $reportData['summary_stats']['most_active_department'] }}</div>
            </div>
        </div>
    </div>

    <!-- Employee Statistics -->
    <div class="section">
        <h2>Employee Statistics</h2>
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-value">{{ $reportData['employee_stats']['total_employees'] }}</div>
                <div class="stat-label">Total Employees</div>
            </div>
            <div class="stat-card">
                <div class="stat-value">{{ $reportData['employee_stats']['active_employees'] }}</div>
                <div class="stat-label">Active Employees</div>
            </div>
            <div class="stat-card">
                <div class="stat-value">{{ $reportData['employee_stats']['inactive_employees'] }}</div>
                <div class="stat-label">Inactive Employees</div>
            </div>
            <div class="stat-card">
                <div class="stat-value">{{ $reportData['employee_stats']['new_employees_this_period'] }}</div>
                <div class="stat-label">New Employees (This Period)</div>
            </div>
        </div>
    </div>

    <!-- Department Distribution -->
    <div class="section">
        <h2>Department Distribution</h2>
        <table>
            <thead>
                <tr>
                    <th>Department</th>
                    <th class="text-center">Employee Count</th>
                    <th class="text-center">Percentage</th>
                </tr>
            </thead>
            <tbody>
                @php $totalEmployees = $reportData['employee_stats']['total_employees']; @endphp
                @foreach($reportData['department_stats'] as $dept)
                    <tr>
                        <td class="font-bold">{{ $dept->department }}</td>
                        <td class="text-center">{{ $dept->count }}</td>
                        <td class="text-center">
                            {{ $dept->percentage }}%
                            <div class="progress-bar mt-1">
                                <div class="progress-fill" style="width: {{ $dept->percentage }}%; background: #8b5cf6;"></div>
                            </div>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <!-- Shift Statistics -->
    <div class="section">
        <h2>Shift Statistics</h2>
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-value">{{ $reportData['shift_stats']['total_shifts'] }}</div>
                <div class="stat-label">Total Shifts</div>
            </div>
            <div class="stat-card">
                <div class="stat-value">{{ $reportData['shift_stats']['shift_types']->count() }}</div>
                <div class="stat-label">Shift Types</div>
            </div>
        </div>
        
        @if($reportData['shift_stats']['shift_types']->count() > 0)
        <table>
            <thead>
                <tr>
                    <th>Shift Name</th>
                    <th>Time</th>
                    <th class="text-center">Count</th>
                    <th class="text-center">Percentage</th>
                </tr>
            </thead>
            <tbody>
                @php $totalShifts = $reportData['shift_stats']['total_shifts']; @endphp
                @foreach($reportData['shift_stats']['shift_types'] as $shift)
                    <tr>
                        <td class="font-bold">{{ $shift->name }}</td>
                        <td>{{ $shift->start_time }} - {{ $shift->end_time }}</td>
                        <td class="text-center">{{ $shift->count }}</td>
                        <td class="text-center">
                            {{ $totalShifts > 0 ? round(($shift->count / $totalShifts) * 100, 1) : 0 }}%
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
        @endif
    </div>

    <!-- Employee Performance (Top 10) -->
    <div class="section">
        <h2>Employee Performance - Top 10</h2>
        <table>
            <thead>
                <tr>
                    <th>Employee Name</th>
                    <th>Department</th>
                    <th class="text-center">Schedules</th>
                    <th class="text-center">Completed</th>
                    <th class="text-center">Completion Rate</th>
                </tr>
            </thead>
            <tbody>
                @php $displayCount = min(10, $reportData['employee_performance']->count()); @endphp
                @for($i = 0; $i < $displayCount; $i++)
                    @php $employee = $reportData['employee_performance'][$i]; @endphp
                    <tr>
                        <td class="font-bold">{{ $employee['name'] }}</td>
                        <td>{{ $employee['department'] ?? 'N/A' }}</td>
                        <td class="text-center">{{ $employee['total_schedules'] }}</td>
                        <td class="text-center">{{ $employee['completed_schedules'] }}</td>
                        <td class="text-center">
                            <span class="badge badge-completed">{{ $employee['completion_rate'] }}%</span>
                        </td>
                    </tr>
                @endfor
            </tbody>
        </table>
    </div>

    <!-- Daily Schedule Trends -->
    @if($reportData['daily_trends']->count() > 0)
    <div class="section">
        <h2>Daily Schedule Trends</h2>
        <table>
            <thead>
                <tr>
                    <th>Date</th>
                    <th class="text-center">Total</th>
                    <th class="text-center">Completed</th>
                    <th class="text-center">Pending</th>
                    <th class="text-center">Cancelled</th>
                    <th class="text-center">Rate</th>
                </tr>
            </thead>
            <tbody>
                @foreach($reportData['daily_trends'] as $trend)
                    @php
                        $completionRate = $trend->total > 0 ? round(($trend->completed / $trend->total) * 100) : 0;
                    @endphp
                    <tr>
                        <td>{{ \Carbon\Carbon::parse($trend->date)->format('M d, Y') }}</td>
                        <td class="text-center">{{ $trend->total }}</td>
                        <td class="text-center text-emerald">{{ $trend->completed ?? 0 }}</td>
                        <td class="text-center text-amber">{{ $trend->pending ?? 0 }}</td>
                        <td class="text-center">{{ $trend->cancelled ?? 0 }}</td>
                        <td class="text-center">
                            <span class="badge {{ $completionRate >= 80 ? 'badge-completed' : ($completionRate >= 50 ? 'badge-pending' : 'badge-inactive') }}">
                                {{ $completionRate }}%
                            </span>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    @endif

    <!-- Footer -->
    <div class="footer">
        <p><strong>SmartShift Management System</strong> - Confidential Report</p>
        <p>This report contains proprietary information. Handle according to company policy.</p>
        <p>Report ID: {{ uniqid('SR_') }} | Generated: {{ \Carbon\Carbon::now()->format('Y-m-d H:i:s') }}</p>
    </div>
</body>
</html>