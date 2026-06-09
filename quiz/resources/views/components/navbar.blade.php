<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Navbar</title>
    @vite('resources/css/app.css')
</head>
<body class="bg-slate-50">
<nav class="sticky top-0 z-50 bg-white/80 backdrop-blur-md border-b border-slate-100 px-4 sm:px-6 py-3.5">
  <div class="max-w-7xl mx-auto flex flex-col md:flex-row justify-between items-center gap-4 md:gap-0">
    <!-- Logo / Brand -->
    <div class="text-xl font-extrabold tracking-tight text-slate-900 hover:text-indigo-600 transition-colors duration-200 cursor-pointer">
      Mind<span class="text-indigo-600">Pulse</span>
    </div>

    <!-- Navigation Links (Responsive Flex Layout) -->
    <div class="flex flex-wrap items-center justify-center gap-1 sm:space-x-1 text-xs sm:text-sm font-semibold">
      <a class="px-3 py-2 text-slate-600 hover:text-indigo-600 hover:bg-slate-50 rounded-xl transition-all duration-200" href="/admin-dashboard">Dashboard</a>
      <a class="px-3 py-2 text-slate-600 hover:text-indigo-600 hover:bg-slate-50 rounded-xl transition-all duration-200" href="/admin-categories">Categories</a>
      <a class="px-3 py-2 text-slate-600 hover:text-indigo-600 hover:bg-slate-50 rounded-xl transition-all duration-200" href="/add-quiz">Quiz</a>
      
      <!-- User Greeting (Styled as a subtle divider/text) -->
      <span class="hidden sm:inline px-2 py-2 text-slate-200 font-normal">|</span>
      <span class="px-3 py-2 text-slate-700 font-bold bg-slate-50 border border-slate-100 rounded-xl max-w-37.5 truncate">Welcome, {{$name}}</span>
      
      <!-- Logout Button (Styled for clear action) -->
      <a class="ml-1 sm:ml-2 px-3.5 py-2 text-rose-600 hover:text-rose-700 hover:bg-rose-50 rounded-xl font-bold transition-all duration-200" href="/logout">Logout</a>
    </div>
  </div>
</nav>
</body>
</html>
