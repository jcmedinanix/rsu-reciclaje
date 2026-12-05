{!! Form::model($maintenance, [
    'route' => ['maintenances.update', $maintenance->id],
    'method' => 'PUT',
    'class' => 'ajax-form',
]) !!}
    @include('admin.maintenances.template.form')
    @include('partials.form-buttons')
{!! Form::close() !!}