<div class="row gtr-uniform">
    <div class="col-6 col-12-xsmall">
        <label for="nev">Név</label>
        <input type="text" name="nev" id="nev" value="{{ old('nev', $pilota->nev ?? '') }}" maxlength="50" />
        @error('nev') <p style="color: #f56a6a; margin: 0.5em 0 0 0;">{{ $message }}</p> @enderror
    </div>
    <div class="col-6 col-12-xsmall">
        <label for="nem">Nem</label>
        <select name="nem" id="nem">
            <option value="">Válasszon</option>
            <option value="F" @selected(old('nem', $pilota->nem ?? '') === 'F')>férfi</option>
            <option value="N" @selected(old('nem', $pilota->nem ?? '') === 'N')>nő</option>
        </select>
        @error('nem') <p style="color: #f56a6a; margin: 0.5em 0 0 0;">{{ $message }}</p> @enderror
    </div>
    <div class="col-6 col-12-xsmall">
        <label for="szuldat">Születési dátum</label>
        <input type="text" name="szuldat" id="szuldat" value="{{ old('szuldat', $pilota->szuldat ?? '') }}" placeholder="éééé-hh-nn" />
        @error('szuldat') <p style="color: #f56a6a; margin: 0.5em 0 0 0;">{{ $message }}</p> @enderror
    </div>
    <div class="col-6 col-12-xsmall">
        <label for="nemzet">Nemzetiség</label>
        <input type="text" name="nemzet" id="nemzet" value="{{ old('nemzet', $pilota->nemzet ?? '') }}" maxlength="30" placeholder="pl. magyar" />
        @error('nemzet') <p style="color: #f56a6a; margin: 0.5em 0 0 0;">{{ $message }}</p> @enderror
    </div>
</div>
