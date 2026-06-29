<!-- Global Header -->
<header class="sticky top-0 z-30 flex justify-between items-center w-full px-6 h-16 dark:bg-[#070913]/30 backdrop-blur-xl border-b border-slate-400 dark:border-white/10 shrink-0">
    <div class="flex items-center gap-4">
        <button class="md:hidden  hover:bg-white/10 p-2 rounded-xl transition-colors outline-none cursor-pointer">
            <i data-lucide="menu" class="h-5 w-5 text-slate-700 dark:text-slate-100"></i>
        </button>
        <span class="text-lg font-bold text-slate-700 dark:text-slate-100 md:hidden">Marc0 ERP</span>

        <!-- Global Search Bar -->
        <div class="hidden md:flex items-center dark:bg-white/5 border border-black/20 dark:border-white/10 focus-within:border-indigo-400 focus-within:ring-2 focus-within:ring-indigo-950/45 rounded-xl px-3 py-1.5 transition-all w-80">
            <i data-lucide="search" class="h-4 w-4 text-slate-600 dark:text-slate-400 mr-2 shrink-0"></i>
            <input type="text" placeholder="Pesquisar..." class="bg-transparent border-none text-slate-600 dark:text-slate-200 text-xs  dark:placeholder-slate-400 placeholder-slate-600 outline-none w-full">
        </div>
    </div>

    <div class="flex items-center gap-3">
        <button class="w-9 h-9 flex items-center justify-center rounded-xl text-slate-600 hover:bg-white/10 hover:text-slate-400 border border-black/20 dark:border-white/5 transition-colors relative">
            <i data-lucide="bell" class="h-4.5 w-4.5"></i>
            <span class="absolute top-2.5 right-2.5 w-1.5 h-1.5 bg-rose-500 rounded-full"></span>
        </button>
        <button class="w-9 h-9 flex items-center justify-center rounded-xl text-slate-600 hover:bg-white/10 hover:text-slate-400 border border-black/20 dark:border-white/5 transition-colors">
            <i data-lucide="settings" class="h-4.5 w-4.5"></i>
        </button>

        <div class="w-px h-5 bg-white/10 mx-1 hidden sm:block"></div>

        <div class="flex items-center gap-2 pl-1">
            <div class="w-8 h-8 rounded-xl bg-linear-to-tr from-indigo-500 to-purple-600 flex items-center justify-center border border-white/20 shrink-0 text-[10px] font-bold ">
                {{ substr(auth()->user()->name, 0, 2) }}
            </div>
            <div class="hidden lg:flex flex-col text-left">
                <span class="text-xs font-semibold text-slate-700 dark:text-slate-200  leading-tight">{{ auth()->user()->name }}</span>
                <span class="text-[10px] text-slate-500 dark:text-slate-400 font-mono">ID: {{ auth()->user()->id }}</span>
            </div>
        </div>
    </div>
</header>
