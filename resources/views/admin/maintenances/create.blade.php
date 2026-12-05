{!! Form::open(['route' => 'maintenances.store', 'class' => 'ajax-form']) !!}
    @include('admin.maintenances.template.form')
    @include('partials.form-buttons')
{!! Form::close() !!}