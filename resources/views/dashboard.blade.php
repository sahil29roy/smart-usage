@extends('layout')

@section('header', 'System Dashboard')

@section('content')
<div class="mb-6 flex space-x-2 border-b border-border pb-4">
    <a href="{{ route('dashboard', ['period' => 'day']) }}" class="px-4 py-2 text-sm font-medium rounded-md transition-colors {{ (isset($period) && $period === 'day') ? 'bg-primary text-primary-foreground shadow-sm' : 'text-muted-foreground hover:bg-muted/50' }}">Today</a>
    <a href="{{ route('dashboard', ['period' => 'month']) }}" class="px-4 py-2 text-sm font-medium rounded-md transition-colors {{ (isset($period) && $period === 'month') ? 'bg-primary text-primary-foreground shadow-sm' : 'text-muted-foreground hover:bg-muted/50' }}">This Month</a>
    <a href="{{ route('dashboard', ['period' => 'year']) }}" class="px-4 py-2 text-sm font-medium rounded-md transition-colors {{ (isset($period) && $period === 'year') ? 'bg-primary text-primary-foreground shadow-sm' : 'text-muted-foreground hover:bg-muted/50' }}">This Year</a>
    <a href="{{ route('dashboard', ['period' => 'all']) }}" class="px-4 py-2 text-sm font-medium rounded-md transition-colors {{ (!isset($period) || $period === 'all') ? 'bg-primary text-primary-foreground shadow-sm' : 'text-muted-foreground hover:bg-muted/50' }}">All Time</a>
</div>

@if(isset($suggestions) && count($suggestions) > 0)
<div class="mb-8">
    <h3 class="text-lg font-semibold tracking-tight text-foreground mb-4">Smart Suggestions</h3>
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
        @foreach($suggestions as $suggestion)
        <div class="flex items-center p-4 bg-card border {{ $suggestion['border'] }} rounded-xl shadow-sm transition-shadow hover:shadow-md">
            <div class="p-3 rounded-full {{ $suggestion['bg'] }} {{ $suggestion['color'] }} mr-4 shrink-0">
                <i class="{{ $suggestion['icon'] }} text-xl w-6 text-center"></i>
            </div>
            <div>
                <p class="text-sm font-medium text-foreground leading-snug">{{ $suggestion['message'] }}</p>
            </div>
        </div>
        @endforeach
    </div>
</div>
@endif

<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-6 mb-8">
    <!-- Total Water -->
    <div class="bg-card border border-border rounded-xl shadow-sm p-6 border-l-4 border-l-water hover:shadow-md transition-shadow">
        <div class="flex items-center">
            <div class="p-3 rounded-full bg-water/10 text-water mr-4">
                <i class="fa-solid fa-droplet text-xl w-6 text-center"></i>
            </div>
            <div>
                <p class="text-sm text-muted-foreground font-medium uppercase tracking-wider">Total Water</p>
                <p class="text-2xl font-bold text-foreground">{{ number_format($totalWater, 2) }} L</p>
            </div>
        </div>
    </div>
    
    <!-- Total Electricity -->
    <div class="bg-card border border-border rounded-xl shadow-sm p-6 border-l-4 border-l-electricity hover:shadow-md transition-shadow">
        <div class="flex items-center">
            <div class="p-3 rounded-full bg-electricity/10 text-electricity mr-4">
                <i class="fa-solid fa-bolt text-xl w-6 text-center"></i>
            </div>
            <div>
                <p class="text-sm text-muted-foreground font-medium uppercase tracking-wider">Total Electricity</p>
                <p class="text-2xl font-bold text-foreground">{{ number_format($totalElectricity, 2) }} kWh</p>
            </div>
        </div>
    </div>

    <!-- Today vs Yday Water -->
    <div class="bg-card border border-border rounded-xl shadow-sm p-6 border-l-4 border-l-water/50 hover:shadow-md transition-shadow">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm text-muted-foreground font-medium uppercase tracking-wider">Water Today</p>
                <p class="text-xl font-bold text-foreground">{{ number_format($todayWater, 2) }} L</p>
            </div>
            <div class="text-right">
                <p class="text-xs text-muted-foreground mb-1">Yesterday: {{ number_format($yesterdayWater, 2) }}</p>
                @if($todayWater > $yesterdayWater)
                    <span class="text-destructive text-sm font-medium"><i class="fa-solid fa-arrow-up border border-destructive/20 rounded-full pb-0.5 pt-0.5 pl-1 pr-1"></i> {{ $yesterdayWater > 0 ? round((($todayWater - $yesterdayWater) / $yesterdayWater) * 100) : 100 }}%</span>
                @else
                    <span class="text-secondary text-sm font-medium"><i class="fa-solid fa-arrow-down border border-secondary/20 rounded-full pb-0.5 pt-0.5 pl-1 pr-1"></i> decrease</span>
                @endif
            </div>
        </div>
    </div>

    <!-- Today vs Yday Elec -->
    <div class="bg-card border border-border rounded-xl shadow-sm p-6 border-l-4 border-l-electricity/50 hover:shadow-md transition-shadow">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm text-muted-foreground font-medium uppercase tracking-wider">Elec Today</p>
                <p class="text-xl font-bold text-foreground">{{ number_format($todayElectricity, 2) }} kWh</p>
            </div>
            <div class="text-right">
                <p class="text-xs text-muted-foreground mb-1">Yesterday: {{ number_format($yesterdayElectricity, 2) }}</p>
                @if($todayElectricity > $yesterdayElectricity)
                    <span class="text-destructive text-sm font-medium"><i class="fa-solid fa-arrow-up border border-destructive/20 rounded-full pb-0.5 pt-0.5 pl-1 pr-1"></i> increase</span>
                @else
                    <span class="text-secondary text-sm font-medium"><i class="fa-solid fa-arrow-down border border-secondary/20 rounded-full pb-0.5 pt-0.5 pl-1 pr-1"></i> decrease</span>
                @endif
            </div>
        </div>
    </div>
    
    <!-- Top Consuming Device -->
    @if(isset($highestDevice) && $highestDevice)
    <div class="bg-card border border-border rounded-xl shadow-sm p-6 border-l-4 border-l-yellow-500 hover:shadow-md transition-shadow">
        <div class="flex items-center">
            <div class="p-3 rounded-full bg-yellow-500/10 text-yellow-600 dark:text-yellow-400 mr-4">
                <i class="fa-solid fa-trophy text-xl w-6 text-center"></i>
            </div>
            <div class="overflow-hidden">
                <p class="text-sm text-muted-foreground font-medium uppercase tracking-wider">Top Device</p>
                <p class="text-[1.15rem] leading-tight mt-1 font-bold text-foreground truncate" title="{{ $highestDevice->device }}">{{ $highestDevice->device }}</p>
                <p class="text-xs text-muted-foreground mt-1">{{ number_format($highestDevice->total_usage, 2) }} {{ $highestDevice->type == 'water' ? 'L' : 'kWh' }}</p>
            </div>
        </div>
    </div>
    @endif
