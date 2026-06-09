<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quiz Result</title>
    @vite('resources/css/app.css')
</head>
<body class="bg-slate-50 min-h-screen font-sans antialiased">
  <x-user-navbar></x-user-navbar> 
  
  <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-10 flex flex-col items-center">
    
    <!-- Hero Header Title Banner -->
    <div class="text-center mb-8">
        <h1 class="text-3xl sm:text-4xl font-extrabold text-slate-900 tracking-tight">Quiz Result</h1>
        <p class="text-sm sm:text-base text-slate-500 mt-2 font-medium">Performance summary and detailed breakdown breakdown</p>
    </div>

    <!-- Main Score Card Hub -->
    <div class="w-full max-w-2xl bg-white border border-slate-100 shadow-xl shadow-slate-100/60 rounded-2xl p-6 sm:p-8 text-center mb-8">
        
        <!-- Score Highlights Circle Grid Element -->
        <div class="inline-flex items-center justify-center w-24 h-24 rounded-full bg-indigo-50 border-4 border-white shadow-md shadow-indigo-100/50 mb-4">
            <span class="text-3xl font-black text-indigo-600">{{$correctAnswers}}</span>
            <span class="text-slate-400 text-sm font-semibold ml-0.5">/{{count($resultData)}}</span>
        </div>
        
        <h2 class="text-xl sm:text-2xl font-extrabold text-slate-800 tracking-tight">
            {{$correctAnswers}} out of {{count($resultData)}} Correct
        </h2>
        
        <!-- Premium Action Button Block Wrapper for Earned Certificates -->
        @if($correctAnswers*100/count($resultData)>93)
        <div class="mt-6 pt-6 border-t border-slate-100 flex justify-center">
            <a class="inline-flex items-center gap-2 px-6 py-3 bg-emerald-500 hover:bg-emerald-600 active:scale-[0.99] text-white font-bold text-sm rounded-xl shadow-md shadow-emerald-100 transition-all duration-200" href="/certificate">
                <svg xmlns="http://w3.org" class="w-4 h-4 animate-bounce" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 18.75h-9m9 0a3 3 0 0 1 3 3h-15a3 3 0 0 1 3-3m9 0v-3.375c0-.621-.503-1.125-1.125-1.125h-6.75a1.125 1.125 0 0 0-1.125 1.125v3.375m9 0M9 10.5h.008v.008H9V10.5Zm.008 3.75H9v-.008h.008v.008ZM12 10.5h.008v.008H12V10.5Zm.008 3.75H12v-.008h.008v.008Zm3.374-3.75h.008v.008h-.008V10.5Zm.008 3.75h-.008v-.008h.008v.008Z" />
                </svg>
                Claim & Download Certificate
            </a>
        </div>
        @endif
    </div>

    <!-- Detailed Review Data Table Layout Segment -->
    <div class="w-full max-w-3xl">
        <div class="mb-4 flex items-center justify-between">
            <h3 class="text-lg font-extrabold text-slate-900 tracking-tight">Question Breakdown</h3>
            <span class="px-2.5 py-0.5 bg-slate-100 border border-slate-200 text-slate-500 font-mono text-xs font-bold rounded-md">Log</span>
        </div>

        <div class="bg-white rounded-2xl border border-slate-100 shadow-sm overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-slate-50/70 border-b border-slate-100 text-xs font-bold uppercase tracking-wider text-slate-500">
                            <th class="px-6 py-4 w-20">S. No</th>
                            <th class="px-6 py-4">Question</th>
                            <th class="px-6 py-4 text-right">Result</th>
                        </tr>
                    </thead>
                    
                    <tbody class="divide-y divide-slate-100 text-sm font-medium">
                        @foreach($resultData as $key=>$item)
                        <tr class="hover:bg-slate-50/40 transition-colors duration-150 even:bg-slate-50/20">
                            <td class="px-6 py-4 whitespace-nowrap font-mono text-slate-400">
                                {{ sprintf("%02d", $key+1) }}
                            </td>
                            <td class="px-6 py-4 text-slate-800 font-semibold leading-relaxed">
                                {{$item->question}}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-right">
                                @if($item->is_correct)
                                <span class="inline-flex items-center gap-1 px-2.5 py-1 bg-emerald-50 text-emerald-700 text-xs font-bold rounded-lg border border-emerald-100/70">
                                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                                    Correct
                                </span>
                                @else
                                <span class="inline-flex items-center gap-1 px-2.5 py-1 bg-rose-50 text-rose-700 text-xs font-bold rounded-lg border border-rose-100/70">
                                    <span class="w-1.5 h-1.5 rounded-full bg-rose-500"></span>
                                    Incorrect
                                </span>
                                @endif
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
