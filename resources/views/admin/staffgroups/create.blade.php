{!! Form::open(['route' => 'staffgroups.store', 'class' => 'ajax-form']) !!}
    @include('admin.staffgroups.template.form')
    @include('partials.form-buttons')
{!! Form::close() !!}