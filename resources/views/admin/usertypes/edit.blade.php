{!! Form::model($usertype, [
    'route' => ['usertypes.update', $usertype->id],
    'method' => 'PUT',
    'class' => 'ajax-form',
]) !!}
    @include('admin.usertypes.template.form')
    @include('partials.form-buttons')
{!! Form::close() !!}