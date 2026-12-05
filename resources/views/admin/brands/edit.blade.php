{!! Form::model($brand, [
    'route' => ['brands.update', $brand->id],
    'method' => 'PUT',
    'files' => true,
    'class' => 'ajax-form',
]) !!}
    @include('admin.brands.template.form')
    @include('partials.form-buttons')
{!! Form::close() !!}