<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ str_replace('-',' ', $quizName)}}</title>
    @vite('resources/css/app.css')
</head>
<body class="bg-slate-50 min-h-screen font-sans antialiased">
    <x-user-navbar ></x-user-navbar>
    
    <div class="max-w-3xl mx-auto px-4 sm:px-6 py-12 flex flex-col items-center justify-center">
        
        <!-- Premium Main Card Hub Container -->
        <div class="w-full max-w-xl bg-white border border-slate-100 shadow-xl shadow-slate-100/60 rounded-2xl p-6 sm:p-10 text-center">
            
            <!-- Animated Visual Header Badge -->
            <div class="inline-flex p-3 bg-indigo-50 border border-indigo-100/60 text-indigo-600 rounded-2xl mb-6">
                <svg xmlns="http://w3.org" class="w-8 h-8" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9.879 7.519c1.171-1.025 3.071-1.025 4.242 0 1.172 1.025 1.172 2.687 0 3.712-.203.179-.43.326-.67.442-.745.361-1.45.999-1.45 1.827v.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Zm-9 5.25h.008v.008H12v-.008Z" />
                </svg>
            </div>

            <!-- Quiz Title Presentation -->
            <h1 class="text-2xl sm:text-4xl font-extrabold text-slate-900 tracking-tight capitalize mb-4 leading-tight">
                {{ str_replace('-',' ', $quizName)}}
            </h1>
            
            <!-- Structural Meta Information Trays -->
            <div class="space-y-3 bg-slate-50 border border-slate-100 rounded-2xl p-4 my-6 text-left text-sm font-semibold text-slate-600">
                <div class="flex items-center gap-2.5">
                    <svg xmlns="http://w3.org" class="w-4 h-4 text-indigo-500 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 6.75h12M8.25 12h12m-12 5.25h12M3.75 6.75h.007v.008H3.75V6.75Zm.007 5.25H3.75v.008h.008V12Zm-.008 5.25h.008v.008H3.75v-.008Z" />
                    </svg>
                    <p>Contains <span class="text-slate-900 font-bold">{{$quizCount}} Questions</span> to evaluate your skillset.</p>
                </div>
                <div class="flex items-center gap-2.5">
                    <svg xmlns="http://w3.org" class="w-4 h-4 text-emerald-500 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M16.023 9.348h4.992v-.001M2.985 19.644v-4.992m0 0h4.992m-4.993 0 3.181 3.183a8.25 8.25 0 0 0 13.803-3.7M4.031 9.865a8.25 8.25 0 0 1 13.803-3.7l3.181 3.182m0-4.991v4.99" />
                    </svg>
                    <p>No time limit—attempt at your own comfortable speed.</p>
                </div>
            </div>

            <!-- Encouragement Header Segment -->
            <h3 class="text-xl font-bold text-indigo-600 tracking-wide mb-8 animate-pulse">
                Good Luck! ✨
            </h3>

            <!-- Dynamic Authentication Action Buttons Control Trays -->
            <div class="flex flex-col gap-3 w-full max-w-xs mx-auto">
                @if(session('user'))
                    <a href="/mcq/{{session('firstMCQ')['id'].'/'.$quizName}}" 
                       class="w-full inline-flex items-center justify-center gap-2 px-6 py-3.5 bg-indigo-600 hover:bg-indigo-700 active:scale-[0.98] text-white font-bold text-sm rounded-xl shadow-md shadow-indigo-100 transition-all duration-200">
                        <span>Start Quiz Now</span>
                        <svg xmlns="http://w3.org" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3" />
                        </svg>
                    </a>
                @else
                    <a href="/user-signup-quiz" 
                       class="w-full inline-flex items-center justify-center gap-2 px-6 py-3.5 bg-indigo-600 hover:bg-indigo-700 active:scale-[0.98] text-white font-bold text-sm rounded-xl shadow-md shadow-indigo-100 transition-all duration-200">
                        <svg xmlns="http://w3.org" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M18 7.5v3m0 0v3m0-3h3m-3 0h-3m-2.25-4.125a3.375 3.375 0 1 1-6.75 0 3.375 3.375 0 0 1 6.75 0zM3 19.235v-.11a6.375 6.375 0 0 1 12.75 0v.109A12.318 12.318 0 0 1 9.374 21c-2.331 0-4.512-.645-6.374-1.766z" />
                        </svg>
                        <span>Sign Up to Start Quiz</span>
                    </a>
                    
                    <a href="/user-login-quiz" 
                       class="w-full inline-flex items-center justify-center gap-2 px-6 py-3 text-slate-700 hover:text-indigo-600 bg-slate-50 hover:bg-indigo-50/50 border border-slate-200 hover:border-indigo-100 rounded-xl font-bold text-sm transition-all duration-200">
                        <svg xmlns="http://w3.org" class="w-4 h-4 text-slate-400 group-hover:text-indigo-500" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0 0 13.5 3h-6a2.25 2.25 0 0 0-2.25 2.25v13.5A2.25 2.25 0 0 0 7.5 21h6a2.25 2.25 0 0 0 2.25-2.25V15M12 9l-3 3m0 0 3 3m-3-3h12.75" />
                        </svg>
                        <span>Login to Your Account</span>
                    </a>
                @endif
            </div>

        </div>
    </div>
</body>
</html>
