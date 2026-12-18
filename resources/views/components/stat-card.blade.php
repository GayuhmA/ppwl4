@props(['label', 'value', 'color' => 'text-primary'])
<div class="card stat-card h-100">
    <div class="card-body">
        <div class="stat-label">{{ $label }}</div>
        <div class="stat-value mt-1">{{ $value }}</div>
    </div>
</div>
