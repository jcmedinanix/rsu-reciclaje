{!! Form::model($contract, [
    'route' => ['contracts.update', $contract->id],
    'method' => 'PUT',
    'class' => 'ajax-form',
]) !!}
    @include('admin.contracts.template.form')
    @include('partials.form-buttons')
{!! Form::close() !!}