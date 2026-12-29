@props(['order'])

@php
    use App\Enums\OrderStatus;

    $current = OrderStatus::from($order->status);
    $steps = [OrderStatus::Pending, OrderStatus::Processing, OrderStatus::Ready, OrderStatus::Completed];
    $position = array_search($current, $steps, true);
@endphp

@if ($current === OrderStatus::Canceled)
    <p {{ $attributes->class('text-ui') }}><x-order.status :status="$current" /></p>
@else
    <ol {{ $attributes->class('grid gap-0 sm:grid-cols-4') }}>
        @foreach ($steps as $index => $step)
            @php($state = $index < $position ? 'selesai' : ($index === $position ? 'sekarang' : 'berikutnya'))
            <li @if ($state === 'sekarang') aria-current="step" @endif
                @class([
                    'relative flex gap-3 pb-6 pl-1 last:pb-0 sm:flex-col sm:pb-0 sm:pl-0 sm:pr-4',
                    'text-tinta-pudar' => $state === 'berikutnya',
                ])>
                @unless ($loop->last)
                    <span aria-hidden="true" @class([
                        'absolute left-[1.1875rem] top-8 bottom-0 w-0.5 sm:left-8 sm:right-0 sm:top-[0.9375rem] sm:bottom-auto sm:h-0.5 sm:w-auto',
                        $state === 'selesai' ? 'bg-blau' : 'bg-garis',
                    ])></span>
                @endunless
                <span @class([
                    'relative grid size-8 shrink-0 place-items-center rounded-full border-2',
                    'border-blau bg-blau text-putih' => $state === 'selesai',
                    'border-blau bg-kunyit text-tinta' => $state === 'sekarang',
                    'border-garis-kontrol bg-putih' => $state === 'berikutnya',
                ])><x-ui.icon :name="$state === 'selesai' ? 'check' : $step->icon()" class="size-4" /></span>
                <span class="pt-1 text-ui {{ $state === 'sekarang' ? 'font-semibold' : '' }}">
                    {{ $step->label() }}<span class="sr-only">, {{ $state }}</span>
                </span>
            </li>
        @endforeach
    </ol>
@endif
