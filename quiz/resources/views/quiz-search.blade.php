<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Search Quiz </title>
    @vite('resources/css/app.css')
</head>
<body class="bg-slate-50 min-h-screen font-sans antialiased">
    <x-user-navbar ></x-user-navbar>
 
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 flex flex-col items-center">
        
        <!-- Search Query Header Panel -->
        <div class="text-center mb-8 w-full">
            <span class="px-3 py-1 bg-indigo-50 border border-indigo-100 text-indigo-700 text-xs font-bold rounded-full uppercase tracking-wider">
                Search Query Filter
            </span>
            <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight mt-3">
                Search Results for: <span class="text-indigo-600">"{{$quiz}}"</span>
            </h2>
            <p class="text-sm text-slate-500 mt-1 font-medium">Explore available evaluation sets matching your search keyword.</p>
        </div>

        <!-- Responsive Search Grid / Data Sheet Container -->
        <div class="w-full max-w-4xl">
            <div class="bg-white rounded-2xl border border-slate-100 shadow-sm overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <!-- Headings Row -->
                        <thead>
                            <tr class="bg-slate-50/70 border-b border-slate-100 text-xs font-bold uppercase tracking-wider text-slate-500">
                                <th class="px-6 py-4">Quiz Name</th>
                                <th class="px-6 py-4 w-40">Questions Available</th>
                                <th class="px-6 py-4 text-right w-40">Action</th>
                            </tr>
                        </thead>
                        
                        <!-- Dynamic Query Row Iterations -->
                        <tbody class="divide-y divide-slate-100 text-sm text-slate-700 font-medium">
                            @foreach($quizData as $item)
                            <tr class="hover:bg-slate-50/50 transition-colors duration-150 even:bg-slate-50/30">
                                <td class="px-6 py-4">
                                    <div class="font-bold text-slate-900 text-base">
                                        {{$item->name}}
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 bg-indigo-50 text-indigo-700 text-xs font-bold rounded-lg border border-indigo-100/50">
                                        <span class="w-1.5 h-1.5 rounded-full bg-indigo-500"></span>
                                        {{$item->mcq_count}} Questions
                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-right">
                                    <a href="/start-quiz/{{$item->id}}/{{str_replace(' ','-',$item->name)}}" 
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
            
            <!-- Empty State Helper Trigger (Blade Fallback Protection) -->
            @if(count($quizData) === 0)
            <div class="text-center py-12 bg-white rounded-2xl border border-slate-100 shadow-sm mt-4">
                <svg xmlns="http://w3.org" class="w-12 h-12 text-slate-300 mx-auto mb-3" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.637 10.637Z" />
                </svg>
                <h4 class="text-base font-bold text-slate-800">No quizzes discovered</h4>
                <p class="text-sm text-slate-400 mt-1">Try optimizing or checking spelling variants for keywords.</p>
            </div>
            @endif
        </div>

    </div>
</body>
</html>
