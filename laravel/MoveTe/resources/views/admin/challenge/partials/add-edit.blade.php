<div class="mb-3">
    <label for="inputName" class="form-label">Nome</label>
    <input type="text" class="form-control" name="name" id="inputName"
            value="{{old('name', $challenge->name)}}" required>
    @error('name')
        <div class="text-danger">{{$message}}</div>
    @enderror
</div>

<div class="mb-3">
    <label for="inputTodo" class="form-label">O que fazer</label>
    <input type="text" class="form-control" name="todo" id="inputTodo"
            value="{{old('todo', $challenge->todo)}}" required>
    @error('todo')
        <div class="text-danger">{{$message}}</div>
    @enderror
</div>

<div class="mb-3">
    <label for="inputCategory" class="form-label">Categoria</label>
    <select class="form-select" name="category" id="inputCategory" required>
        <option value="" disabled @selected(old('category', $challenge->category) === null)>Selecione uma categoria</option>
        <option value="Corrida" @selected(old('category', $challenge->category) === 'Corrida')>Corrida</option>
        <option value="Caminhada" @selected(old('category', $challenge->category) === 'Caminhada')>Caminhada</option>
        <option value="Mobilidade" @selected(old('category', $challenge->category) === 'Mobilidade')>Mobilidade</option>
    </select>
    @error('category')
        <div class="text-danger">{{$message}}</div>
    @enderror
</div>

<div class="mb-3">
    <label for="inputDifficulty" class="form-label">Dificuldade</label>
    <select class="form-select" name="difficulty" id="inputDifficulty" required>
        <option value="" disabled @selected(old('difficulty', $challenge->difficulty) === null)>Selecione uma dificuldade</option>
        <option value="Fácil" @selected(old('difficulty', $challenge->difficulty) === 'Fácil')>Fácil</option>
        <option value="Médio" @selected(old('difficulty', $challenge->difficulty) === 'Médio')>Médio</option>
        <option value="Difícil" @selected(old('difficulty', $challenge->difficulty) === 'Difícil')>Difícil</option>
    </select>
    @error('difficulty')
        <div class="text-danger">{{$message}}</div>
    @enderror
</div>

<div class="mb-3">
    <label for="inputDescription" class="form-label">Descrição</label>
    <input type="text" class="form-control" name="description" id="inputDescription"
            value="{{old('description', $challenge->description)}}" required>
    @error('description')
        <div class="text-danger">{{$message}}</div>
    @enderror
</div>

<div class="mb-3">
    <label for="inputDuration" class="form-label">Duração</label>
    <input type="text" class="form-control" name="duration" id="inputDuration"
            value="{{old('duration', $challenge->duration)}}" required>
    @error('duration')
        <div class="text-danger">{{$message}}</div>
    @enderror
</div>
