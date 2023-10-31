<!--<x-moonshine::modal title="Инструкция">
    <div>
        От и до нужно указать только если выбраны свойства с числовым диапазоном
    </div>
    <x-slot name="outerHtml">
        <x-moonshine::link @click.prevent="toggleModal;">
            Инструкция
        </x-moonshine::link>
    </x-slot>
</x-moonshine::modal>-->


<x-moonshine::box title="Инструкция">
    <div>
        В названии и тексте шаблона нужно/можно указывать конструкции (шорткоды), чтобы они при создании уведомления заменялись на уникальные данные.
        <br>
        #ORDER_ID# - номер заказа, #ORDER_URL# - ссылка на заказ. <br>
    </div>
</x-moonshine::box>
