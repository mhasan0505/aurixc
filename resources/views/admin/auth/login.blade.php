<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Sign In | Aurixc CMS Portal</title>
    <!-- Favicon -->
    <link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}">
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('favicon-32x32.png') }}">
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('apple-touch-icon.png') }}">
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>body { font-family: 'Plus Jakarta Sans', sans-serif; }</style>
</head>
<body class="bg-slate-950 min-h-screen flex items-center justify-center p-4">

    <div class="max-w-md w-full bg-slate-900 border border-slate-800 rounded-2xl shadow-2xl p-8 space-y-6">
        <div class="text-center space-y-2">
            <div class="flex justify-center mb-3">
                <div class="inline-flex items-center gap-2.5 bg-slate-950 border border-slate-800 px-4 py-2.5 rounded-2xl shadow-lg">
                    <span class="w-8 h-8 rounded-lg bg-[#F1C207] text-slate-950 font-black text-sm flex items-center justify-center">A</span>
                    <span class="font-bold text-white tracking-tight text-lg">AURIXC</span>
                </div>
            </div>
            <span class="text-[10px] uppercase tracking-widest text-slate-400 font-bold block">
                Admin Control Center
            </span>
            <p class="text-xs text-slate-400 pt-1">Please authenticate with administrator credentials.</p>
        </div>

        @if($errors->any())
            <div class="p-3 bg-rose-950/60 border border-rose-500/40 text-rose-300 rounded-lg text-xs">
                {{ $errors->first() }}
            </div>
        @endif

        <form action="{{ route('admin.login.submit') }}" method="POST" class="space-y-4 text-xs">
            @csrf
            <div class="space-y-1">
                <label class="font-semibold text-slate-300">Admin Email</label>
                <input type="email" name="email" required value="{{ old('email') }}" placeholder="admin@aurixc.com"
                       class="w-full bg-slate-800 border border-slate-700 rounded-lg p-2.5 text-slate-200 placeholder-slate-500 focus:outline-none focus:border-slate-400">
            </div>

            <div class="space-y-1">
                <label class="font-semibold text-slate-300">Password</label>
                <input type="password" name="password" required placeholder="••••••••"
                       class="w-full bg-slate-800 border border-slate-700 rounded-lg p-2.5 text-slate-200 placeholder-slate-500 focus:outline-none focus:border-slate-400">
            </div>

            <div class="flex items-center justify-between text-xs text-slate-400 pt-1">
                <label class="flex items-center space-x-2 cursor-pointer">
                    <input type="checkbox" name="remember" class="rounded bg-slate-800 border-slate-700 text-amber-500 focus:ring-0">
                    <span>Remember session</span>
                </label>
            </div>

            <button type="submit" class="w-full bg-[#F1C207] hover:bg-[#dfb204] text-slate-950 font-black py-3 rounded-lg uppercase tracking-wider text-xs shadow-lg transition">
                Sign In To CMS
            </button>
        </form>

        <div class="border-t border-slate-800 pt-4 text-center text-[11px] text-slate-500">
            <a href="{{ route('home') }}" class="hover:text-[#F1C207] transition">&larr; Return to Storefront</a>
        </div>
    </div>

</body>
</html>
