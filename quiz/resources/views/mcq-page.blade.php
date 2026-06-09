<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MCQ Page</title>
    @vite('resources/css/app.css')
</head>
<body class="bg-slate-50 min-h-screen font-sans antialiased">
    <x-user-navbar ></x-user-navbar>
    
    <!-- Modern Floating Success Toast -->
    @if(session('message'))
    <div class="max-w-3xl mx-auto px-4 sm:px-6 mt-6 animate-fadeIn">
        <div class="bg-emerald-500 border border-emerald-600 text-white px-5 py-3.5 rounded-2xl shadow-md flex items-center gap-3 text-sm font-semibold">
            <span class="w-2 h-2 rounded-full bg-white animate-pulse"></span>
            <p>{{'message'}}</p>
        </div>
    </div>
    @endif

    <div class="max-w-3xl mx-auto px-4 sm:px-6 py-8 flex flex-col items-center">
        
        <!-- Quiz Header Dashboard Panel -->
        <div class="text-center mb-8 w-full">
            <span class="px-3 py-1 bg-indigo-50 border border-indigo-100 text-indigo-700 text-xs font-bold rounded-full uppercase tracking-wider">
                Live Quiz Session
            </span>
            <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight mt-3">
                {{$quizName}}
            </h1>
            
            <!-- Progress Status Bar Metadata Blocks -->
            <div class="flex items-center justify-center gap-4 mt-4 text-sm font-bold">
                <div class="flex items-center gap-1.5 text-slate-500 bg-slate-100 border border-slate-200 px-3 py-1.5 rounded-xl">
                    <svg xmlns="http://w3.org" class="w-4 h-4 text-slate-400" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9.879 7.519c1.171-1.025 3.071-1.025 4.242 0 1.172 1.025 1.172 2.687 0 3.712-.203.179-.43.326-.67.442-.745.361-1.45.999-1.45 1.827v.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Zm-9 5.25h.008v.008H12v-.008Z" />
                    </svg>
                    <span>Question No. {{session('currentQuiz')['totalMcq']}}</span>
                </div>
                <div class="flex items-center gap-1.5 text-indigo-600 bg-indigo-50/50 border border-indigo-100 px-3 py-1.5 rounded-xl">
                    <svg xmlns="http://w3.org" class="w-4 h-4 text-indigo-400" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                    </svg>
                    <span>{{session('currentQuiz')['currentMcq']}} of {{session('currentQuiz')['totalMcq']}}</span>
                </div>
            </div>
        </div>

        <!-- Premium Interactive Question Layout Card Box -->
        <div class="w-full max-w-xl bg-white border border-slate-100 shadow-xl shadow-slate-100/70 rounded-2xl p-6 sm:p-8">
            <h3 class="text-slate-900 font-extrabold text-lg sm:text-xl mb-6 leading-snug">
                {{$mcqData['question']}}
            </h3>
            
            <form action="/submit-next/{{$mcqData['id']}}" class="space-y-3.5" method="post">
                @csrf
                <input type="hidden" name="id" value="{{$mcqData['id']}}">
                
                <!-- Option A Card -->
                <label for="option_1" class="group flex items-center gap-3 border border-slate-200 p-4 rounded-xl cursor-pointer hover:bg-slate-50/80 hover:border-indigo-300 transition-all duration-200">
                    <input id="option_1" class="w-4 h-4 text-indigo-600 border-slate-300 focus:ring-indigo-500/20" type="radio" value="a" name="option">
                    <span class="text-slate-700 group-hover:text-slate-900 text-sm sm:text-base font-semibold transition-colors">{{$mcqData['a']}}</span>
                </label>
                
                <!-- Option B Card -->
                <label for="option_2" class="group flex items-center gap-3 border border-slate-200 p-4 rounded-xl cursor-pointer hover:bg-slate-50/80 hover:border-indigo-300 transition-all duration-200">
                    <input id="option_2" class="w-4 h-4 text-indigo-600 border-slate-300 focus:ring-indigo-500/20" type="radio" value="b" name="option">
                    <span class="text-slate-700 group-hover:text-slate-900 text-sm sm:text-base font-semibold transition-colors">{{$mcqData['b']}}</span>
                </label>
                
                <!-- Option C Card -->
                <label for="option_3" class="group flex items-center gap-3 border border-slate-200 p-4 rounded-xl cursor-pointer hover:bg-slate-50/80 hover:border-indigo-300 transition-all duration-200">
                    <input id="option_3" class="w-4 h-4 text-indigo-600 border-slate-300 focus:ring-indigo-500/20" type="radio" value="c" name="option">
                    <span class="text-slate-700 group-hover:text-slate-900 text-sm sm:text-base font-semibold transition-colors">{{$mcqData['c']}}</span>
                </label>
                
                <!-- Option D Card -->
                <label for="option_4" class="group flex items-center gap-3 border border-slate-200 p-4 rounded-xl cursor-pointer hover:bg-slate-50/80 hover:border-indigo-300 transition-all duration-200">
                    <input id="option_4" class="w-4 h-4 text-indigo-600 border-slate-300 focus:ring-indigo-500/20" type="radio" value="d" name="option">
                    <span class="text-slate-700 group-hover:text-slate-900 text-sm sm:text-base font-semibold transition-colors">{{$mcqData['d']}}</span>
                </label>
                
                <!-- Submission Button Operations Control -->
                <button type="submit" class="w-full mt-4 bg-indigo-600 hover:bg-indigo-700 active:scale-[0.99] font-bold text-sm text-white py-3.5 px-4 rounded-xl shadow-md shadow-indigo-100/80 transition-all flex items-center justify-center gap-2">
                    <span>Submit Answer & Next</span>
                    <svg xmlns="http://w3.org" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3" />
                    </svg>
                </button>
            </form>
        </div>
    </div>
</body>
</html>
