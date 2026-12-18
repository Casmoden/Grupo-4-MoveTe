@extends('layout.admin')

@section('content')

    <h1 class="h3 mb-2 text-body">Users</h1>

    <div class="card shadow">
        <div class="card-header pt-4">
            <form method="GET" action="{{ route('admin.users.index') }}" class="w-100">
                <div class="row g-3 align-items-end">
                    <div class="col-12 col-md-3">
                        <label for="inputName" class="form-label">Name</label>
                        <input type="text" class="form-control" name="name" id="inputName"
                            value="{{ request('name') }}">
                    </div>

                    <div class="col-12 col-md-3">
                        <label for="inputEmail" class="form-label">Email</label>
                        <input type="email" class="form-control" name="email" id="inputEmail"
                            placeholder="Email address" value="{{ request('email') }}">
                    </div>

                    <div class="col-12 col-md-3">
                        <label for="inputRole" class="form-label">Role</label>
                        <select name="role" id="inputRole" class="form-select">
                            <option value="">All</option>
                            <option value="admin" {{ request('role') == 'admin' ? 'selected' : '' }}>Admin</option>
                            <option value="volunteer" {{ request('role') == 'volunteer' ? 'selected' : '' }}>Volunteer</option>
                            <option value="user" {{ request('role') == 'user' ? 'selected' : '' }}>User</option>
                        </select>
                    </div>

                    <div class="col-12 col-md-3">
                        <button type="submit" class="btn btn-success">Search</button>
                           <a class="btn btn-primary" href="{{ route('admin.users.create') }}">
                                <i class="fas fa-plus"></i> Add User
                            </a>

                    </div>
                </div>
            </form>
        </div>

        <div class="card-body p-5">
            @if (count($users))
                <div class="table-responsive">
                    <table class="table table-bordered w-100" id="dataTable">
                        <thead>
                            <tr>
                                <th>Photo</th>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Role</th>
                                <th>Actions</th>
                            </tr>
                        </thead>

                        <tbody>
                            @foreach ($users as $user)
                                <tr>

                                    <td>
                                        <img src="{{ $user->pathToPhoto }}" class="img-post" alt="User photo">
                                    </td>
                                    <td>{{ $user->name }}</td>
                                    <td>{{ $user->email }}</td>
                                    <td>{{ $user->role }}</td>
                                    <td class="text-nowrap text-center">

                                            <a class="btn btn-sm btn-primary btn-p"
                                                href="{{ route('admin.users.show', $user) }}">
                                                <i class="fas fa-eye fa-xs"></i>
                                            </a>



                                            <a class="btn btn-sm btn-warning btn-p"
                                                href="{{ route('admin.users.edit', $user) }}">
                                                <i class="fas fa-pen fa-xs"></i>
                                            </a>


                                            <form method="POST" action="{{ route('admin.users.destroy', $user) }}"
                                                class="d-inline"
                                                onsubmit="return confirm('Tem a certeza que quer eliminar este registo?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-danger btn-p">
                                                    <i class="fas fa-trash fa-xs"></i>
                                                </button>
                                            </form>

                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <h6>Não existem utilizadores registados!</h6>
            @endif
        </div>
    </div>


@endsection

@section('scripts')
    <script>
        new DataTable('#dataTable', {
            destroy: true,
            bfilter: false,

            order: [
                [1, 'asc']
            ],

            columns: [{
                    orderable: false
                },
                null,
                null,
                null,
                {
                    orderable: false,
                    width: '160px'
                }
            ],

            language: {
                url: 'https://cdn.datatables.net/plug-ins/2.3.4/i18n/pt-PT.json'
            }
        });
    </script>
@endsection
