<div>
    Hello from Component! {{ now()->format('H:i:s.u') }}
    <button type="button" wire:click="$refresh">Refresh</button>
</div>
