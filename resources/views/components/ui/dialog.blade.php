@props(['id', 'title', 'confirm', 'form', 'tone' => 'danger', 'cancel' => 'Kembali'])

<dialog id="{{ $id }}" class="dialog" aria-labelledby="{{ $id }}-title" aria-describedby="{{ $id }}-body"
        x-data x-on:open-dialog.window="$event.detail === $el.id && $el.showModal()">
    <h2 id="{{ $id }}-title" class="text-h3">{{ $title }}</h2>
    <div id="{{ $id }}-body" class="mt-2 text-tinta-pudar">{{ $slot }}</div>
    <div class="mt-6 flex flex-wrap justify-end gap-3">
        <x-ui.button type="button" variant="secondary" autofocus x-on:click="$root.close()">{{ $cancel }}</x-ui.button>
        <x-ui.button :variant="$tone" form="{{ $form }}">{{ $confirm }}</x-ui.button>
    </div>
</dialog>
