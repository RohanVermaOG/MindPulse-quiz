<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    @vite('resources/css/app.css')
</head>
<body class="bg-slate-50 min-h-screen font-sans antialiased">
    <x-navbar name={{$name}} ></x-navbar>
    
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <!-- Dashboard Header Panel -->
        <div class="mb-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <div>
                <h1 class="text-2xl font-extrabold text-slate-900 tracking-tight">Users Management</h1>
                <p class="text-sm text-slate-500 mt-1">Review and manage registered user accounts.</p>
            </div>
            <!-- Dynamic User Count Counter Badge -->
            <div class="self-start sm:self-auto px-3 py-1 bg-indigo-50 text-indigo-700 text-xs font-bold rounded-full border border-indigo-100">
                Total Records
            </div>
        </div>

        <!-- Desktop & Mobile Modernized Data Container -->
        <div class="bg-white rounded-2xl border border-slate-100 shadow-sm overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <!-- Dynamic Table Headings -->
                    <thead>
                        <tr class="bg-slate-50/70 border-b border-slate-100 text-xs font-bold uppercase tracking-wider text-slate-500">
                            <th class="px-6 py-4">Name</th>
                            <th class="px-6 py-4">Email</th>
                        </tr>
                    </thead>
                    
                    <!-- Table Body Rows -->
                    <tbody class="divide-y divide-slate-100 text-sm text-slate-700 font-medium">
                        @foreach($users as $key=>$user)
                        <tr class="hover:bg-slate-50/50 transition-colors duration-150 even:bg-slate-50/30">
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="flex items-center gap-3">
                                    <!-- Initials Avatar Icon Layout -->
                                    <div class="w-8 h-8 rounded-xl bg-slate-100 text-slate-700 flex items-center justify-center text-xs font-bold uppercase border border-slate-200 shrink-0">
                                        {{ substr($user->name, 0, 2) }}
                                    </div>
                                    <span class="text-slate-900 font-semibold truncate max-w-[180px] sm:max-w-none">{{$user->name}}</span>
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-slate-600 font-normal">
                                <span class="truncate block max-w-[200px] sm:max-w-none">{{$user->email}}</span>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Modernized Pagination Base Block Wrapper -->
        <div class="mt-6 flex justify-center sm:justify-end items-center">
            <div class="w-full sm:w-auto px-2 py-1.5 bg-white border border-slate-100 shadow-sm rounded-xl">
                {{$users->links()}}
            </div>
        </div>
    </div>
</body>
</html>
