<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Categories</title>
    @vite('resources/css/app.css')
</head>
<body class="bg-slate-50 min-h-screen font-sans antialiased">
    <x-navbar  name={{$name}} ></x-navbar>

    <!-- Beautiful Modern Floating Success Toast Banner -->
    @if(session('category'))
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-6 animate-fadeIn">
        <div class="bg-emerald-500 border border-emerald-600 text-white px-5 py-3.5 rounded-2xl shadow-md flex items-center gap-3 text-sm font-semibold">
            <span class="w-2 h-2 rounded-full bg-white animate-pulse"></span>
            <p>{{session('category')}}</p>
        </div>
    </div>
    @endif

    <!-- Responsive Main Grid Container (Stacks on mobile, maps side-by-side on laptop screens) -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 flex flex-col lg:flex-row gap-8 items-start">
        
        <!-- Premium Creation Form Card Component -->
        <div class="bg-white p-6 sm:p-8 rounded-2xl border border-slate-100 shadow-sm w-full lg:max-w-sm shrink-0">
            <h2 class="text-xl font-extrabold text-slate-900 mb-1 tracking-tight">Add Category</h2>
            <p class="text-xs text-slate-400 mb-6">Create a new core topic deck for standard users</p>
            
            <form action="/add-category" method="post" class="space-y-4">
                @csrf
                <div>
                    <input type="text" placeholder="Enter category name" name="category"
                    class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl outline-none transition duration-200 focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 focus:bg-white text-slate-900 placeholder-slate-400 font-medium text-sm">
                    
                    @error('category')
                    <div class="text-rose-500 text-xs font-semibold mt-1.5 flex items-center gap-1" >
                        <span class="w-1.5 h-1.5 rounded-full bg-rose-500"></span>
                        {{$message}}
                    </div>
                    @enderror
                </div>
                <button type="submit" class="w-full bg-indigo-600 hover:bg-indigo-700 active:scale-[0.99] text-white font-bold rounded-xl px-4 py-2.5 shadow-sm shadow-indigo-100 transition-all text-sm" >Add Category</button>
            </form>
        </div>

        <!-- Modernized Data Grid / List Stream Section -->
        <div class="w-full flex-1">
            <div class="mb-5 flex items-center justify-between">
                <div>
                    <h1 class="text-xl font-extrabold text-slate-900 tracking-tight">Category List</h1>
                    <p class="text-xs text-slate-500 mt-0.5">Manage live question categories and view authors</p>
                </div>
                <span class="px-2.5 py-1 bg-slate-100 border border-slate-200 text-slate-600 text-xs font-bold rounded-lg uppercase tracking-wider">Decks</span>
            </div>

            <div class="bg-white rounded-2xl border border-slate-100 shadow-sm overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-slate-50/70 border-b border-slate-100 text-xs font-bold uppercase tracking-wider text-slate-500">
                                <th class="px-6 py-4 w-20">S. No</th>
                                <th class="px-6 py-4">Name</th>
                                <th class="px-6 py-4">Creator</th>
                                <th class="px-6 py-4 text-right">Action</th>
                            </tr>
                        </thead>
                        
                        <tbody class="divide-y divide-slate-100 text-sm text-slate-700 font-medium">
                            @foreach($categories as $category)
                            <tr class="hover:bg-slate-50/50 transition-colors duration-150 even:bg-slate-50/30">
                                <td class="px-6 py-4 whitespace-nowrap font-mono text-slate-400">
                                    #{{$category->id}}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="text-slate-900 font-bold bg-indigo-50/50 text-indigo-700 px-3 py-1 rounded-xl border border-indigo-100/40">
                                        {{$category->name}}
                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-slate-500">
                                    {{$category->creator}}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="flex items-center justify-end gap-2.5">
                                        <!-- Delete Record Operation Control Button -->
                                        <a class="p-2 text-slate-400 hover:text-rose-600 hover:bg-rose-50 rounded-xl transition-all duration-200" 
                                           href="category/delete/{{$category->id}}" title="Delete Domain">
                                            <svg xmlns="http://www.w3.org/2000/svg" height="18px" viewBox="0 -960 960 960" width="18px" fill="currentColor"><path d="M312-144q-29.7 0-50.85-21.15Q240-186.3 240-216v-480h-48v-72h192v-48h192v48h192v72h-48v479.57Q720-186 698.85-165T648-144H312Zm336-552H312v480h336v-480ZM384-288h72v-336h-72v336Zm120 0h72v-336h-72v336ZM312-696v480-480Z"/></svg>
                                        </a>
                                        <!-- View Linked Quizzes Under Category Deck Button -->
                                        <a class="p-2 text-slate-400 hover:text-indigo-600 hover:bg-indigo-50 rounded-xl transition-all duration-200" 
                                           href="quiz-list/{{$category->id}}/{{$category->name}}" title="Open Active Quizzes">
                                            <svg xmlns="http://www.w3.org/2000/svg" height="20px" viewBox="0 -960 960 960" width="20px" fill="currentColor"><path d="M480-320q75 0 127.5-52.5T660-500q0-75-52.5-127.5T480-680q-75 0-127.5 52.5T300-500q0 75 52.5 127.5T480-320Zm0-72q-45 0-76.5-31.5T372-500q0-45 31.5-76.5T480-608q45 0 76.5 31.5T588-500q0 45-31.5 76.5T480-392Zm0 192q-146 0-266-81.5T40-500q54-137 174-218.5T480-800q146 0 266 81.5T920-500q-54 137-174 218.5T480-200Zm0-300Zm0 220q113 0 207.5-59.5T832-500q-50-101-144.5-160.5T480-720q-113 0-207.5 59.5T128-500q50 101 144.5 160.5T480-280Z"/></svg>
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

    </div>
</body>
</html>
