<x-moonshine::modal title="Инструкция">
    <div>
        От и до нужно указать только если выбраны свойства с числовым диапазоном
    </div>
    <x-slot name="outerHtml">
        <x-moonshine::link @click.prevent="toggleModal;">
            Инструкция
        </x-moonshine::link>
    </x-slot>
</x-moonshine::modal>
