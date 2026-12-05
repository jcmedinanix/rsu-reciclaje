<?php

namespace App\Http\Controllers;

use App\Models\Brand;
use App\Models\Brandmodel;
use App\Models\Vehicle;
use App\Models\Vehiclecolor;
use App\Models\Vehicleimage;
use App\Models\Vehicletype;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class VehicleController extends Controller
{
    // ---------- CRUD ----------

    public function index()
    {
        $vehicles = Vehicle::with(['brand', 'model', 'type', 'color', 'images'])
            ->orderBy('id', 'desc')
            ->get();

        return view('admin.vehicles.index', compact('vehicles'));
    }

    public function create()
    {
        return view('admin.vehicles.create', $this->formData());
    }

    public function store(Request $request)
    {
        $this->normalize($request);
        $data = $request->validate($this->rules($request), $this->messages());

        Vehicle::create($data);

        return response()->json(['message' => 'Vehículo registrado correctamente.']);
    }

    public function edit(Vehicle $vehicle)
    {
        return view('admin.vehicles.edit', array_merge(
            ['vehicle' => $vehicle],
            $this->formData($vehicle->brand_id)
        ));
    }

    public function update(Request $request, Vehicle $vehicle)
    {
        $this->normalize($request);
        $data = $request->validate($this->rules($request, $vehicle->id), $this->messages());

        $vehicle->update($data);

        return response()->json(['message' => 'Vehículo actualizado correctamente.']);
    }

    public function destroy(Vehicle $vehicle)
    {
        if ($vehicle->timetables()->exists()) {
            return response()->json([
                'message' => 'No se puede eliminar: el vehículo tiene mantenimientos programados.'
            ], 409);
        }
        DB::transaction(function () use ($vehicle) {
            foreach ($vehicle->images as $image) {
                Storage::disk('public')->delete($image->image);
                $image->delete();
            }
            $vehicle->delete();
        });

        return response()->json(['message' => 'Vehículo eliminado correctamente.']);
    }

    // Modelos de una marca (para el select dependiente)
    public function modelsByBrand(Brand $brand)
    {
        return response()->json(
            Brandmodel::where('brand_id', $brand->id)->orderBy('name')->get(['id', 'name'])
        );
    }

    // ---------- Imágenes ----------

    // Contenido de la ventana "Gestión de Imágenes"
    public function images(Vehicle $vehicle)
    {
        $vehicle->load('images');
        return view('admin.vehicles.images', compact('vehicle'));
    }

    public function storeImages(Request $request, Vehicle $vehicle)
    {
        $request->validate([
            'images'   => ['required', 'array', 'min:1'],
            'images.*' => ['image', 'mimes:jpeg,png,jpg,gif', 'max:2048'],
        ], [
            'images.required' => 'Seleccione al menos una imagen.',
            'images.*.image'  => 'Cada archivo debe ser una imagen.',
            'images.*.mimes'  => 'Los formatos permitidos son JPEG, PNG, JPG y GIF.',
            'images.*.max'    => 'Cada imagen no puede superar los 2 MB.',
        ]);

        foreach ($request->file('images') as $file) {
            $vehicle->images()->create([
                'image'   => $file->store('vehicles', 'public'),
                'profile' => false,
            ]);
        }

        // Si todavía no hay imagen principal, la primera pasa a serlo
        if (!$vehicle->images()->where('profile', 1)->exists()) {
            $vehicle->images()->orderBy('id')->first()?->update(['profile' => true]);
        }

        return response()->json(['message' => 'Imágenes guardadas correctamente.']);
    }

    public function setProfile(Vehicle $vehicle, Vehicleimage $image)
    {
        abort_if($image->vehicle_id !== $vehicle->id, 404);

        $vehicle->images()->update(['profile' => false]);
        $image->update(['profile' => true]);

        return response()->json(['message' => 'Imagen principal actualizada.']);
    }

    public function deleteImage(Vehicle $vehicle, Vehicleimage $image)
    {
        abort_if($image->vehicle_id !== $vehicle->id, 404);

        $wasProfile = (bool) $image->profile;

        Storage::disk('public')->delete($image->image);
        $image->delete();

        // Si se quitó la principal, la primera que quede pasa a serlo
        if ($wasProfile) {
            $vehicle->images()->orderBy('id')->first()?->update(['profile' => true]);
        }

        return response()->json(['message' => 'Imagen eliminada correctamente.']);
    }

    // ---------- Auxiliares ----------

    private function formData(?int $brandId = null): array
    {
        return [
            'types'  => Vehicletype::orderBy('name')->pluck('name', 'id'),
            'colors' => Vehiclecolor::orderBy('name')->pluck('name', 'id'),
            'brands' => Brand::orderBy('name')->pluck('name', 'id'),
            'models' => $brandId
                ? Brandmodel::where('brand_id', $brandId)->orderBy('name')->pluck('name', 'id')
                : collect(),
        ];
    }

    // Placa y código siempre en mayúsculas y sin espacios
    private function normalize(Request $request): void
    {
        $request->merge([
            'plate' => strtoupper(trim((string) $request->input('plate'))),
            'code'  => strtoupper(trim((string) $request->input('code'))),
        ]);
    }

    private function rules(Request $request, ?int $id = null): array
    {
        return [
            'code'  => ['required', 'max:50', Rule::unique('vehicles', 'code')->ignore($id)],
            'name'  => ['required', 'min:3', 'max:100'],
            // Formatos válidos: XXXXXX, XX-XXXX o XXX-XXX
            'plate' => [
                'required',
                'regex:/^([A-Z0-9]{6}|[A-Z0-9]{2}-[A-Z0-9]{4}|[A-Z0-9]{3}-[A-Z0-9]{3})$/',
                Rule::unique('vehicles', 'plate')->ignore($id),
            ],
            'year'  => ['required', 'integer', 'between:1980,' . (date('Y') + 1)],
            'type_id'  => ['required', 'exists:vehicletypes,id'],
            'color_id' => ['required', 'exists:vehiclecolors,id'],
            'brand_id' => ['required', 'exists:brands,id'],
            'model_id' => [
                'required',
                Rule::exists('brandmodels', 'id')->where('brand_id', $request->input('brand_id')),
            ],
            'load_capacity'       => ['required', 'numeric', 'min:0'],
            'fuel_capacity'       => ['required', 'numeric', 'min:0'],
            'compaction_capacity' => ['required', 'numeric', 'min:0'],
            'occupant_capacity'   => ['required', 'integer', 'min:1', 'max:20'],
            'description' => ['nullable'],
            'status'      => ['required', 'in:0,1'],
        ];
    }

    private function messages(): array
    {
        return [
            'code.required'  => 'El código es obligatorio.',
            'code.unique'    => 'Ya existe un vehículo con ese código.',
            'name.required'  => 'El nombre del vehículo es obligatorio.',
            'name.min'       => 'El nombre debe tener al menos 3 caracteres.',
            'plate.required' => 'La placa es obligatoria.',
            'plate.regex'    => 'La placa debe tener el formato XXXXXX, XX-XXXX o XXX-XXX.',
            'plate.unique'   => 'Ya existe un vehículo con esa placa.',
            'year.required'  => 'El año es obligatorio.',
            'year.integer'   => 'El año debe ser un número.',
            'year.between'   => 'El año debe estar entre 1980 y ' . (date('Y') + 1) . '.',
            'type_id.required'  => 'Seleccione el tipo de vehículo.',
            'color_id.required' => 'Seleccione el color.',
            'brand_id.required' => 'Seleccione la marca.',
            'model_id.required' => 'Seleccione el modelo.',
            'model_id.exists'   => 'El modelo no pertenece a la marca seleccionada.',
            'load_capacity.required'       => 'La capacidad de carga es obligatoria.',
            'fuel_capacity.required'       => 'La capacidad de combustible es obligatoria.',
            'compaction_capacity.required' => 'La capacidad de compactación es obligatoria.',
            'occupant_capacity.required'   => 'La capacidad de personas es obligatoria.',
            'occupant_capacity.min'        => 'Debe permitir al menos 1 persona.',
            'occupant_capacity.max'        => 'No puede superar las 20 personas.',
        ];
    }
}