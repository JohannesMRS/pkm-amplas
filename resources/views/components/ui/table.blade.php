@props(['headers', 'caption'])

<table role="table" {{ $attributes->class('tabel') }}>
    <caption class="sr-only">{{ $caption }}</caption>
    <thead role="rowgroup">
        <tr role="row">
            @foreach ($headers as $header)
                <th role="columnheader" scope="col">{{ $header }}</th>
            @endforeach
        </tr>
    </thead>
    <tbody role="rowgroup">{{ $slot }}</tbody>
</table>
