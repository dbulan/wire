<div>
    Privet!
    <div>Count Increment: {{ $count_inc }} <button type="button" wire:click="increment">+</button></div>
    <div>Count Mouseenter: {{ $count_mouseenter }} <button type="button" wire:mouseenter="mouseenter">+</button></div>
    <div>Count Click Window: {{ $count_window }} <button type="button" wire:click.window="window">+</button></div>
    <div>Count by 2: {{ $count_by }} <button type="button" wire:click="clickby(2)">+</button></div>

    <div>Throttle: {{ $count_throttle }} <button type="button" wire:click.throttle.2000="throttle">+</button></div>
</div>