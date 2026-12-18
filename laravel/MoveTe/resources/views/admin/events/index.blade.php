@extends ("layout.admin")


@section("content")


    <!-- Page Heading -->
    <h1 class="h3 mb-2 text-body">Eventos</h1>

    <div class="card shadow">
        <div class="card-header py-3">
            <a class="btn btn-primary" href="{{route('admin.events.create')}}">
                <i class="fas fa-plus"></i> Novo Evento
            </a>
        </div>

        <div class="card-body">
            @if (count($events))
            <div class="table-responsive">
                <table class="table table-bordered w-100" id="dataTable">
                    <thead>
                        <tr>
                            <th>Título</th>
                            <th>Data</th>
                            <th>Hora</th>
                            <th>Local</th>
                            <th>Actions</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach($events as $event)
                        <tr>
                            <td>{{$event->title}}</td>
                            <td>{{$event->date}}</td>
                            <td>{{$event->hour}}</td>
                            <td>{{$event->local}}</td>
                            <td class="text-nowrap text-center">
                                <a class="btn btn-sm btn-primary btn-p" href="{{route('admin.events.show',$event)}}">
                                    <i class="fas fa-eye fa-xs"></i>
                                </a>

                                <a class="btn btn-sm btn-warning btn-p" href="{{route('admin.events.edit',$event)}}">
                                    <i class="fas fa-pen fa-xs"></i>
                                </a>

                                <form method="POST" action="{{route('admin.events.destroy',$event)}}" class="d-inline" onsubmit="return confirm('Tem a certeza que deseja eliminar este registo?')">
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
                <h6>Não existem eventos registados!</h6>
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
            { orderable: false, width: '160px' }
        ],

        language: {
            url: 'https://cdn.datatables.net/plug-ins/2.3.4/i18n/pt-PT.json'
        }
    });
</script>
@endsection
