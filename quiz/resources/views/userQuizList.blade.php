<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Category : {{str_replace('-',' ', $category)}}</title>
    @vite('resources/css/app.css')
</head>
<body class="bg-slate-50 min-h-screen font-sans antialiased">
    <x-user-navbar ></x-user-navbar>
 
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 flex flex-col items-center">
        
        <!-- Category Title Sub-Header Panel -->
        <div class="text-center mb-8 w-full">
            <span class="px-3 py-1 bg-indigo-50 border border-indigo-100 text-indigo-700 text-xs font-bold rounded-full uppercase tracking-wider">
                Category Domain Explorer
            </span>
            <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight mt-3">
                Category: <span class="text-indigo-600 capitalize">"{{str_replace('-',' ', $category)}}"</span>
            </h2>
            <p class="text-sm text-slate-500 mt-1 font-medium">Select an active evaluation set below to gauge your core competence.</p>
        </div>

        <!-- Fully Liquid Data Sheet / Table Stream Container -->
        <div class="w-full max-w-4xl">
            <div class="bg-white rounded-2xl border border-slate-100 shadow-sm overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <!-- Headings Row Segment -->
                        <thead>
                            <tr class="bg-slate-50/70 border-b border-slate-100 text-xs font-bold uppercase tracking-wider text-slate-500">
                                <th class="px-6 py-4">Quiz Name Title</th>
                                <th class="px-6 py-4 w-44">Total Questions</th>
                                <th class="px-6 py-4 text-right w-40">Action</th>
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
                                        <span class="text-slate-900 font-bold text-base truncate max-w-[180px] sm:max-w-none">
                                            {{$item->name}}
                                        </span>
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 bg-indigo-50 text-indigo-700 text-xs font-bold rounded-lg border border-indigo-100/50">
                                        <span class="w-1.5 h-1.5 rounded-full bg-indigo-500"></span>
                                        {{$item->mcq_count}} Items
                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-right">
                                    <a href="/start-quiz/{{$item->id}}/{{str_replace(' ','-', $item->name)}}" 
                                       class="inline-flex items-center gap-1 px-4 py-2 bg-emerald-500 hover:bg-emerald-600 active:scale-[0.98] text-white font-bold text-xs rounded-xl shadow-sm shadow-emerald-100 transition-all duration-200">
                                        <span>Attempt Quiz</span>
                                        <svg xmlns="http://w3.org" class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3" />
                                        </svg>
                                    </a>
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
                <svg xmlns="http://w3.org" class="w-12 h-12 text-slate-300 mx-auto mb-3" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9.879 7.519c1.171-1.025 3.071-1.025 4.242 0 1.172 1.025 1.172 2.687 0 3.712-.203.179-.43.326-.67.442-.745.361-1.45.999-1.45 1.827v.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Zm-9 5.25h.008v.008H12v-.008Z" />
                </svg>
                <h4 class="text-base font-bold text-slate-800">No active sets available</h4>
                <p class="text-sm text-slate-400 mt-1">There are currently no questionnaire pools assigned under this specific category domain.</p>
            </div>
            @endif
        </div>

    </div>
</body>
</html>