</div>

<div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
    <!-- Line Chart Over Time -->
    <div class="bg-card border border-border rounded-xl shadow-sm p-6">
        <h3 class="text-lg font-semibold tracking-tight text-foreground mb-4">Recent Usage Trends</h3>
        <canvas id="usageTimelineChart" height="200"></canvas>
    </div>

    <!-- Bar Chart By Device -->
    <div class="bg-card border border-border rounded-xl shadow-sm p-6">
        <h3 class="text-lg font-semibold tracking-tight text-foreground mb-4">Device Consumption</h3>
        <canvas id="deviceBarChart" height="200"></canvas>
    </div>
</div>

@endsection

@push('scripts')
<script>
    // Theme colors dynamically retrieved from CSS variable root/dark
    function getCssVar(name) {
        return getComputedStyle(document.documentElement).getPropertyValue(name).trim();
    }
    
    // Construct HSL string
    function hslVar(name) {
        let val = getCssVar(name);
        if(!val) return null;
        if (val.includes('%')) {
          val = val.replace(/,/g, '');
        }
        return `hsl(${val})`;
    }

    const waterColor = hslVar('--water') || '#3b82f6';
    const elecColor = hslVar('--electricity') || '#f59e0b';
    const gridColor = document.documentElement.classList.contains('dark') ? 'rgba(255, 255, 255, 0.1)' : 'rgba(0, 0, 0, 0.1)';
    const textColor = document.documentElement.classList.contains('dark') ? 'rgba(255, 255, 255, 0.7)' : 'rgba(0, 0, 0, 0.7)';

    const rawTimeline = @json($recentUsages->reverse()->values());
    const labels = rawTimeline.map(item => new Date(item.created_at).toLocaleTimeString([], {hour: '2-digit', minute:'2-digit'}));
    
    const waterData = rawTimeline.map(item => item.type === 'water' ? item.usage : 0);
    const elecData = rawTimeline.map(item => item.type === 'electricity' ? item.usage : 0);

    const ctxLine = document.getElementById('usageTimelineChart').getContext('2d');
    const usageLineChart = new Chart(ctxLine, {
        type: 'line',
        data: {
            labels: labels.length ? labels : ['No Data'],
            datasets: [
                {
                    label: 'Water (L)',
                    data: waterData.length ? waterData : [0],
                    borderColor: waterColor,
                    backgroundColor: waterColor,
                    borderWidth: 2,
                    tension: 0.3,
                    fill: false
                },
                {
                    label: 'Electricity (kWh)',
                    data: elecData.length ? elecData : [0],
                    borderColor: elecColor,
                    backgroundColor: elecColor,
                    borderWidth: 2,
                    tension: 0.3,
                    fill: false
                }
            ]
        },
        options: {
            responsive: true,
            scales: { 
                y: { 
                    beginAtZero: true,
                    grid: { color: gridColor },
                    ticks: { color: textColor }
                },
                x: {
                    grid: { color: gridColor },
                    ticks: { color: textColor }
                }
            },
            plugins: {
                legend: { labels: { color: textColor } }
            }
        }
    });

    const rawDevices = @json($deviceUsage);
    const deviceLabels = rawDevices.map(item => item.device + ' (' + item.percentage + '%)');
    const deviceTotals = rawDevices.map(item => item.total_usage);
    const deviceColors = rawDevices.map(item => item.type === 'water' ? waterColor : elecColor);

    const ctxBar = document.getElementById('deviceBarChart').getContext('2d');
    const deviceChart = new Chart(ctxBar, {
        type: 'bar',
        data: {
            labels: deviceLabels.length ? deviceLabels : ['No Data'],
            datasets: [{
                label: 'Total Consumed',
                data: deviceTotals.length ? deviceTotals : [0],
                backgroundColor: deviceColors.length ? deviceColors : ['#ccc'],
                borderWidth: 0,
                borderRadius: 4
            }]
        },
        options: {
            responsive: true,
            scales: { 
                y: { 
                    beginAtZero: true,
                    grid: { color: gridColor },
                    ticks: { color: textColor }
                },
                x: {
                    grid: { display: false },
                    ticks: { color: textColor }
                }
            },
            plugins: { legend: { display: false } }
        }
    });
</script>
@endpush
