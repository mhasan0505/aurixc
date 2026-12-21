@if(session('success'))
    <div {{ $attributes->merge(['class' => 'bg-emerald-50 text-emerald-800 border-b border-emerald-200 px-4 py-3 text-center text-sm']) }}>
        <div class="max-w-7xl mx-auto flex items-center justify-center space-x-2">
            <svg class="w-5 h-5 text-emerald-600 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path></svg>
            <span class="font-medium">{{ session('success') }}</span>
        </div>
    </div>
@endif

@if(session('error'))
    <div {{ $attributes->merge(['class' => 'bg-rose-50 text-rose-800 border-b border-rose-200 px-4 py-3 text-center text-sm']) }}>
        <div class="max-w-7xl mx-auto flex items-center justify-center space-x-2">
            <svg class="w-5 h-5 text-rose-600 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"></path></svg>
            <span class="font-medium">{{ session('error') }}</span>
        </div>
    </div>
@endif

@if(session('info'))
    <div {{ $attributes->merge(['class' => 'bg-blue-50 text-blue-800 border-b border-blue-200 px-4 py-3 text-center text-sm']) }}>
        <div class="max-w-7xl mx-auto flex items-center justify-center space-x-2">
            <svg class="w-5 h-5 text-blue-600 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"></path></svg>
            <span class="font-medium">{{ session('info') }}</span>
        </div>
    </div>
@endif
