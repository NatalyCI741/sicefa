<div class="card card-blue card-outline shadow col-md-12">
	<div class="card-header d-flex justify-content-between align-items-center">
		<h3 class="card-title mb-0">{{ $course->code }} {{ optional($course->program)->name ?? 'Sin programa' }}</h3>
		<button type="button" class="btn btn-sm btn-outline-light btn-limpiar-filtros" title="Ver todos los registros del curso">
			Limpiar filtros
		</button>
	</div>
	<!-- /.card-header -->
	<div class="card-body">
        <div class="row">
            <div class="col-md-10">
                <div class="form-group">
                    <label for="">Aprendiz</label>
                    {!! Form::select('person_id', $apprentices, $selected_person_id ?? null, [
                        'class' => 'form-control person_id',
                        'placeholder' => '-- Seleccione --',
                        'id' => 'person_id',
                        'height' => '38px',
                    ]) !!}
                </div>
                <div class="form-group">
                    <label for="">Estado</label>
                    {!! Form::select('state', ['Aprobado' => 'Aprobado', 'Pendiente' => 'Pendiente'], $state ?? null, [
                        'class' => 'form-control state',
                        'placeholder' => 'Seleccione el estado',
                        'id' => 'state',
                    ]) !!}
                    <input type="hidden" name="course_id_filter" id="course_id_filter" value="{{ $course->id }}">
                </div>
            </div>
        </div>
		<div class="mtop16">
			<table id="apprentices_table" class="table table-bordered table-striped">
				<thead>
					<tr>
						<th class="text-center">#</th>
						<th class="text-center">Documento</th>
						<th>Nombre</th>
						<th class="text-center">Competencia</th>
						<th class="text-center">Resultado</th>
						<th class="text-center">Estado</th>
						<th class="text-center">Juicio de Evaluacion</th>
					</tr>
				</thead>
				<tbody>
					@if(isset($evaluative_judgments) && count($evaluative_judgments) > 0)
						@foreach($evaluative_judgments as $e)
							<tr>
								<td class="text-center">{{ $loop->iteration }}</td>
								<td class="text-center">{{ $e->person->document_number ?? 'N/A' }}</td>
								<td>{{ $e->person->full_name ?? 'N/A' }}</td>
								<td>{{ optional(optional($e->learning_outcome)->competencie)->name ?? 'N/A' }}</td>
								<td>{{ optional($e->learning_outcome)->name ?? 'N/A' }}</td>
								<td class="text-center">
									@if($e->person && $e->person->apprentices && $e->person->apprentices->count() > 0)
										{{ $e->person->apprentices->first()->apprentice_status ?? 'N/A' }}
									@else
										N/A
									@endif
								</td>
								<td class="text-center">
									@if($e->state == 'Aprobado')
										<span class="badge badge-success">{{ $e->state }}</span>
									@elseif($e->state == 'Pendiente')
										<span class="badge badge-warning">{{ $e->state }}</span>
									@else
										<span class="badge badge-info">{{ $e->state ?? 'N/A' }}</span>
									@endif
								</td>
							</tr>
						@endforeach
					@else
						<tr>
							<td colspan="7" class="text-center">No se encontraron registros de juicios evaluativos para los filtros seleccionados</td>
						</tr>
					@endif
				</tbody>
			</table>
		</div>
	</div>
</div>
