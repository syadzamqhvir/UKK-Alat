<h2>Edit User</h2>

<form method="POST"
action="/admin/user/update/{{ $user->id }}">

@csrf

Nama:
<br>
<input type="text"
name="nama"
value="{{ $user->nama }}">

<br><br>

Username:
<br>
<input type="text"
name="username"
value="{{ $user->username }}">

<br><br>

Password:
<br>
<input type="password"
name="password">

<br>
<small>
Kosongkan jika tidak diubah
</small>

<br><br>

Role:
<br>

<select name="role_id">

@foreach($roles as $role)

<option value="{{ $role->id }}"

@if($role->id == $user->role_id)

selected

@endif

>

{{ $role->nama }}

</option>

@endforeach

</select>

<br><br>

<button type="submit">
Update
</button>

</form>
