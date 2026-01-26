@extends('sigac::layouts.master')
@section('content')
    <div class="content">
        <div class="container-fluid">
            <div class="row d-flex justify-content-center">
                <div class="card card-blue card-outline shadow col-md-10">
                    <div class="card-header">
                        <h3 class="card-title">Consultar aprendices</h3>
                    </div>
                    <div class="card-body">
                        <div class="form_search" id="form_search">
                            <div class="row">
                                <div class="col-md-10">
                                    <div class="form-group">
                                        {!! Form::select('course_id', $courses, null, [
                                            'class' => 'form-control',
                                            'placeholder' => '-- Seleccione --',
                                            'id' => 'course_id',
                                            'height' => '38px',
                                        ]) !!}
                                    </div>
                                </div>
                                {{-- <div class="col-md-1">
                                    {!! Form::button('Busqueda avanzada', ['class' => 'btn btn-link btn-xs']) !!}
                                </div> --}}
                                <div class="col-md-2">
                                    <a class="btn btn-outline-secondary" href="{{ route('sigac.academic_coordination.curriculum_planning.evaluative_judgment.load.create') }}">Cargar Archivo</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div id="divApprentices">
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
$(document).ready(function() {
    $('#course_id').select2({
        placeholder: '-- Seleccione un curso --',
        allowClear: true
    });

    $('#course_id').on('change', function () {
        var course_id = $(this).val();
        if (!course_id) {
            $('#divApprentices').empty();
            return;
        }
        loadEvaluativeJudgments(course_id);
    });

    var urlParams = new URLSearchParams(window.location.search);
    var courseIdFromUrl = urlParams.get('course_id');
    if (courseIdFromUrl) {
        var $opt = $('#course_id').find('option[value="' + courseIdFromUrl + '"]');
        if ($opt.length) {
            $('#course_id').val(courseIdFromUrl).trigger('change');
        }
    }
});

function loadEvaluativeJudgments(course_id) {
    $('#divApprentices').html('<div class="text-center p-5"><div class="spinner-border text-primary" role="status"></div><p class="mt-2">Cargando juicios evaluativos...</p></div>');
    $.ajax({
        type: 'POST',
        url: "{{ route('sigac.academic_coordination.curriculum_planning.evaluative_judgment.search') }}",
        data: { _token: "{{ csrf_token() }}", course_id: course_id },
        success: function(data) {
            $('#divApprentices').html(data);
            setTimeout(initEvaluativeTable, 150);
        },
        error: function(xhr, status, error) {
            $('#divApprentices').html('<div class="alert alert-danger">Error al cargar. Revisa la consola o intente de nuevo.</div>');
            console.error('AJAX error:', error, xhr.responseText);
        }
    });
}

$(document).on('change', '.state', function () {
    doFilter();
});
$(document).on('change', '.person_id', function () {
    doFilter();
});
$(document).on('click', '.btn-limpiar-filtros', function () {
    var cid = $('#course_id').val() || $('#course_id_filter').val();
    if (cid) loadEvaluativeJudgments(cid);
});

function doFilter() {
    var course_id = $('#course_id').val() || $('#course_id_filter').val();
    if (!course_id) {
        alert('Seleccione un curso primero.');
        return;
    }
    var person_id = $('#person_id').val() || null;
    var state = $('#state').val() || $('.state').val() || null;
    $('#divApprentices').html('<div class="text-center p-5"><div class="spinner-border text-primary" role="status"></div><p class="mt-2">Filtrando...</p></div>');
    $.ajax({
        type: 'POST',
        url: "{{ route('sigac.academic_coordination.curriculum_planning.evaluative_judgment.filter') }}",
        data: {
            _token: "{{ csrf_token() }}",
            course_id: course_id,
            person_id: person_id,
            state: state
        },
        success: function(data) {
            $('#divApprentices').html(data);
            setTimeout(initEvaluativeTable, 150);
        },
        error: function(xhr, status, error) {
            $('#divApprentices').html('<div class="alert alert-danger">Error al filtrar. Intente de nuevo.</div>');
            console.error(error);
        }
    });
}

function initEvaluativeTable() {
    var $t = $("#apprentices_table");
    if (!$t.length) return;
    if ($.fn.DataTable.isDataTable($t)) {
        $t.DataTable().destroy();
    }
    $t.DataTable({
        language: { url: "//cdn.datatables.net/plug-ins/1.10.24/i18n/Spanish.json" },
        responsive: true,
        autoWidth: false
    });
    var $person = $('.person_id');
    if ($person.length && $person.hasClass('select2-hidden-accessible')) {
        $person.select2('destroy');
    }
    $person.select2({ placeholder: '-- Seleccione --', allowClear: true });
}
</script>
@endpush


