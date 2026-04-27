@extends('layout')

@section('header', 'Add New Usage Record')

@section('content')
<div class="max-w-2xl mx-auto bg-card border border-border rounded-xl shadow-sm p-8 transition-colors">
    <div class="mb-6">
        <h3 class="text-xl font-bold text-foreground tracking-tight">Log Consumption</h3>
        <p class="text-sm text-muted-foreground mt-1">Record a new reading for water or electricity usage.</p>
    </div>

    <form action="{{ route('add-usage.store') }}" method="POST" class="space-y-5">
        @csrf
        
        <div class="space-y-2">
            <label class="text-sm font-medium leading-none peer-disabled:cursor-not-allowed peer-disabled:opacity-70 text-foreground" for="device">
                Device / Location Name
            </label>
            <div class="relative">
                <div class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none text-muted-foreground">
                    <i class="fa-solid fa-tag w-4"></i>
                </div>
                <input type="text" name="device" id="device" class="flex h-10 w-full rounded-md border border-input bg-transparent px-3 py-2 pl-10 text-sm ring-offset-background file:border-0 file:bg-transparent file:text-sm file:font-medium placeholder:text-muted-foreground focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:cursor-not-allowed disabled:opacity-50 transition-colors" placeholder="e.g., Living Room AC, Kitchen Sink" required value="{{ old('device') }}">
            </div>
            @error('device') <span class="text-destructive text-xs mt-1 block">{{ $message }}</span> @enderror
        </div>

        <div class="space-y-2">
            <label class="text-sm font-medium leading-none peer-disabled:cursor-not-allowed peer-disabled:opacity-70 text-foreground" for="type">
                Utility Type
            </label>
            <div class="relative">
                <div class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none text-muted-foreground">
                    <i class="fa-solid fa-layer-group w-4"></i>
                </div>
                <select name="type" id="type" class="flex h-10 w-full rounded-md border border-input bg-transparent px-3 py-2 pl-10 text-sm ring-offset-background focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:cursor-not-allowed disabled:opacity-50 transition-colors appearance-none [&>option]:text-foreground [&>option]:bg-background" required>
                    <option value="" disabled selected>Select utility type...</option>
                    <option value="water" {{ old('type') == 'water' ? 'selected' : '' }}>Water (Liters)</option>
                    <option value="electricity" {{ old('type') == 'electricity' ? 'selected' : '' }}>Electricity (kWh)</option>
                </select>
                <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-2 text-muted-foreground">
                    <i class="fa-solid fa-chevron-down w-3"></i>
                </div>
            </div>
            @error('type') <span class="text-destructive text-xs mt-1 block">{{ $message }}</span> @enderror
        </div>

        <div class="space-y-2">
            <label class="text-sm font-medium leading-none peer-disabled:cursor-not-allowed peer-disabled:opacity-70 text-foreground" for="usage">
                Usage Value
            </label>
            <div class="relative">
                <div class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none text-muted-foreground">
                    <i class="fa-solid fa-gauge-high w-4"></i>
                </div>
                <input type="number" step="0.01" min="0" name="usage" id="usage" class="flex h-10 w-full rounded-md border border-input bg-transparent px-3 py-2 pl-10 pr-12 text-sm ring-offset-background file:border-0 file:bg-transparent file:text-sm file:font-medium placeholder:text-muted-foreground focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:cursor-not-allowed disabled:opacity-50 transition-colors" placeholder="0.00" required value="{{ old('usage') }}">
                <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center pr-3">
                    <span id="unit-label" class="text-xs font-semibold text-muted-foreground"></span>
                </div>
            </div>
            @error('usage') <span class="text-destructive text-xs mt-1 block">{{ $message }}</span> @enderror
        </div>

        <div class="flex items-center justify-end space-x-4 pt-4 border-t border-border mt-6">
            <button type="reset" class="inline-flex items-center justify-center rounded-md text-sm font-medium ring-offset-background transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:pointer-events-none disabled:opacity-50 bg-secondary text-secondary-foreground hover:bg-secondary/80 h-10 px-4 py-2">
                Clear
            </button>
            <button type="submit" class="inline-flex items-center justify-center rounded-md text-sm font-medium ring-offset-background transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:pointer-events-none disabled:opacity-50 bg-primary text-primary-foreground hover:bg-primary/90 h-10 px-6 py-2 shadow-sm">
                <i class="fa-solid fa-check mr-2"></i> Save Record
            </button>
        </div>
    </form>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const typeSelect = document.getElementById('type');
        const unitLabel = document.getElementById('unit-label');

        function updateUnit() {
            if (typeSelect.value === 'water') {
                unitLabel.textContent = 'L';
            } else if (typeSelect.value === 'electricity') {
                unitLabel.textContent = 'kWh';
            } else {
                unitLabel.textContent = '';
            }
        }

        typeSelect.addEventListener('change', updateUnit);
        updateUnit();
    });
</script>
@endpush
