<x-layout>

<div class="container mt-5 vh-100">

    <div class="row d-flex justify-content-center h-100">
<div class="col-12">

    <div class="card shadow p-4" style="width: 250px;">
        
        <h1 class="text-center fw-bold mb-3">
            LIVEWIRE COUNTER
        </h1>
        
        
        
        {{-- Richiamare rotta componente livewire a due metodi: --}}
        <livewire:counter />
        
        
        {{-- od ; @livewire('counter') --}}
    </div>
    </div>

    </div>

</div>

</x-layout>