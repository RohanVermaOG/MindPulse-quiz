<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quiz List Page</title>
    @vite('resources/css/app.css')
</head>
<body class="bg-slate-50 min-h-screen font-sans antialiased">
    <x-navbar  name={{$name}} ></x-navbar>
 
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 flex flex-col items-center">
        
        <!-- Header Sub-Panel Layout Control Block -->
        <div class="w-full max-w-4xl mb-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <span class="px-2.5 py-1 bg-indigo-50 border border-indigo-100 text-indigo-700 text-xs font-bold rounded-lg uppercase tracking-wider">
                    Category Inspection
                </span>
                <h2 class="text-xl sm:text-2xl font-extrabold text-slate-900 tracking-tight mt-1">
                    Category: <span class="text-indigo-600">"{{$category}}"</span>
                </h2>
            </div>
            
            <!-- Modernized Back Action Link Button -->
            <a class="self-start sm:self-auto inline-flex items-center gap-1.5 px-4 py-2 text-sm font-bold text-slate-600 hover:text-indigo-600 bg-white border border-slate-200 hover:border-indigo-100 rounded-xl shadow-sm transition-all duration-200" href="/add-quiz">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5 3 12m0 0 7.5-7.5M3 12h18" />
                </svg>
                Back to Admin
            </a>
        </div>

        <!-- Fully Liquid Data Sheet / Table Stream Container -->
        <div class="w-full max-w-4xl">
            <div class="bg-white rounded-2xl border border-slate-100 shadow-sm overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <!-- Headings Row Segment -->
                        <thead>
                            <tr class="bg-slate-50/70 border-b border-slate-100 text-xs font-bold uppercase tracking-wider text-slate-500">
                                <th class="px-6 py-4">Quiz Title Pool</th>
                                <th class="px-6 py-4 text-right w-32">Action</th>
                            </tr>
                        </thead>
                        
                        <!-- Dynamic Records Database Body Stream -->
                        <tbody class="divide-y divide-slate-100 text-sm font-medium text-slate-700">
                            @foreach($quizData as $item)
                            <tr class="hover:bg-slate-50/50 transition-colors duration-150 even:bg-slate-50/30">
                                <td class="px-6 py-4">
                                    <div class="flex items-center gap-3">
                                        <!-- Custom Initials Avatar Accent Identifier -->
                                        <div class="w-8 h-8 rounded-xl bg-slate-100 text-slate-600 border border-slate-200 flex items-center justify-center text-xs font-bold uppercase shrink-0">
                                            {{ substr($item->name, 0, 2) }}
                                        </div>
                                        <span class="text-slate-900 font-bold text-base truncate max-w-[240px] sm:max-w-none">
                                            {{$item->name}}
                                        </span>
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="flex items-center justify-end">
                                        <a href="/show-quiz/{{$item->id}}/{{$item->name}}" 
                                           class="p-2 text-slate-400 hover:text-indigo-600 hover:bg-indigo-50 rounded-xl transition-all duration-200"
                                           title="Inspect Details">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" viewBox="0 -960 960 960" fill="currentColor"><path d="M480-320q75 0 127.5-52.5T660-500q0-75-52.5-127.5T480-680q-75 0-127.5 52.5T300-500q0 75 52.5 127.5T480-320Zm0-72q-45 0-76.5-31.5T372-500q0-45 31.5-76.5T480-608q45 0 76.5 31.5T588-500q0 45-31.5 76.5T480-392Zm0 192q-146 0-266-81.5T40-500q54-137 174-218.5T480-800q146 0 266 81.5T920-500q-54 137-174 218.5T480-200Zm0-300Zm0 220q113 0 207.5-59.5T832-500q-50-101-144.5-160.5T480-720q-113 0-207.5 59.5T128-500q50 101 144.5 160.5T480-280Z"/></svg>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
            
            <!-- Empty State Helper Protection Template (Failsafe) -->
            @if(count($quizData) === 0)
            <div class="text-center py-12 bg-white rounded-2xl border border-slate-100 shadow-sm mt-4">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-12 h-12 text-slate-300 mx-auto mb-3" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9.879 7.519c1.171-1.025 3.071-1.025 4.242 0 1.172 1.025 1.172 2.687 0 3.712-.203.179-.43.326-.67.442-.745.361-1.45.999-1.45 1.827v.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Zm-9 5.25h.008v.008H12v-.008Z" />
                </svg>
                <h4 class="text-base font-bold text-slate-800">No active sets found</h4>
                <p class="text-sm text-slate-400 mt-1">There are currently no live questionnaires assigned under this domain category.</p>
            </div>
            @endif
        </div>

    </div>
</body>
</html>
