
<div class="col-12">
    
<div class="p-4 mt-4 shadow rounded text-center bg-light">
    <h3 class="d-4 fw-bold mb-3">

        {{ $counter }}
    </h3>
    <!-- azioni / incremento e decremento -->

    <div class="mb-3">
        <button class="btn btn-info" wire:click="increase">
            +1
        </button>


        <!-- wireclick come onclick di js, in++ fa scattare fn d'aumento al counter! -->
        <button class="btn btn-danger" wire:click="decrease">
            -1
        </button>
    </div>

</div>

    <!-- azioni / e parametro -->

    <div>
        <button class="btn btn-info" wire:click="increaseByNumber(5)">
            +5
        </button>
        <button class="btn btn-danger" wire:click="decreaseByNumber(5)">

            -5
        </button>
    </div>
</div>
   