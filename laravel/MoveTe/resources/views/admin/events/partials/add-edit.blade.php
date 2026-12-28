<div class="mb-3">
    <label for="inputTitle" class="form-label">Título</label>
    <input type="text" class="form-control" name="title" id="inputTitle"
            value="{{old('title', $event->title)}}" required>
    @error('title')
        <div class="text-danger">{{$message}}</div>
    @enderror
</div>

<div class="mb-3">
    <label for="inputDescription" class="form-label">Descrição</label>
    <textarea class="form-control" name="description" id="inputDescription" rows="3"
            required>{{old('description', $event->description)}}</textarea>
    @error('description')
        <div class="text-danger">{{$message}}</div>
    @enderror
</div>

<div class="mb-3">
    <label for="inputDate" class="form-label">Data</label>
    <input type="date" class="form-control" name="date" id="inputDate"
            value="{{old('date', $event->date)}}" required>
    @error('date')
        <div class="text-danger">{{$message}}</div>
    @enderror
</div>

<div class="mb-3">
    <label for="inputHour" class="form-label">Hora</label>
    @php
        $hour = old('hour', $event->hour);
        $hour = $hour ? substr((string) $hour, 0, 5) : null;
    @endphp
    <input type="time" class="form-control" name="hour" id="inputHour"
            value="{{ $hour }}" required>
    @error('hour')
        <div class="text-danger">{{$message}}</div>
    @enderror
</div>

<div class="mb-3">
    <label for="inputLocal" class="form-label">Local</label>
    <input type="text" class="form-control" name="local" id="inputLocal"
            value="{{old('local', $event->local)}}" required>
    @error('local')
        <div class="text-danger">{{$message}}</div>
    @enderror
</div>

<div class="mb-3">
    <label for="inputDistance" class="form-label">Distância</label>
    <input type="number" class="form-control" name="distance" id="inputDistance"
            value="{{old('distance', $event->distance)}}" required>
    @error('distance')
        <div class="text-danger">{{$message}}</div>
    @enderror
</div>
