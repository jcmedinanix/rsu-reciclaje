{!! Form::model($vehicletype, [
    'route' => ['vehicletypes.update', $vehicletype->id],
    'method' => 'PUT',
    'class' => 'ajax-form',
]) !!}
    @include('admin.vehicletypes.template.form')
    @include('partials.form-buttons')
{!! Form::close() !!}