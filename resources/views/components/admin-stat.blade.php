@props(['label', 'value', 'icon', 'tone' => 'primary'])
<div class="adm-card adm-stat">
    <div><p>{{ $label }}</p><strong>{{ $value }}</strong></div>
    <span class="adm-stat-icon is-{{ $tone }}"><x-admin-icon :name="$icon" size="20" /></span>
</div>
