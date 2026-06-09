<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add Quiz Page</title>
    @vite('resources/css/app.css')
</head>
<body class="bg-gray-100 min-h-screen antialiased">

    <x-navbar name="{{ $name }}" />

    <div class="flex flex-col items-center px-4 py-8">
        <div class="bg-white border border-gray-100 rounded-2xl p-8 w-full max-w-md">

            @if(!session('quizDetails'))

                {{-- Icon --}}
                <div class="flex justify-center mb-5">
                    <div class="w-11 h-11 rounded-xl bg-blue-50 flex items-center justify-center">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-blue-600" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 0 0-3.375-3.375h-1.5A1.125 1.125 0 0 1 13.5 7.125v-1.5a3.375 3.375 0 0 0-3.375-3.375H8.25m3.75 9v6m3-3H9m1.5-12H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 0 0-9-9Z" />
                        </svg>
                    </div>
                </div>

                <h2 class="text-lg font-semibold text-gray-900 text-center mb-1">Create a quiz</h2>
                <p class="text-xs text-gray-400 text-center mb-6">Fill in the details to get started</p>

                <form action="/add-quiz" method="get" class="space-y-4">
                    <div class="space-y-1.5">
                        <label class="block text-xs font-medium text-gray-400 uppercase tracking-wide">Quiz name</label>
                        <div class="relative">
                            <span class="absolute left-3 top-1/2 -translate-y-1/2 text-gray-400">
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L6.832 19.82a4.5 4.5 0 0 1-1.897 1.13l-2.685.8.8-2.685a4.5 4.5 0 0 1 1.13-1.897L16.863 4.487Zm0 0L19.5 7.125" />
                                </svg>
                            </span>
                            <input type="text" name="quizname" placeholder="e.g. General Knowledge 2025" required
                                class="w-full pl-9 pr-3 py-2.5 text-sm bg-gray-50 border border-gray-200 rounded-xl outline-none transition focus:border-blue-400 focus:bg-white text-gray-900 placeholder-gray-400">
                        </div>
                    </div>

                    <div class="space-y-1.5">
                        <label class="block text-xs font-medium text-gray-400 uppercase tracking-wide">Category</label>
                        <div class="relative">
                            <span class="absolute left-3 top-1/2 -translate-y-1/2 text-gray-400">
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9.568 3H5.25A2.25 2.25 0 0 0 3 5.25v4.318c0 .597.237 1.17.659 1.591l9.581 9.581c.699.699 1.78.872 2.607.33a18.095 18.095 0 0 0 5.223-5.223c.542-.827.369-1.908-.33-2.607L11.16 3.66A2.25 2.25 0 0 0 9.568 3Z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 6h.008v.008H6V6Z" />
                                </svg>
                            </span>
                            <!-- field name is (id_category) -->
                            <select name="category_id"
                                class="w-full pl-9 pr-8 py-2.5 text-sm bg-gray-50 border border-gray-200 rounded-xl outline-none transition focus:border-blue-400 focus:bg-white text-gray-900 appearance-none">
                                @foreach($categories as $category)
                                <!-- value is (id) and actual value is (name of category that will be displayed) -->
                                    <option value="{{ $category->id }}">{{ $category->name }}</option>
                                @endforeach
                            </select>
                            <span class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-400 pointer-events-none">
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="m19.5 8.25-7.5 7.5-7.5-7.5" />
                                </svg>
                            </span>
                        </div>
                    </div>

                    <button type="submit"
                        class="w-full mt-2 bg-blue-600 hover:bg-blue-700 active:scale-[0.98] text-white font-medium text-sm py-2.5 px-4 rounded-xl transition-all flex items-center justify-center gap-2">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3" />
                        </svg>
                        Create quiz
                    </button>
                </form>

            @else

                {{-- Quiz meta bar --}}
                <div class="flex items-center justify-between bg-gray-50 border border-gray-100 rounded-xl px-4 py-3 mb-6">
                    <div>
                        <p class="text-sm font-medium text-gray-800">{{ session('quizDetails')['name'] }}</p>
                                                                              <!-- checks singular and plural automatically of totalMCQs and changes question to questions -->
                        <p class="text-xs text-gray-400 mt-0.5">{{ $totalMCQs }} {{ Str::plural('question', $totalMCQs) }} added</p>
                    </div>
                    @if($totalMCQs > 0)
                        <a href="show-quiz/{{ session('quizDetails')['id'] }}"
                            class="text-xs text-blue-500 hover:text-blue-600 flex items-center gap-1 transition-colors">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 0 1 0-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.964-7.178Z" />
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                            </svg>
                            View MCQs
                        </a>
                    @endif
                </div>

                <h2 class="text-lg font-semibold text-gray-900 text-center mb-5">Add a question</h2>

                <form action="add-mcq" method="post" class="space-y-4">
                    @csrf

                    {{-- Question --}}
                    <div class="space-y-1.5">
                        <label class="block text-xs font-medium text-gray-400 uppercase tracking-wide">Question</label>
                        <div class="relative">
                            <span class="absolute left-3 top-3 text-gray-400">
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9.879 7.519c1.171-1.025 3.071-1.025 4.242 0 1.172 1.025 1.172 2.687 0 3.712-.203.179-.43.326-.67.442-.745.361-1.45.999-1.45 1.827v.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Zm-9 5.25h.008v.008H12v-.008Z" />
                                </svg>
                            </span>
                            <textarea name="question" rows="3" placeholder="Type your question here…"
                                class="w-full pl-9 pr-3 py-2.5 text-sm bg-gray-50 border border-gray-200 rounded-xl outline-none transition focus:border-blue-400 focus:bg-white text-gray-900 placeholder-gray-400 resize-none"></textarea>
                        </div>
                        @error('question')
                            <p class="text-xs text-red-500 flex items-center gap-1">
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 1 1-18 0 9 9 0 0 1 18 0Zm-9 3.75h.008v.008H12v-.008Z" /></svg>
                                {{ $message }}
                            </p>
                        @enderror
                    </div>

                    {{-- Options grid --}}
                    <div class="space-y-1.5">
                        <label class="block text-xs font-medium text-gray-400 uppercase tracking-wide">Answer options</label>
                        <div class="grid grid-cols-2 gap-2.5">
                            @foreach(['a' => 'A', 'b' => 'B', 'c' => 'C', 'd' => 'D'] as $key => $label)
                                <div class="space-y-1">
                                    <div class="relative">
                                        <span class="absolute left-2.5 top-1/2 -translate-y-1/2 w-5 h-5 rounded-full bg-blue-50 text-blue-600 text-xs font-medium flex items-center justify-center">
                                            {{ $label }}
                                        </span>
                                        <input type="text" name="{{ $key }}" placeholder="Option {{ $label }}"
                                            class="w-full pl-9 pr-3 py-2.5 text-sm bg-gray-50 border border-gray-200 rounded-xl outline-none transition focus:border-blue-400 focus:bg-white text-gray-900 placeholder-gray-400">
                                    </div>
                                    @error($key)
                                        <p class="text-xs text-red-500 flex items-center gap-1">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 1 1-18 0 9 9 0 0 1 18 0Zm-9 3.75h.008v.008H12v-.008Z" /></svg>
                                            {{ $message }}
                                        </p>
                                    @enderror
                                </div>
                            @endforeach
                        </div>
                    </div>

                    {{-- Correct answer --}}
                    <div class="space-y-1.5">
                        <label class="block text-xs font-medium text-gray-400 uppercase tracking-wide">Correct answer</label>
                        <div class="relative">
                            <span class="absolute left-3 top-1/2 -translate-y-1/2 text-green-500">
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                                </svg>
                            </span>
                            <select name="correct_ans"
                                class="w-full pl-9 pr-8 py-2.5 text-sm bg-gray-50 border border-gray-200 rounded-xl outline-none transition focus:border-blue-400 focus:bg-white text-gray-900 appearance-none">
                                <option value="">Select correct option</option>
                                <option value="a">A</option>
                                <option value="b">B</option>
                                <option value="c">C</option>
                                <option value="d">D</option>
                            </select>
                            <span class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-400 pointer-events-none">
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="m19.5 8.25-7.5 7.5-7.5-7.5" /></svg>
                            </span>
                        </div>
                        @error('correct_ans')
                            <p class="text-xs text-red-500 flex items-center gap-1">
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 1 1-18 0 9 9 0 0 1 18 0Zm-9 3.75h.008v.008H12v-.008Z" /></svg>
                                {{ $message }}
                            </p>
                        @enderror
                    </div>

                    {{-- Action buttons --}}
                    <div class="flex flex-col gap-2.5 pt-1">
                        <button type="submit" name="submit" value="add-more"
                            class="w-full bg-blue-600 hover:bg-blue-700 active:scale-[0.98] text-white font-medium text-sm py-2.5 px-4 rounded-xl transition-all flex items-center justify-center gap-2">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" /></svg>
                            Add more
                        </button>
                        <button type="submit" name="submit" value="done"
                            class="w-full bg-green-600 hover:bg-green-700 active:scale-[0.98] text-white font-medium text-sm py-2.5 px-4 rounded-xl transition-all flex items-center justify-center gap-2">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5" /></svg>
                            Add and submit
                        </button>

                        <div class="border-t border-gray-100 pt-2">
                            <a href="/end-quiz"
                                class="w-full bg-red-50 hover:bg-red-100 text-red-600 border border-red-100 font-medium text-sm py-2.5 px-4 rounded-xl transition-all flex items-center justify-center gap-2 active:scale-[0.98]">
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M3 3v1.5M3 21v-6m0 0 2.77-.693a9 9 0 0 1 6.208.682l.108.054a9 9 0 0 0 6.086.71l3.114-.732a48.524 48.524 0 0 1-.005-10.499l-3.11.732a9 9 0 0 1-6.085-.711l-.108-.054a9 9 0 0 0-6.208-.682L3 4.5M3 15V4.5" /></svg>
                                Finish quiz
                            </a>
                        </div>
                    </div>

                </form>
            @endif
        </div>
    </div>

</body>
</html>