@php
    $tipoCalendario = old('tipoFechas', isset($capacitacion) ? $capacitacion->tipo_fechas : 'corridos');
    $fechasElegidas = old('fechasIndividuales', isset($capacitacion) ? ($capacitacion->fechas_individuales ?? []) : []);
    if (!$fechasElegidas) $fechasElegidas = [''];
@endphp
<div class="col-12 mb-3">
    <label class="form-label" for="tipoFechas">Modalidad de fechas de realización</label>
    <select class="form-select" id="tipoFechas" name="tipoFechas" data-calendario-tipo required>
        <option value="corridos" @selected($tipoCalendario === 'corridos')>Días corridos (desde / hasta)</option>
        <option value="individuales" @selected($tipoCalendario === 'individuales')>Días individuales (fechas específicas)</option>
    </select>
</div>
<div class="col-12 mb-3" data-calendario-individuales @if($tipoCalendario !== 'individuales') hidden @endif>
    <label class="form-label">Seleccione los días en el calendario</label>
    <div data-calendario-lista>
        @foreach($fechasElegidas as $fecha)
        <div class="d-flex gap-2 mb-2" data-calendario-fila>
            <input class="form-control" type="date" name="fechasIndividuales[]" value="{{ $fecha }}" @if($tipoCalendario !== 'individuales') disabled @endif>
            <button class="btn btn-outline-danger" type="button" data-calendario-quitar aria-label="Quitar fecha">Quitar</button>
        </div>
        @endforeach
    </div>
    <button class="btn btn-outline-primary btn-sm" type="button" data-calendario-agregar>Agregar otro día</button>
    <p class="text-muted small mt-1">Las fechas se ordenarán automáticamente. No se admiten días repetidos.</p>
</div>
<script>
(function(){
    const script = document.currentScript;
    const container = script.parentElement;
    const tipo = container.querySelector('[data-calendario-tipo]');
    const bloque = container.querySelector('[data-calendario-individuales]');
    const lista = container.querySelector('[data-calendario-lista]');
    const formulario = container.closest('form');
    function actualizar(){
        const individuales = tipo.value === 'individuales';
        bloque.hidden = !individuales;
        lista.querySelectorAll('input').forEach(input => {input.disabled = !individuales; input.required = individuales;});
        ['fechaInicio','fechaTermino'].forEach(nombre => {
            const campo = formulario.querySelector('[name="'+nombre+'"]');
            if(campo){campo.disabled=individuales;campo.required=!individuales;campo.closest('.col-6')?.classList.toggle('d-none',individuales);}
        });
        const dias=formulario.querySelector('[name="cantidadDias"]');
        if(dias){dias.readOnly=true;dias.required=false;}
    }
    tipo.addEventListener('change',actualizar);
    container.querySelector('[data-calendario-agregar]').addEventListener('click',()=>{
        const fila=document.createElement('div');fila.className='d-flex gap-2 mb-2';fila.setAttribute('data-calendario-fila','');
        const input=document.createElement('input');input.type='date';input.name='fechasIndividuales[]';input.className='form-control';input.required=true;
        const quitar=document.createElement('button');quitar.type='button';quitar.className='btn btn-outline-danger';quitar.textContent='Quitar';quitar.setAttribute('data-calendario-quitar','');
        fila.append(input,quitar);lista.appendChild(fila);
    });
    lista.addEventListener('click', e => {if(e.target.matches('[data-calendario-quitar]') && lista.querySelectorAll('[data-calendario-fila]').length>1) e.target.closest('[data-calendario-fila]').remove();});
    formulario.addEventListener('change',e=>{
        if(e.target.name==='fechasIndividuales[]'||e.target.name==='fechaInicio'||e.target.name==='fechaTermino'){
            const dias=formulario.querySelector('[name="cantidadDias"]');if(!dias)return;
            if(tipo.value==='individuales') dias.value=[...new Set([...lista.querySelectorAll('input')].map(el=>el.value).filter(Boolean))].length;
            else {const start=formulario.querySelector('[name="fechaInicio"]')?.value;const end=formulario.querySelector('[name="fechaTermino"]')?.value;if(start&&end){const dif=(Date.parse(end+'T12:00:00')-Date.parse(start+'T12:00:00'))/86400000;dias.value=dif>=0?dif+1:'';}}
        }
    });
    actualizar();
})();
</script>
