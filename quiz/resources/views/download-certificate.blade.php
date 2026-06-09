<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>download Certificate</title>
    @vite('resources/css/app.css')
</head>
<body class="bg-slate-50 min-h-screen font-serif flex items-center justify-center p-4 sm:p-8 antialiased">
    
    <!-- Premium Traditional Certificate Canvas -->
    <div class="w-full max-w-4xl relative bg-white border-[16px] border-indigo-950 p-8 sm:p-16 text-center shadow-2xl rounded-sm my-4 overflow-hidden">
        
        <!-- Elegant Outer Thin Intricate Border Filigree Overlay -->
        <div class="absolute inset-2 border-2 border-amber-600/40 pointer-events-none"></div>
        
        <!-- Subdued Security Medallion Background Emblem Badge (Watermark) -->
        <div class="absolute -right-16 -bottom-16 text-slate-100/60 pointer-events-none select-none rotate-12">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-72 h-72" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="0.5">
                <path d="M9 12.75L11.25 15 15 9.75m-3-7.036A11.959 11.959 0 0 1 3.598 6 11.99 11.99 0 0 0 3 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285Z" />
            </svg>
        </div>

        <!-- Header Block Layout Segment -->
        <div class="flex flex-col items-center justify-center gap-4 mb-8">
            <!-- Embellished Vector Seal Icon Badge -->
            <div class="text-amber-600 drop-shadow-sm">
                <svg xmlns="http://www.w3.org/2000/svg" height="64px" viewBox="0 -960 960 960" width="64px" fill="currentColor"><path d="m385-412 36-115-95-74h116l38-119 37 119h117l-95 74 35 115-94-71-95 71ZM244-40v-304q-45-47-64.5-103T160-560q0-136 92-228t228-92q136 0 228 92t92 228q0 57-19.5 113T716-344v304l-236-79-236 79Zm236-260q109 0 184.5-75.5T740-560q0-109-75.5-184.5T480-820q-109 0-184.5 75.5T220-560q0 109 75.5 184.5T480-300ZM304-124l176-55 176 55v-171q-40 29-86 42t-90 13q-44 0-90-13t-86-42v171Zm176-86Z"/></svg>
            </div>
            <h1 class="text-3xl sm:text-5xl font-black uppercase tracking-widest text-indigo-950 font-serif">
                <span>Certificate of Completion</span>
            </h1>
        </div>

        <!-- Core Attestation Statement Context Segment -->
        <p class="text-lg sm:text-xl text-slate-500 font-medium tracking-wide italic max-w-xl mx-auto mb-6">
            This document serves to certify that
        </p>

        
        <div class="max-w-xl mx-auto border-b-2 border-double border-amber-600/60 pb-2 mb-6">
            <h2 class="text-4xl sm:text-5xl font-black text-indigo-900 tracking-tight font-serif drop-shadow-sm">
                {{$data['name']}}
            </h2>
        </div>

        <!-- Intermediate Metric Labeling Blocks -->
        <p class="text-base sm:text-lg text-slate-500 font-medium tracking-wide italic mb-4">
            has successfully completed the premium curriculum evaluation under
        </p>

        <!-- Dynamic Category Subject Title Badge Block -->
        <div class="mb-12">
            <h3 class="text-2xl sm:text-3xl font-extrabold text-amber-700 tracking-wide font-sans bg-amber-50/50 inline-block px-8 py-2.5 rounded-xl border border-amber-100">
                {{$data['quiz']}}
            </h3>
        </div>

        <!-- Authentic Signature/Validation Grid Layout Segment Footer -->
        <div class="mt-12 pt-8 border-t border-slate-100 flex flex-col sm:flex-row items-center justify-between gap-6 max-w-2xl mx-auto">
            <div class="text-center sm:text-left">
                <p class="text-xs font-bold uppercase tracking-widest text-slate-400 font-sans">Date of Issuance</p>
                <p class="text-base font-mono font-bold text-slate-800 mt-1">{{date('y-m-d')}}</p>
            </div>
            
            <!-- Traditional Verification Signature Placeholder Graphic Element -->
            <div class="text-center">
                <div class="font-mono italic text-indigo-600/80 text-lg border-b border-slate-300 px-6 pb-1">
                    MindPulse Team
                </div>
                <p class="text-xs font-bold uppercase tracking-widest text-slate-400 font-sans mt-1">Authorized Seal</p>
            </div>

            <div class="text-center sm:text-right">
                <p class="text-xs font-bold uppercase tracking-widest text-slate-400 font-sans">Credential ID</p>
                <p class="text-sm font-mono font-bold text-indigo-600 mt-1">MP-{{rand(10000,99999)}}</p>
            </div>
        </div>

    </div>
</body>
</html>
