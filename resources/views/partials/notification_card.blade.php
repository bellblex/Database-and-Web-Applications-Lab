@props(['notification'])

<li class="flex items-start gap-4 rounded-2xl border p-4">
    <div class="mt-1 text-xl">
        <i class="bi bi-bell-fill text-slate-500"></i>
    </div>

    <div class="flex-1">
        <p class="text-sm text-slate-600">
            {{ $notification->message_ }}
        </p>
    </div>
</li>
