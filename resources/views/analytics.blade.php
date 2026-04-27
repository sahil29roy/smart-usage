@extends('layout')

@section('header', 'System Analytics')

@section('content')
<div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
    <div class="md:col-span-2 bg-card border border-border rounded-xl shadow-sm p-6 transition-colors text-foreground">
        <h3 class="text-lg font-bold tracking-tight mb-4">Device Usage Comparison</h3>
        <div class="overflow-x-auto">
            <table class="w-full text-left">
                <thead>
                    <tr class="text-xs text-muted-foreground uppercase border-b border-border">
                        <th class="pb-3 font-semibold">Device Name</th>
                        <th class="pb-3 font-semibold text-right">Type</th>
                        <th class="pb-3 font-semibold text-right">Total Aggregate Usage</th>
                    </tr>
                </thead>
                <tbody class="text-sm">
                    @forelse($deviceData as $data)
                        <tr class="border-b border-border last:border-0 hover:bg-muted/50 transition-colors">
                            <td class="py-3 font-medium">{{ $data->device }}</td>
                            <td class="py-3 text-right">
                                <span class="{{ $data->type == 'water' ? 'text-water' : 'text-electricity' }} font-bold uppercase text-xs">
                                    {{ $data->type }}
                                </span>
                            </td>
                            <td class="py-3 text-right font-bold tabular-nums">
                                {{ number_format($data->total_usage, 2) }} <span class="text-muted-foreground font-normal text-xs">{{ $data->type == 'water' ? 'L' : 'kWh' }}</span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" class="py-8 text-center text-muted-foreground">No data available for analytics.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    
    <div class="md:col-span-1 space-y-6">
        <!-- Highest Consumer Insight -->
        <div class="bg-card border border-border rounded-xl shadow-sm p-6 border-t-4 border-t-primary transition-colors text-foreground">
            <h3 class="text-sm font-bold text-muted-foreground uppercase mb-2 tracking-wider">Highest Consuming Device</h3>
            @if($highestDevice)
                <div class="text-center mt-6 mb-4">
                    <i class="fa-solid fa-trophy text-4xl text-primary/80 mb-3"></i>
                    <h4 class="text-xl font-bold">{{ $highestDevice->device }}</h4>
                    <p class="text-sm text-muted-foreground mt-1 capitalize">{{ $highestDevice->type }}</p>
                </div>
                <div class="mt-4 bg-primary/10 border border-primary/20 p-3 rounded-md text-center">
                    <span class="text-2xl font-bold text-primary">{{ number_format($highestDevice->total_usage, 2) }}</span>
                    <span class="text-sm text-primary font-semibold">{{ $highestDevice->type == 'water' ? 'L' : 'kWh' }}</span>
                </div>
            @else
                <p class="text-sm text-muted-foreground">Not enough data to determine.</p>
            @endif
        </div>
        
        <!-- Insight Box -->
        <div class="bg-gradient-to-br from-primary to-secondary rounded-xl shadow-sm p-6 text-white text-center">
            <i class="fa-solid fa-lightbulb text-3xl text-yellow-300 mb-3 drop-shadow-md"></i>
            <h3 class="font-bold mb-2 shadow-sm">Eco-Sustainability Tip</h3>
            <p class="text-sm text-white/90">Reducing your electricity consumption during peak hours (2 PM - 6 PM) can significantly lower your carbon footprint and save water indirectly from power plant cooling.</p>
        </div>
    </div>
</div>
@endsection
