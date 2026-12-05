{!! Form::open(['route' => 'vehicles.store', 'class' => 'ajax-form']) !!}
    @include('admin.vehicles.template.form')
    @include('partials.form-buttons')
{!! Form::close() !!}