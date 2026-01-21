<!-- jQuery -->
<script src="{{ asset('AdminLTE/plugins/jquery/jquery.min.js') }}"></script>
<!-- Bootstrap 4 -->
<script src="{{ asset('AdminLTE/plugins/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
<!-- AdminLTE App -->
<script src="{{ asset('AdminLTE/dist/js/adminlte.min.js') }}"></script>

<script src="{{ asset('libs/Bootstrap-5.3.0-alpha/js/bootstrap.bundle.min.js')}}"></script>

<!-- DataTables -->
<script src="{{ asset('AdminLTE/plugins/datatables/jquery.dataTables.min.js') }}"></script>
<script src="{{ asset('AdminLTE/plugins/datatables-bs4/js/dataTables.bootstrap4.min.js') }}"></script>
<script src="{{ asset('AdminLTE/plugins/datatables-responsive/js/dataTables.responsive.min.js') }}"></script>
<script src="{{ asset('AdminLTE/plugins/datatables-responsive/js/responsive.bootstrap4.min.js') }}"></script>

<script src="{{ asset('AdminLTE/plugins/datatables-buttons/js/dataTables.buttons.min.js') }}"></script>
<script src="{{ asset('AdminLTE/plugins/datatables-buttons/js/buttons.bootstrap4.min.js') }}"></script>
<script src="{{ asset('AdminLTE/plugins/jszip/jszip.min.js') }}"></script>
<script src="{{ asset('AdminLTE/plugins/pdfmake/pdfmake.min.js') }}"></script>
<script src="{{ asset('AdminLTE/plugins/pdfmake/vfs_fonts.js') }}"></script>
<script src="{{ asset('AdminLTE/plugins/datatables-buttons/js/buttons.html5.min.js') }}"></script>
<script src="{{ asset('AdminLTE/plugins/datatables-buttons/js/buttons.print.min.js') }}"></script>
<script src="{{ asset('AdminLTE/plugins/datatables-buttons/js/buttons.colVis.min.js') }}"></script>

<!-- Select2 -->
<script src="{{ asset('AdminLTE/plugins/select2/js/select2.full.min.js') }}"></script>

<!-- Script de tooltip de bootstrap 5  -->
<script>
    const tooltipTriggerList = document.querySelectorAll('[data-bs-toggle="tooltip"]')
    const tooltipList = [...tooltipTriggerList].map(tooltipTriggerEl => new bootstrap.Tooltip(tooltipTriggerEl))
</script>

<!-- Start Script Animate On Scroll  -->
<script src="{{ asset('libs/AOS-2.3.1/dist/aos.js') }}"></script>
<script>
    AOS.init();
</script>
<!-- End Sript Animate On Scroll  -->

<!-- Script de Fullcalendar  -->
<script src='{{ asset('libs/fullcalendar-6.1.8/dist/index.global.min.js') }}'></script>

@if (session('success'))
    <script>
        Swal.fire({
            icon: 'success',
            title: '{{ session('success') }}',
            showConfirmButton: true,
            timer: 1500,
            customClass: {
                popup: 'my-custom-popup-class',
            },
        });
    </script>
@endif

@if(session('error'))
    <script>
        Swal.fire({
            icon: 'error',
            title: {!! json_encode(session('error')) !!},
            showConfirmButton: true,
            timer: 15000,
            customClass: {
                popup: 'my-custom-popup-class',
            },
        });
    </script>
@endif

<!-- Script para carga dinámica de contenido sin recargar página - SOLO PARA SEGUIMIENTO -->
<script>
    $(document).ready(function() {
        // Función para cargar contenido dinámicamente (SOLO para el botón de Seguimiento)
        function loadContentDynamically(url, $link, loadingMessage) {
            // Agregar clase activa al botón
            $('.navbar-nav .nav-link').removeClass('active');
            $link.addClass('active');
            
            // Mostrar indicador de carga
            var $contentWrapper = $('.content-wrapper .content .container-fluid');
            $contentWrapper.html('<div class="text-center p-5"><div class="spinner-border text-primary" role="status"><span class="sr-only">Cargando...</span></div><p class="mt-3">' + (loadingMessage || 'Cargando contenido...') + '</p></div>');
            
            // Cargar contenido vía AJAX
            $.ajax({
                url: url,
                type: 'GET',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest'
                },
                success: function(response) {
                    // Crear un elemento temporal para parsear el HTML
                    var $temp = $('<div>').html(response);
                    
                    // Extraer el contenido del área principal
                    var content = $temp.find('.content .container-fluid').html();
                    
                    // Si no encuentra, intentar otras ubicaciones
                    if (!content || content.trim() === '') {
                        content = $temp.find('.container-fluid').html();
                    }
                    if (!content || content.trim() === '') {
                        content = $temp.find('section').html();
                    }
                    if (!content || content.trim() === '') {
                        // Si todo falla, usar la respuesta completa pero filtrar scripts y estilos del head
                        content = $temp.find('body').html() || response;
                    }
                    
                    // Actualizar el contenido
                    $contentWrapper.html(content);
                    
                    // Actualizar el título de la página
                    var titleView = $temp.find('.content-header h1').text() || 
                                   $temp.find('h1').first().text() || 
                                   'Panel de Seguimiento';
                    if (titleView && titleView.trim() !== '') {
                        $('.content-header h1').text(titleView);
                    }
                    
                    // Actualizar breadcrumbs
                    var breadcrumbs = $temp.find('.breadcrumb').html();
                    if (breadcrumbs && breadcrumbs.trim() !== '') {
                        $('.breadcrumb').html(breadcrumbs);
                    }
                    
                    // Actualizar la URL sin recargar
                    if (window.history && window.history.pushState) {
                        window.history.pushState({path: url}, '', url);
                    }
                    
                    // Scroll al inicio del contenido
                    $('html, body').animate({
                        scrollTop: $('.content-wrapper').offset().top
                    }, 300);
                    
                    // Reinicializar scripts después de un pequeño delay
                    setTimeout(function() {
                        // Reinicializar AOS
                        if (typeof AOS !== 'undefined') {
                            AOS.init();
                        }
                        
                        // Reinicializar tooltips
                        const tooltipTriggerList = document.querySelectorAll('[data-bs-toggle="tooltip"]');
                        const tooltipList = [...tooltipTriggerList].map(tooltipTriggerEl => {
                            var existingTooltip = bootstrap.Tooltip.getInstance(tooltipTriggerEl);
                            if (existingTooltip) {
                                existingTooltip.dispose();
                            }
                            return new bootstrap.Tooltip(tooltipTriggerEl);
                        });
                        
                        // Ejecutar scripts del contenido cargado
                        $contentWrapper.find('script').each(function() {
                            try {
                                var scriptContent = $(this).html();
                                if (scriptContent && scriptContent.trim() !== '') {
                                    eval(scriptContent);
                                }
                            } catch(e) {
                                console.error('Error ejecutando script:', e);
                            }
                        });
                    }, 200);
                },
                error: function(xhr, status, error) {
                    $contentWrapper.html('<div class="alert alert-danger"><h4>Error al cargar el contenido</h4><p>Por favor, recarga la página o intenta nuevamente.</p></div>');
                    console.error('Error:', error);
                }
            });
        }

        // Interceptar SOLO el botón de Seguimiento para carga dinámica
        $('.tracking-nav').on('click', function(e) {
            e.preventDefault();
            var url = $(this).attr('href');
            var $link = $(this);
            
            loadContentDynamically(url, $link, 'Cargando panel de seguimiento...');
        });
    });
</script>
