@extends ("layout.admin")


@section("content")


    <!-- Page Heading -->
    <h1 class="h3 mb-2 text-body">Desafios</h1>

    <div class="card shadow">
        <div class="card-header py-3">
            <a class="btn btn-primary" href="{{route('admin.challenge.create')}}">
                <i class="fas fa-plus"></i> Novo Desafio
            </a>
        </div>

        <div class="card-body">
            @if (count($challenges))
            <div class="table-responsive">
                <table class="table table-bordered w-100" id="dataTable">
                    <thead>
                        <tr>
                            <th>Nome</th>
                            <th>O que fazer</th>
                            <th>Categoria</th>
                            <th>Dificuldade</th>
                            <th>Descrição</th>
                            <th>Duração</th>
                            <th>Actions</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach($challenges as $challenge)
                        <tr>
                            <td>{{$challenge->name}}</td>
                            <td>{{$challenge->todo}}</td>
                            <td>{{$challenge->category}}</td>
                            <td>{{$challenge->difficulty}}</td>
                            <td>{{$challenge->description}}</td>
                            <td>{{$challenge->duration}}</td>
                            <td class="text-nowrap text-center">
                                <a class="btn btn-sm btn-primary btn-p" href="{{route('admin.challenge.show',$challenge)}}">
                                    <i class="fas fa-eye fa-xs"></i>
                                </a>

                                <a class="btn btn-sm btn-warning btn-p" href="{{route('admin.challenge.edit',$challenge)}}">
                                    <i class="fas fa-pen fa-xs"></i>
                                </a>

                                <form method="POST" action="{{route('admin.challenge.destroy',$challenge)}}" class="d-inline" onsubmit="return confirm('Tem a certeza que deseja eliminar este registo?')">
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
                <h6>Não existem desafios registados!</h6>
            @endif
        </div>
    </div>


@endsection

@section("scripts")
<script>
    new DataTable('#dataTable', {
        destroy: true,

        order: [[0, 'asc']],

        columns: [
            null,
            null,
            null,
            null,
            null,
            null,
            { orderable: false, width: '160px' }
        ],

        language: {
            url: 'https://cdn.datatables.net/plug-ins/2.3.4/i18n/pt-PT.json'
        }
    });
</script>
@endsection
