{!! Form::open(['route' => 'vehicletypes.store', 'class' => 'ajax-form']) !!}
    @include('admin.vehicletypes.template.form')
    @include('partials.form-buttons')
{!! Form::close() !!}