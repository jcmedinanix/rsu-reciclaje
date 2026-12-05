{!! Form::model($vehicle, [
    'route' => ['vehicles.update', $vehicle->id],
    'method' => 'PUT',
    'class' => 'ajax-form',
]) !!}
    @include('admin.vehicles.template.form')
    @include('partials.form-buttons')
{!! Form::close() !!}