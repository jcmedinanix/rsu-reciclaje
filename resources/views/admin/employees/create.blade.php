{!! Form::open(['route' => 'employees.store', 'files' => true, 'class' => 'ajax-form']) !!}
    @include('admin.employees.template.form')
    @include('partials.form-buttons')
{!! Form::close() !!}