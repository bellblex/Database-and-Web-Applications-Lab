@props(['notification'])

<li class="group flex items-start gap-4 rounded-2xl border border-slate-200 bg-white p-4 shadow-sm ">
    
    <div class="flex h-10 w-10 items-center justify-center rounded-full bg-slate-100 text-slate-500">
        <i class="bi bi-bell-fill text-lg"></i>
    </div>

    <div class="flex-1">
        <p class="text-sm text-slate-700 leading-relaxed">
            {!! $notification->message_ !!}
        </p>

        <div class="mt-2 text-xs text-slate-400">
            {{ $notification->created_at?->format('M d, Y') }}
        </div>
    </div>

</li>
