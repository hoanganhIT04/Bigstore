<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>Hello World, I'm {{ $user-> name }}</h1>
    <p>Email: {{ $user->email }}</p>
    <p>Password: {{ $user->password }}</p>
    <h1>List Users</h1>
    @if(isset($errors) && $errors->any() == true)
        @foreach($errors->all() as $value)
            <p style="color: red;">{{ $value }}</p>
        @endforeach
    @endif
    <form action="{{ url('/update/' . $user->id) }}" method="post">
        <input type="hidden" name="_token" value="{{ csrf_token() }}">
        <input type="text" name="username" value="{{ $user->name }}">
        <input type="password" name="password" value="{{ $user->password }}">
        <input type="email" name="email" value="{{ $user->email }}">
        <input type="submit" value="Change account">
    </form>
    <table border="1">  
        <thead>
            <td>#</td>
            <td>Name</td>
            <td>Email</td>
            <td>Action</td>
        </thead>
        <tbody>
            @foreach($users as $user)
            <tr>
                <td>{{ $user->id }}</td>
                <td>{{ $user->name }}</td>
                <td>{{ $user->email }}</td>
                <td>
                    <a href="">Edit</a>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
    {!! $users->links() !!}
</body>
</html>