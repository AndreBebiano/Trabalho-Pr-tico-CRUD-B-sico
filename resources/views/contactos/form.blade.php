@csrf

<div class="formulario">
    <div>
        <label for="nome">Nome</label>
        <input type="text" name="nome" id="nome" value="{{ old('nome', $contacto->nome ?? '') }}">
        @error('nome')
            <p class="erro">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="alcunha">Alcunha</label>
        <input type="text" name="alcunha" id="alcunha" value="{{ old('alcunha', $contacto->alcunha ?? '') }}">
        @error('alcunha')
            <p class="erro">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="telemovel">Telemóvel</label>
        <input type="text" name="telemovel" id="telemovel" value="{{ old('telemovel', $contacto->telemovel ?? '') }}">
        @error('telemovel')
            <p class="erro">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="email">Email</label>
        <input type="email" name="email" id="email" value="{{ old('email', $contacto->email ?? '') }}">
        @error('email')
            <p class="erro">{{ $message }}</p>
        @enderror
    </div>

    <div class="campo-grande">
        <label for="localidade">Localidade</label>
        <input type="text" name="localidade" id="localidade" value="{{ old('localidade', $contacto->localidade ?? '') }}">
        @error('localidade')
            <p class="erro">{{ $message }}</p>
        @enderror
    </div>

    <div class="campo-grande">
        <label for="observacoes">Observações</label>
        <textarea name="observacoes" id="observacoes" rows="5">{{ old('observacoes', $contacto->observacoes ?? '') }}</textarea>
        @error('observacoes')
            <p class="erro">{{ $message }}</p>
        @enderror
    </div>
</div>

<div class="botoes" style="margin-top: 22px;">
    <button type="submit" class="btn btn-principal">Guardar</button>
    <a href="{{ route('contactos.index') }}" class="btn">Cancelar</a>
</div>
