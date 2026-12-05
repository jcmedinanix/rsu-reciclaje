{!! Form::model($brandmodel, [
    'route' => ['brandmodels.update', $brandmodel->id],
    'method' => 'PUT',
    'class' => 'ajax-form',
]) !!}
    @include('admin.brandmodels.template.form')
    @include('partials.form-buttons')
{!! Form::close() !!}