@if(is_bool($value))
    @if($value)
        <x-moonshine::badge color="blue">Юр. лицо</x-moonshine::badge>
    @else
        <x-moonshine::badge color="gray">Физ. лицо</x-moonshine::badge>
    @endif
@endif
