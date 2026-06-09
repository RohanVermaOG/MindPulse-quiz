<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Welcome Page</title>
    @vite('resources/css/app.css')
</head>
<body class="bg-slate-50 min-h-screen font-sans antialiased">
  <x-user-navbar></x-user-navbar> 
  
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 flex flex-col items-center">
    
    <!-- Modern Floating Success Toast Banner -->
    @if(session('message-success'))
    <div class="w-full max-w-xl mb-6 animate-fadeIn">
        <div class="bg-emerald-500 border border-emerald-600 text-white px-5 py-3.5 rounded-2xl shadow-md flex items-center gap-3 text-sm font-semibold">
            <span class="w-2 h-2 rounded-full bg-white animate-pulse"></span>
            <p>{{session('message-success')}}</p>
        </div>
    </div>
    @endif
    
    <!-- Main Hero Header Component Banner -->
    <div class="text-center mb-8">
        <h1 class="text-3xl sm:text-4xl font-extrabold text-slate-900 tracking-tight">Check Your Skills</h1>
        <p class="text-sm sm:text-base text-slate-500 mt-2 font-medium">Search for premium subject trials or browse global fields below</p>
    </div>

    <!-- Search Input Form Container Bar -->
    <div class="w-full max-w-xl mb-12">
      <div class="relative group">
       <form action="search-quiz" method="get">
         <input class="w-full pl-5 pr-12 py-3.5 text-sm bg-white text-slate-900 border border-slate-200 rounded-2xl shadow-sm focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 transition-all font-medium placeholder-slate-400" 
                type="text" name="search" placeholder="Search quiz by name or topic..." />
         <button class="absolute right-3 top-1/2 -translate-y-1/2 p-1.5 text-slate-400 hover:text-indigo-600 hover:bg-indigo-50 rounded-xl transition-all duration-200">
           <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" viewBox="0 -960 960 960" fill="currentColor"><path d="M784-120 532-372q-30 24-69 38t-83 14q-109 0-184.5-75.5T120-580q0-109 75.5-184.5T380-840q109 0 184.5 75.5T640-580q0 44-14 83t-38 69l252 252-56 56ZM380-400q75 0 127.5-52.5T560-580q0-75-52.5-127.5T380-760q-75 0-127.5 52.5T200-580q0 75 52.5 127.5T380-400Z"/></svg>
         </button>
       </form>
      </div>
    </div>

    <!-- Categories Data Table Segment Dashboard Block -->
    <div class="w-full max-w-4xl mb-12">
        <div class="mb-5 flex items-center justify-between">
            <h2 class="text-xl font-extrabold text-slate-900 tracking-tight">Top Categories</h2>
            <span class="px-2.5 py-1 bg-slate-100 border border-slate-200 text-slate-600 text-xs font-bold rounded-lg uppercase tracking-wider">Live Pools</span>
        </div>

        <div class="bg-white rounded-2xl border border-slate-100 shadow-sm overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-slate-50/70 border-b border-slate-100 text-xs font-bold uppercase tracking-wider text-slate-500">
                            <th class="px-6 py-4">Name</th>
                            <th class="px-6 py-4 w-48">Quiz Count</th>
                            <th class="px-6 py-4 text-right w-32">Action</th>
                        </tr>
                    </thead>
                    
                    <tbody class="divide-y divide-slate-100 text-sm text-slate-700 font-medium">
                        @foreach($categories as $key=>$category)
                        <tr class="hover:bg-slate-50/50 transition-colors duration-150 even:bg-slate-50/30">
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="text-slate-900 font-bold bg-indigo-50/50 text-indigo-700 px-3 py-1 rounded-xl border border-indigo-100/40">
                                    {{$category->name}}
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <!-- we get quizzes_count from withCount() function -->
                                <div class="flex items-center gap-1.5 text-slate-600 font-semibold">
                                    <span class="w-1.5 h-1.5 rounded-full bg-indigo-500"></span>
                                    <span>{{$category->quizzes_count}} active sets</span>
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="flex items-center justify-end">
                                    <a class="p-2 text-slate-400 hover:text-indigo-600 hover:bg-indigo-50 rounded-xl transition-all duration-200" 
                                       href="user-quiz-list/{{$category->id}}/{{str_replace(' ','-',$category->name)}}" title="Start Quiz Pool">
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
    </div>

    <!-- Top Quiz Data Table Segment Dashboard Block -->
    <div class="w-full max-w-4xl mb-10">
        <div class="mb-5 flex items-center justify-between">
            <h2 class="text-xl font-extrabold text-slate-900 tracking-tight">Top Quiz</h2>
            <span class="px-2.5 py-1 bg-slate-100 border border-slate-200 text-slate-600 text-xs font-bold rounded-lg uppercase tracking-wider">Trending</span>
        </div>

        <div class="bg-white rounded-2xl border border-slate-100 shadow-sm overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-slate-50/70 border-b border-slate-100 text-xs font-bold uppercase tracking-wider text-slate-500">
                            <th class="px-6 py-4">Quiz Title</th>
                            <th class="px-6 py-4 text-right w-48">Action</th>
                        </tr>
                    </thead>
                    
                    <tbody class="divide-y divide-slate-100 text-sm font-medium text-slate-700">
                        @foreach($quizData as $item)
                        <tr class="hover:bg-slate-50/50 transition-colors duration-150 even:bg-slate-50/30">
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="text-slate-900 font-bold text-base block truncate max-w-[240px] sm:max-w-none">
                                    {{$item->name}}
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-right">
                                <a href="/start-quiz/{{$item->id}}/{{str_replace(' ','-',$item->name)}}" 
                                   class="inline-flex items-center gap-1 px-4 py-2 bg-emerald-500 hover:bg-emerald-600 active:scale-[0.98] text-white font-bold text-xs rounded-xl shadow-sm shadow-emerald-100 transition-all duration-200">
                                    <span>Attempt Quiz</span>
                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor">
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
    </div>

  </div>
</body>
</html>
