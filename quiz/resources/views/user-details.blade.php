<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Details Page</title>
    @vite('resources/css/app.css')
</head>
<body class="bg-slate-50 min-h-screen font-sans antialiased">
  <x-user-navbar></x-user-navbar> 
  
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 flex flex-col items-center">
    
    <!-- Hero Header Title Banner Segment -->
    <div class="text-center mb-8 w-full">
        <span class="px-3 py-1 bg-indigo-50 border border-indigo-100 text-indigo-700 text-xs font-bold rounded-full uppercase tracking-wider">
            User Performance Hub
        </span>
        <h1 class="text-3xl sm:text-4xl font-extrabold text-slate-900 tracking-tight mt-3">Attempted Quizzes</h1>
        <p class="text-sm text-slate-500 mt-1 font-medium">Review your historical activity and current progress records.</p>
    </div>

    <!-- Fully Liquid Data Sheet / Table Stream Container -->
    <div class="w-full max-w-3xl">
        <div class="bg-white rounded-2xl border border-slate-100 shadow-sm overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <!-- Headings Row Segment -->
                    <thead>
                        <tr class="bg-slate-50/70 border-b border-slate-100 text-xs font-bold uppercase tracking-wider text-slate-500">
                            <th class="px-6 py-4 w-20">S. No</th>
                            <th class="px-6 py-4">Quiz Title Pool</th>
                            <th class="px-6 py-4 text-right w-44">Status</th>
                        </tr>
                    </thead>
                    
                    <!-- Dynamic Records Database Body Stream -->
                    <tbody class="divide-y divide-slate-100 text-sm font-medium text-slate-700">
                        @foreach($quizRecord as $key=>$record)
                        <tr class="hover:bg-slate-50/50 transition-colors duration-150 even:bg-slate-50/30">
                            <td class="px-6 py-4 whitespace-nowrap font-mono text-slate-400">
                                {{ sprintf("%02d", $key + 1) }}
                            </td>
                            <td class="px-6 py-4">
                                <span class="text-slate-900 font-bold text-base block truncate max-w-[200px] sm:max-w-none">
                                    {{$record->name}}
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-right">
                                @if($record->status==2)
                                <span class="inline-flex items-center gap-1.5 px-3 py-1 bg-emerald-50 text-emerald-700 text-xs font-bold rounded-xl border border-emerald-100/70">
                                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 animate-pulse"></span>
                                    Completed
                                </span>
                                @else
                                <span class="inline-flex items-center gap-1.5 px-3 py-1 bg-amber-50 text-amber-700 text-xs font-bold rounded-xl border border-amber-100/70">
                                    <span class="w-1.5 h-1.5 rounded-full bg-amber-500"></span>
                                    Not Completed
                                </span>
                                @endif
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Empty State Helper Protection Template (Failsafe) -->
        @if(count($quizRecord) === 0)
        <div class="text-center py-12 bg-white rounded-2xl border border-slate-100 shadow-sm mt-4">
            <svg xmlns="http://w3.org" class="w-12 h-12 text-slate-300 mx-auto mb-3" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.042A8.967 8.967 0 0 0 6 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 0 1 6 18c2.305 0 4.408.867 6 2.292m0-14.25a8.966 8.966 0 0 1 6-2.292c1.052 0 2.062.18 3 .512v14.25A8.987 8.987 0 0 0 18 18c-2.305 0-4.408.867-6 2.292m0-14.25v14.25" />
            </svg>
            <h4 class="text-base font-bold text-slate-800">No attempts logged yet</h4>
            <p class="text-sm text-slate-400 mt-1">Head back to the dashboard to begin your first quiz session challenge.</p>
        </div>
        @endif
    </div>

  </div>
</body>
</html>
