@props(['active'])
<span @class(['status', 'status-off' => ! $active])>{{ $active ? 'Active' : 'Inactive' }}</span>
