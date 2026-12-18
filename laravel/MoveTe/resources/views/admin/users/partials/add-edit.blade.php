<div class="mb-3">
    <label for="inputFullname" class="form-label">Nome</label>
    <input type="text" class="form-control" name="name" id="inputFullname"
            value="{{old('name', $user->name)}}" required>
    @error('name')
        <div class="text-danger">{{$message}}</div>
    @enderror
</div>

<div class="mb-3">
    <label for="inputEmail" class="form-label">E-mail</label>
    <input type="email" class="form-control" name="email" id="inputEmail"
        placeholder="exemplo@gmail.com" value="{{old('email', $user->email)}}" required>
    @error('email')
        <div class="text-danger">{{$message}}</div>
    @enderror
</div>

<div class="mb-3">
    <label for="inputPhoto" class="form-label">Foto</label>
    <input type="file" class="form-control" name="photo" id="inputPhoto"
        aria-describedby="fileHelp" accept="image/*">
    <div id="fileHelp" class="form-text text-muted">
        Por favor, carregue um ficheiro de imagem válido. O tamanho da imagem não deve exceder 2 MB.
    </div>
    @error('photo')
        <div class="text-danger">{{$message}}</div>
    @enderror
</div>

<div class="mb-3">
    <label for="inputRole" class="form-label">Privilégios</label>
    <select name="role" id="inputRole" class="form-select">
        <option value="admin" {{ old('role', $user->role) == 'admin' ? 'selected' : '' }}>Administrador</option>
        <option value="volunteer" {{ old('role', $user->role) == 'volunteer' ? 'selected' : '' }}>Volunteer</option>
        <option value="user" {{ old('role', $user->role) == 'user' ? 'selected' : '' }}>User</option>
    </select>
    @error('role')
        <div class="text-danger">{{$message}}</div>
    @enderror
</div>


<div class="mb-3">
    <label for="inputAddress" class="form-label">Endereço</label>
    <input type="text" class="form-control" name="address" id="inputAddress"
        value="{{ old('address', $user->address) }}" required>
    @error('address')
        <div class="text-danger">{{$message}}</div>
    @enderror
</div>
