@props(['model', 'id'])
<div wire:ignore x-data x-init="ClassicEditor.create($refs.editor).then(editor => {
    editor.setData($wire.get('{{ $model }}') || '');
    editor.model.document.on('change:data', () => $wire.set('{{ $model }}', editor.getData(), false));
})"><textarea id="{{ $id }}" x-ref="editor"></textarea></div>
