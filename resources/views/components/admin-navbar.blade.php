<header class="bg-white border-b p-4 flex items-center justify-between">
    <div class="font-semibold">Admin Panel</div>
    <div>
        <form method="POST" action="{{ route('logout') }}">@csrf<button class="text-sm text-slate-700">Logout</button></form>
    </div>
</header>
