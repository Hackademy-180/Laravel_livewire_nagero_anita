<!-- pagina principale -->


<x-layout>

<x-navbar />

<div class="container-fluid mt-4">
  <div class="row justify-content-center g-2 mt-2 align-items-center d-flex">
    <div class="col-12 col-md-6 lg-8">

<div class="card shadow-sm">
    <div class="card-header text-center bg-info text-dark">
        <h5 class="mb-0 text-danger fw-bold text-center">
            LIVEWIRE COUNTER
        </h5>
    </div>

    <div class="card-body">

    <!-- includere componente livewire per fare collegamento -->

<livewire:counter>

</livewire:counter>

</div>

</div>

    </div>
  </div>
</div>



<x-footer />
</x-layout>