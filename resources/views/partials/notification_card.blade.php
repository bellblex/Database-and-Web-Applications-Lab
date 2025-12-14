@props(['notification'])

<li
    class="flex items-start gap-4 rounded-2xl border p-4"
>
    <div class="mt-1 text-xl">
        @if ($notification->title === 'New Coordinator')
            <i class="bi bi-people-fill text-purple-600"></i>
        @else
            <i class="bi bi-bell-fill text-slate-500"></i>
        @endif
    </div>

    <div class="flex-1">
        <p class="font-semibold text-slate-900">
            {{ $notification->title }}
        </p>

        <p class="text-sm text-slate-600">
            {{ $notification->message_ }}
        </p>

        <p class="mt-1 text-xs text-slate-400">
            {{ $notification->created_at->format('M d, Y') }}
        </p>
    </div>

</li>
