@extends('layout')

@section('header', 'Usage History')

@section('content')
<div class="mb-6 flex space-x-2 border-b border-border pb-4">
    <a href="{{ route('history', ['period' => 'day']) }}" class="px-4 py-2 text-sm font-medium rounded-md transition-colors {{ (isset($period) && $period === 'day') ? 'bg-primary text-primary-foreground shadow-sm' : 'text-muted-foreground hover:bg-muted/50' }}">Today</a>
    <a href="{{ route('history', ['period' => 'month']) }}" class="px-4 py-2 text-sm font-medium rounded-md transition-colors {{ (isset($period) && $period === 'month') ? 'bg-primary text-primary-foreground shadow-sm' : 'text-muted-foreground hover:bg-muted/50' }}">This Month</a>
    <a href="{{ route('history', ['period' => 'year']) }}" class="px-4 py-2 text-sm font-medium rounded-md transition-colors {{ (isset($period) && $period === 'year') ? 'bg-primary text-primary-foreground shadow-sm' : 'text-muted-foreground hover:bg-muted/50' }}">This Year</a>
    <a href="{{ route('history', ['period' => 'all']) }}" class="px-4 py-2 text-sm font-medium rounded-md transition-colors {{ (!isset($period) || $period === 'all') ? 'bg-primary text-primary-foreground shadow-sm' : 'text-muted-foreground hover:bg-muted/50' }}">All Time</a>
</div>

<div class="bg-card border border-border rounded-xl shadow-sm overflow-hidden transition-colors text-foreground">
    <div class="p-6 border-b border-border flex justify-between items-center bg-muted/20">
        <h3 class="text-lg font-bold tracking-tight">All Recorded Logs</h3>
        <div class="text-sm text-muted-foreground font-medium">
            Total records: {{ $usages->count() }}
        </div>
    </div>
    
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse text-sm">
            <thead>
                <tr class="bg-muted/50 text-muted-foreground uppercase text-xs tracking-wider border-b border-border">
                    <th class="px-6 py-4 font-semibold">Date & Time</th>
                    <th class="px-6 py-4 font-semibold">Device Name</th>
                    <th class="px-6 py-4 font-semibold">Utility Type</th>
                    <th class="px-6 py-4 font-semibold">Recorded Usage</th>
                    <th class="px-6 py-4 font-semibold text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="text-foreground">
                @forelse($usages as $usage)
                    <tr class="hover:bg-muted/50 border-b border-border last:border-0 transition-colors">
                        <td class="px-6 py-4 whitespace-nowrap text-muted-foreground">
                            {{ $usage->created_at->format('M d, Y h:i A') }}
                        </td>
                        <td class="px-6 py-4 font-medium">
                            {{ $usage->device }}
                        </td>
                        <td class="px-6 py-4">
                            @if($usage->type == 'water')
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-water/10 text-water border border-water/20">
                                    <i class="fa-solid fa-droplet mr-1.5 text-[10px]"></i> Water
                                </span>
                            @else
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-electricity/10 text-electricity border border-electricity/20">
                                    <i class="fa-solid fa-bolt mr-1.5 text-[10px]"></i> Electricity
                                </span>
                            @endif
                        </td>
                        <td class="px-6 py-4 font-semibold tabular-nums">
                            {{ number_format($usage->usage, 2) }} <span class="text-muted-foreground text-xs font-normal">{{ $usage->type == 'water' ? 'L' : 'kWh' }}</span>
                        </td>
                        <td class="px-6 py-4 text-right">
                            <form action="{{ route('history.destroy', $usage->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this record?');" class="inline-block">
                                @csrf
                                <button type="submit" class="text-destructive hover:bg-destructive/10 p-2 rounded-md transition-colors" title="Delete record">
                                    <i class="fa-solid fa-trash-can"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-6 py-16 text-center text-muted-foreground">
                            <div class="flex flex-col items-center justify-center">
                                <i class="fa-solid fa-folder-open text-4xl mb-4 text-muted pt-2 opacity-50"></i>
                                <p class="font-medium">No usage history found.</p>
                                <p class="text-sm mt-1">Add some records to see them here.</p>
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
