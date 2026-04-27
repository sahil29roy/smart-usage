@extends('layout')

@section('header', 'System Alerts')

@section('content')
<div class="bg-card border border-border rounded-xl shadow-sm p-6 text-foreground transition-colors">
    <div class="mb-6 flex justify-between items-center">
        <div>
            <h3 class="text-xl font-bold tracking-tight">High Usage Warnings</h3>
            <p class="text-sm text-muted-foreground mt-1">Alerts triggered for records exceeding 100 units of consumption.</p>
        </div>
        <span class="bg-destructive/10 text-destructive text-xs font-bold px-3 py-1 rounded-full uppercase border border-destructive/20">
            {{ $highUsages->count() }} Alert(s)
        </span>
    </div>

    @forelse($highUsages as $alert)
        @php
            $isCritical = $alert->usage > 200;
            $bgClass = $isCritical ? 'bg-destructive/10' : 'bg-yellow-50 dark:bg-yellow-900/20';
            $borderClass = $isCritical ? 'border-l-destructive border-destructive/20' : 'border-l-yellow-500 border-yellow-200 dark:border-yellow-800';
            $textClass = $isCritical ? 'text-destructive' : 'text-yellow-600 dark:text-yellow-400';
            $icon = $isCritical ? 'fa-triangle-exclamation' : 'fa-circle-exclamation';
        @endphp
        <div class="{{ $bgClass }} border-l-4 {{ $borderClass }} p-4 mb-4 rounded-md shadow-sm border transition-colors">
            <div class="flex items-start">
                <div class="flex-shrink-0">
                    <i class="fa-solid {{ $icon }} {{ $textClass }} text-2xl mt-1"></i>
                </div>
                <div class="ml-4 flex-1">
                    <div class="flex justify-between items-top">
                        <h4 class="text-lg font-bold {{ $textClass }}">
                            High {{ ucfirst($alert->type) }} {{ $isCritical ? 'Critical' : 'Warning' }}
                        </h4>
                        <span class="text-xs text-muted-foreground font-medium">{{ $alert->created_at->diffForHumans() }}</span>
                    </div>
                    <p class="text-foreground mt-1 text-sm">
                        Device <strong class="text-foreground">{{ $alert->device }}</strong> logged an unusually high consumption of 
                        <span class="font-bold underline {{ $textClass }}">{{ number_format($alert->usage, 2) }} {{ $alert->type == 'water' ? 'L' : 'kWh' }}</span>.
                    </p>
                    <p class="text-xs text-muted-foreground mt-2">
                        Recorded on {{ $alert->created_at->format('M d, Y h:i A') }}
                    </p>
                </div>
            </div>
        </div>
    @empty
        <div class="text-center py-16 flex flex-col items-center">
            <div class="inline-flex items-center justify-center p-4 rounded-full bg-secondary/10 text-secondary mb-4 border border-secondary/20">
                <i class="fa-solid fa-check text-4xl w-10 text-center"></i>
            </div>
            <h3 class="text-xl font-bold">All Clear!</h3>
            <p class="text-muted-foreground mt-2">No abnormal usage detected. Your consumption is within normal limits.</p>
        </div>
    @endforelse
</div>
@endsection
