@props(['label', 'name', 'options' => [], 'value' => null, 'multiple' => false])

<div class="dropdown">
    <button class="btn btn-outline-secondary dropdown-toggle d-flex align-items-center justify-content-between" type="button" data-bs-toggle="dropdown" style="min-width: 150px;">
        <span>{{ $value ? (is_array($value) ? $value[0] : $value) : $label }}</span>
    </button>
    <ul class="dropdown-menu" style="max-height: 300px; overflow-y: auto;">
        @if($multiple)
            @foreach($options as $optionValue => $optionLabel)
                <li>
                    <label class="dropdown-item d-flex align-items-center" style="cursor: pointer;">
                        <input 
                            type="checkbox" 
                            name="{{ $name }}[]" 
                            value="{{ $optionValue }}"
                            {{ is_array($value) && in_array($optionValue, $value) ? 'checked' : '' }}
                            class="form-check-input me-2"
                            onchange="updateFilterLabel(this)"
                        >
                        <span>{{ $optionLabel }}</span>
                    </label>
                </li>
            @endforeach
        @else
            <li><a class="dropdown-item" href="#" onclick="setFilterValue('{{ $name }}', '', '{{ $label }}'); return false;">All</a></li>
            @foreach($options as $optionValue => $optionLabel)
                <li>
                    <a class="dropdown-item" href="#" onclick="setFilterValue('{{ $name }}', '{{ $optionValue }}', '{{ $optionLabel }}'); return false;">
                        {{ $optionLabel }}
                    </a>
                </li>
            @endforeach
        @endif
    </ul>
</div>

<script>
function setFilterValue(name, value, label) {
    const button = event.target.closest('.dropdown').querySelector('button');
    button.querySelector('span').textContent = value ? label : button.getAttribute('data-original-label') || '{{ $label }}';
    const hiddenInput = button.closest('.dropdown').querySelector('input[type="hidden"]');
    if (hiddenInput) {
        hiddenInput.value = value;
    }
}

function updateFilterLabel(checkbox) {
    // Update label based on checked checkboxes
    const dropdown = checkbox.closest('.dropdown-menu').closest('.dropdown');
    const button = dropdown.querySelector('button');
    const checked = Array.from(dropdown.querySelectorAll('input:checked')).map(cb => cb.closest('label').textContent.trim());
    button.querySelector('span').textContent = checked.length > 0 ? checked.join(', ') : button.getAttribute('data-original-label') || '{{ $label }}';
}
</script>
