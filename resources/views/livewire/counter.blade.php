<div class="container my-5 text-center">
    <h1 class="mb-4">Counter</h1>

    <h2 class="mb-4">{{ $value }}</h2>

    <div class="d-flex justify-content-center gap-2 mb-3">
        <button wire:click="decrement" class="btn btn-danger">-1</button>
        <button wire:click="increment" class="btn btn-success">+1</button>
    </div>

    <div class="d-flex justify-content-center gap-2">
        <button wire:click="decrementBy(5)" class="btn btn-warning">-5</button>
        <button wire:click="incrementBy(5)" class="btn btn-primary">+5</button>
    </div>
</div>
