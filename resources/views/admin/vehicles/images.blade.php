<div id="imagesPanel"
     data-images-url="{{ route('vehicles.images', $vehicle->id) }}"
     data-store-url="{{ route('vehicles.images.store', $vehicle->id) }}">

    <div class="rounded text-white p-3 mb-3" style="background:#17a2b8;">
        <h4 class="mb-2"><i class="bi bi-truck"></i> {{ $vehicle->name }}</h4>
        <span class="badge bg-dark"><i class="bi bi-upc"></i> {{ $vehicle->code }}</span>
        <span class="badge bg-dark"><i class="bi bi-tag"></i> {{ $vehicle->plate }}</span>
        <span class="badge bg-dark"><i class="bi bi-calendar3"></i> {{ $vehicle->year }}</span>
    </div>

    {{-- Zona para agregar imágenes --}}
    <div class="card mb-3">
        <div class="card-header bg-dark text-white">
            <i class="bi bi-cloud-upload"></i> Agregar Nuevas Imágenes
        </div>
        <div class="card-body">
            <div id="dropZone" class="text-center p-4 rounded bg-body-tertiary"
                 style="border:2px dashed #adb5bd; cursor:pointer;">
                <i class="bi bi-images" style="font-size:3rem;"></i>
                <h5 class="mt-2">Arrastra y suelta imágenes aquí</h5>
                <small class="text-muted d-block mb-2">o haz clic para seleccionar archivos</small>
                <span class="badge bg-info">Formatos: JPEG, PNG, JPG, GIF</span>
                <span class="badge bg-warning text-dark">Máx. 2MB por imagen</span>
            </div>
            <input type="file" id="imagesInput" class="d-none" accept="image/jpeg,image/png,image/gif" multiple>

            <div id="pendingList" class="d-flex flex-wrap gap-2 mt-3"></div>
            <small class="text-muted">Se debe guardar para que las imágenes se agreguen al vehículo.</small>
        </div>
    </div>

    {{-- Imágenes ya guardadas --}}
    <div class="card mb-3">
        <div class="card-header bg-info text-white">
            <i class="bi bi-collection"></i> Imágenes Existentes
            <span class="badge bg-light text-dark">{{ $vehicle->images->count() }}</span>
            <small class="ms-3"><i class="fas fa-crown"></i> Click en corona = Principal &nbsp; <i class="bi bi-x-lg"></i> = Eliminar</small>
        </div>
        <div class="card-body d-flex flex-wrap gap-3">
            @forelse ($vehicle->images as $image)
                <div class="position-relative rounded {{ $image->profile ? 'border border-success border-3' : 'border' }}"
                     style="width:150px; overflow:hidden;">
                    <img src="{{ asset('storage/' . $image->image) }}"
                         data-src="{{ asset('storage/' . $image->image) }}"
                         class="zoomImg" style="width:100%; height:110px; object-fit:cover; cursor:zoom-in;">

                    @if ($image->profile)
                        <span class="badge bg-warning text-dark position-absolute top-0 start-0 m-1">
                            <i class="fas fa-crown"></i> Principal
                        </span>
                    @else
                        <button type="button" class="btn btn-sm btn-light position-absolute top-0 start-0 m-1 btnSetProfile"
                                title="Establecer como principal"
                                data-url="{{ route('vehicles.images.profile', [$vehicle->id, $image->id]) }}">
                            <i class="fas fa-crown text-muted"></i>
                        </button>
                    @endif

                    <button type="button" class="btn btn-sm btn-danger position-absolute top-0 end-0 m-1 btnDelImage"
                            title="Eliminar"
                            data-url="{{ route('vehicles.images.destroy', [$vehicle->id, $image->id]) }}">
                        <i class="bi bi-x-lg"></i>
                    </button>
                </div>
            @empty
                <span class="text-muted">Este vehículo aún no tiene imágenes.</span>
            @endforelse
        </div>
    </div>

    <div class="text-end">
        <button type="button" class="btn btn-danger" data-bs-dismiss="modal">
            <i class="bi bi-x-lg"></i> Cancelar
        </button>
        <button type="button" class="btn btn-primary" id="btnSaveImages">
            <i class="bi bi-save"></i> Guardar
        </button>
    </div>
</div>