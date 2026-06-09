<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Login</title>
    @vite('resources/css/app.css')
</head>
<body class="bg-slate-50 min-h-screen font-sans antialiased">
<div>
    
    <div class="bg-slate-50 flex flex-col items-center justify-center min-h-screen p-4 sm:p-6">
        
        <!-- Modern Floating Session Error Toast Banner -->
        @if(session('message-error'))
        <div class="w-full max-w-sm mb-4 animate-fadeIn">
            <div class="bg-rose-500 border border-rose-600 text-white px-4 py-3.5 rounded-xl shadow-md flex items-center gap-2.5 text-sm font-semibold">
                <svg xmlns="http://w3.org" class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 1 1-18 0 9 9 0 0 1 18 0Zm-9 3.75h.008v.008H12v-.008Z" />
                </svg>
                <p>Wrong password or email</p>
            </div>
        </div>
        @endif
       
        <!-- Premium Form Card Container Block -->
        <div class="bg-white p-6 sm:p-8 rounded-2xl border border-slate-100 shadow-xl shadow-slate-100/40 w-full max-w-sm">
            
            <!-- Animated Shield Icon Brand Badge -->
            <div class="flex justify-center mb-4">
                <div class="w-12 h-12 rounded-xl bg-indigo-50 flex items-center justify-center border border-indigo-100/50 text-indigo-600">
                    <svg xmlns="http://w3.org" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 1 0-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 0 0 2.25-2.25v-6.75a2.25 2.25 0 0 0-2.25-2.25H6.75a2.25 2.25 0 0 0-2.25 2.25v6.75a2.25 2.25 0 0 0 2.25 2.25Z" />
                    </svg>
                </div>
            </div>

            <!-- Typography Heading Layout -->
            <h2 class="text-2xl font-extrabold text-center text-slate-900 tracking-tight mb-1">User Login</h2>
            <p class="text-xs sm:text-sm text-center text-slate-400 mb-6 font-medium">Sign in to check your skills and take active quizzes.</p>
            
            <!-- Core Interactive Login Form -->
            <form action="/user-login" method="post" class="space-y-4">
                @csrf
            
                <!-- Email Address Input Element Layout -->
                <div class="space-y-1.5">
                    <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider">User Email</label>
                    <div class="relative">
                        <span class="absolute left-3 top-1/2 -translate-y-1/2 text-slate-400">
                            <svg xmlns="http://w3.org" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M21.75 6.75v10.5a2.25 2.25 0 0 1-2.25 2.25h-15a2.25 2.25 0 0 1-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0 0 19.5 4.5h-15a2.25 2.25 0 0 0-2.25 2.25m19.5 0v.243a2.25 2.25 0 0 1-1.07 1.916l-7.5 4.615a2.25 2.25 0 0 1-2.36 0L3.32 8.91a2.25 2.25 0 0 1-1.07-1.916V6.75" />
                            </svg>
                        </span>
                        <input type="email" placeholder="Enter User email" name="email" required
                            class="w-full pl-9 pr-4 py-2.5 text-sm bg-slate-50 border border-slate-200 rounded-xl outline-none transition duration-200 focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 focus:bg-white text-slate-900 placeholder-slate-400 font-medium">
                    </div>
                    @error('email')
                    <div class="text-rose-500 text-xs font-semibold mt-1.5 flex items-center gap-1.5 animate-fadeIn">
                        <svg xmlns="http://w3.org" class="w-3.5 h-3.5 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m0-10.036A11.959 11.959 0 0 1 3.598 6 11.99 11.99 0 0 0 3 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285Z" />
                        </svg>
                        <p>{{$message}}</p>
                    </div>
                    @enderror
                </div>

                <!-- Password Input Element Layout -->
                <div class="space-y-1.5">
                    <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider">Password</label>
                    <div class="relative">
                        <span class="absolute left-3 top-1/2 -translate-y-1/2 text-slate-400">
                            <svg xmlns="http://w3.org" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 1 0-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 0 0 2.25-2.25v-6.75a2.25 2.25 0 0 0-2.25-2.25H6.75a2.25 2.25 0 0 0-2.25 2.25v6.75a2.25 2.25 0 0 0 2.25 2.25Z" />
                            </svg>
                        </span>
                        <input type="password" placeholder="Enter User password" name="password" required
                            class="w-full pl-9 pr-4 py-2.5 text-sm bg-slate-50 border border-slate-200 rounded-xl outline-none transition duration-200 focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 focus:bg-white text-slate-900 placeholder-slate-400 font-medium">
                    </div>
                    @error('password')
                    <div class="text-rose-500 text-xs font-semibold mt-1.5 flex items-center gap-1.5 animate-fadeIn">
                        <svg xmlns="http://w3.org" class="w-3.5 h-3.5 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m0-10.036A11.959 11.959 0 0 1 3.598 6 11.99 11.99 0 0 0 3 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285Z" />
                        </svg>
                        <p>{{$message}}</p>
                    </div>
                    @enderror
                </div>

                <!-- Primary Submit Trigger Operation Control -->
                <button type="submit" class="w-full mt-2 bg-indigo-600 hover:bg-indigo-700 active:scale-[0.98] text-white font-bold text-sm py-2.5 px-4 rounded-xl shadow-md shadow-indigo-100/80 transition-all duration-200 flex items-center justify-center gap-2">
                    <span>Login</span>
                    <svg xmlns="http://w3.org" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0 0 13.5 3h-6a2.25 2.25 0 0 0-2.25 2.25v13.5A2.25 2.25 0 0 0 7.5 21h6a2.25 2.25 0 0 0 2.25-2.25V15M12 9l-3 3m0 0 3 3m-3-3h12.75" />
                    </svg>
                </button>
                
                <!-- Auxiliary Redirection Navigation Anchor -->
                <div class="text-center pt-2">
                    <a href="user-forgot-password" class="text-xs font-bold text-indigo-600 hover:text-indigo-700 hover:underline transition-all">Forgot Password?</a>
                </div>
            </form>
        </div>
    </div>
 </div>
</body>
</html>
