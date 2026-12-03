{{-- Groupe de boutons exclusifs (« pills »).
     Props : options = [['value' => 'ALL', 'label' => 'Tous', 'swatch' => '#hex'?]], selected, name (data-u-segmented),
             tone = dark|light. --}}
@props(['options', 'selected' => null, 'name', 'tone' => 'dark', 'label' => null])
<div {{ $attributes->merge(['class' => "u-segmented u-segmented--{$tone}"]) }}
     role="group" @if ($label) aria-label="{{ $label }}" @endif
     data-u-segmented="{{ $name }}">
    @foreach ($options as $option)
        @php $isOn = (string) $option['value'] === (string) ($selected ?? $options[0]['value']); @endphp
        <button type="button"
                class="u-segmented__item u-press {{ $isOn ? 'is-active' : '' }}"
                data-value="{{ $option['value'] }}"
                aria-pressed="{{ $isOn ? 'true' : 'false' }}">
            @isset($option['swatch'])<span class="u-segmented__swatch" style="background: {{ $option['swatch'] }}" aria-hidden="true"></span>@endisset
            {{ $option['label'] }}
        </button>
    @endforeach
</div>
