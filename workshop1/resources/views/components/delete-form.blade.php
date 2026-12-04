@props(['action', 'label', 'confirmMessage'])

<form class="inline" method="POST" action="{{ $action }}" onsubmit="return confirm('{{ $confirmMessage }}')">
    @csrf
    @method('DELETE')
    <button class="btn btn-sm btn-danger" type="submit">{{ $label }}</button>
</form>
