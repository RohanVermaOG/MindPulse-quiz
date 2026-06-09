<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Certificate</title>
    @vite('resources/css/app.css')
</head>
<body class="bg-slate-50 min-h-screen font-sans antialiased py-6 sm:py-12">
    
    <!-- Action Controls Navigation Header -->
    <div class="max-w-3xl mx-auto px-4 sm:px-6 mb-6 flex justify-between items-center w-full">
        <a class="flex items-center gap-1.5 px-4 py-2 text-sm font-bold text-slate-600 hover:text-indigo-600 hover:bg-white rounded-xl border border-transparent hover:border-slate-100 shadow-sm transition-all duration-200" href="/">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5 3 12m0 0 7.5-7.5M3 12h18" />
            </svg>
            Back
        </a>
        <a class="flex items-center gap-1.5 px-4 py-2 text-sm font-bold text-white bg-indigo-600 hover:bg-indigo-700 rounded-xl shadow-sm shadow-indigo-100 transition-all duration-200" href="/download-certificate">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75V16.5M16.5 12 12 16.5m0 0L7.5 12m4.5 4.5V3" />
            </svg>
            Download
        </a>
    </div>

    <!-- Elegant Premium Certificate Border Framework Card Box -->
    <div class="max-w-3xl mx-auto px-4 sm:px-6 w-full">
        <div class="relative bg-white border-8 border-double border-indigo-950 rounded-2xl shadow-xl shadow-slate-100 p-6 sm:p-16 text-center overflow-hidden">
            
            <!-- Subtle Watermark Background Decorative Accents -->
            <div class="absolute -right-10 -bottom-10 text-indigo-50/50 pointer-events-none select-none">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-48 h-48" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="0.5">
                    <path d="M4.26 10.174c.433-1.394 1.144-2.671 2.081-3.753.937-1.08 2.085-1.968 3.364-2.603a9.47 9.47 0 0 1 4.223-.974c1.47 0 2.913.333 4.223.974a9.621 9.621 0 0 1 3.364 2.603 10.024 10.024 0 0 1 2.081 3.753c.515 1.455.602 3.013.253 4.516a9.553 9.553 0 0 1-1.306 3.447 9.646 9.646 0 0 1-2.585 2.656c-1.127.75-2.4 1.251-3.731 1.468a10.06 10.06 0 0 1-4.636-.266 9.774 9.774 0 0 1-3.69-1.564 9.626 9.626 0 0 1-2.62-2.793 9.5 9.5 0 0 1-1.157-3.649 10.04 10.04 0 0 1 .253-4.516Z" />
                </svg>
            </div>

            <!-- Header Badge Block -->
            <div class="flex flex-col sm:flex-row items-center justify-center gap-3 text-indigo-950 mb-6">
                <div class="text-indigo-600 bg-indigo-50 p-2.5 rounded-2xl border border-indigo-100/60 shrink-0">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-10 h-10" viewBox="0 -960 960 960" fill="currentColor"><path d="m385-412 36-115-95-74h116l38-119 37 119h117l-95 74 35 115-94-71-95 71ZM244-40v-304q-45-47-64.5-103T160-560q0-136 92-228t228-92q136 0 228 92t92 228q0 57-19.5 113T716-344v304l-236-79-236 79Zm236-260q109 0 184.5-75.5T740-560q0-109-75.5-184.5T480-820q-109 0-184.5 75.5T220-560q0 109 75.5 184.5T480-300ZM304-124l176-55 176 55v-171q-40 29-86 42t-90 13q-44 0-90-13t-86-42v171Zm176-86Z"/></svg>
                </div>
                <h1 class="text-2xl sm:text-4xl font-black uppercase tracking-wider">
                    Certificate of Completion
                </h1>
            </div>
            
            <!-- Standard Subtext Messaging Elements -->
            <p class="text-sm sm:text-base font-medium tracking-wide text-slate-400 uppercase">This is to certify that</p>
            
            <!-- Recipient Dynamic Name Profile Display -->
            <div class="my-6 border-b-2 border-dashed border-slate-200 pb-2 max-w-md mx-auto">
                <h2 class="text-3xl sm:text-4xl font-extrabold text-indigo-600 tracking-tight">
                    {{$data['name']}}
                </h2>
            </div>
            
            <!-- Criteria Body Block Statements -->
            <p class="text-sm sm:text-base font-medium text-slate-500 italic">has successfully completed the premium evaluation domain</p>
            
            <!-- Subject Context Area Dynamic Target Output -->
            <h3 class="text-xl sm:text-2xl font-black text-slate-800 tracking-tight mt-4 mb-8 bg-slate-50 inline-block px-6 py-2 rounded-xl border border-slate-100">
                {{$data['quiz']}}
            </h3>
            
            <!-- Signature Footer Element Blocks -->
            <div class="mt-8 pt-6 border-t border-slate-100 flex flex-col sm:flex-row items-center justify-between gap-4">
                <div class="text-left">
                    <p class="text-xs font-bold uppercase tracking-wider text-slate-400">Date Issued</p>
                    <p class="text-sm font-mono font-bold text-slate-700 mt-0.5">{{date('y-m-d')}}</p>
                </div>
                <div class="text-center sm:text-right">
                    <p class="text-xs font-bold uppercase tracking-wider text-slate-400">Verification ID</p>
                    <p class="text-sm font-mono font-bold text-indigo-600 mt-0.5">MP-{{rand(1000,9999)}}</p>
                </div>
            </div>

        </div>
    </div>
</body>
</html>
