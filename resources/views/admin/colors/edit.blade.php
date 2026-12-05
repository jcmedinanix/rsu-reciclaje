{!! Form::model($color, [
    'route' => ['colors.update', $color->id],
    'method' => 'PUT',
    'class' => 'ajax-form',
]) !!}
    @include('admin.colors.template.form')
    @include('partials.form-buttons')
{!! Form::close() !!}