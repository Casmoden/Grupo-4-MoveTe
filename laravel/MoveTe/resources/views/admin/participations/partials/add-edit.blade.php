<div class="mb-3">
    <label for="inputUser" class="form-label">Email do utilizador</label>
    <select class="form-control" name="user_id" id="inputUser" required>
        <option value="">Selecione um utilizador</option>
        @foreach($users as $user)
            <option value="{{ $user->id }}" @selected(old('user_id', $participation->user_id) == $user->id)>
                {{ $user->email }}
            </option>
        @endforeach
    </select>
    @error('user_id')
        <div class="text-danger">{{$message}}</div>
    @enderror
</div>

<div class="mb-3">
    <label for="inputEvent" class="form-label">Evento</label>
    <select class="form-control" name="event_id" id="inputEvent" required>
        <option value="">Selecione um evento</option>
        @foreach($events as $event)
            <option value="{{ $event->id }}" @selected(old('event_id', $participation->event_id) == $event->id)>
                {{ $event->title }}
            </option>
        @endforeach
    </select>
    @error('event_id')
        <div class="text-danger">{{$message}}</div>
    @enderror
</div>

<div class="mb-3">
    <label for="inputDate" class="form-label">Data da inscrição</label>
    <input type="date" class="form-control" id="inputDate"
            value="{{ old('date', $participation->exists ? $participation->date : now()->toDateString()) }}" readonly>
    @error('date')
        <div class="text-danger">{{$message}}</div>
    @enderror
</div>
