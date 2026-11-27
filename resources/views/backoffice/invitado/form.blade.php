{{ csrf_field() }}
<fieldset>
	<div class="form-group">
		<div class="col-md-10">
			<label for="invited">Nombre</label>
			<input type="text" name="invited" id="invited" class='form-control' value="{{ $invitado->invited ?? old('invited') }}" required="required">
    		{!! $errors->first('invited', '<span class=error>:message</span>') !!}
		</div>
	</div>
    <div class="form-actions">
		<a class="btn btn-danger" href="{{route('invitado.index')}}">Regresar</a>
		<input type="submit" class='btn btn-primary' value="Guardar">
	</div>
</fieldset>