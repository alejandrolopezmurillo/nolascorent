<!--
██╗  ██╗ █████╗ ███╗   ███╗███████╗████████╗███████╗██████╗     ███████╗ ██████╗ ███████╗████████╗██╗    ██╗ █████╗ ██████╗ ███████╗
██║  ██║██╔══██╗████╗ ████║██╔════╝╚══██╔══╝██╔════╝██╔══██╗    ██╔════╝██╔═══██╗██╔════╝╚══██╔══╝██║    ██║██╔══██╗██╔══██╗██╔════╝
███████║███████║██╔████╔██║███████╗   ██║   █████╗  ██████╔╝    ███████╗██║   ██║█████╗     ██║   ██║ █╗ ██║███████║██████╔╝█████╗  
██╔══██║██╔══██║██║╚██╔╝██║╚════██║   ██║   ██╔══╝  ██╔══██╗    ╚════██║██║   ██║██╔══╝     ██║   ██║███╗██║██╔══██║██╔══██╗██╔══╝  
██║  ██║██║  ██║██║ ╚═╝ ██║███████║   ██║   ███████╗██║  ██║    ███████║╚██████╔╝██║        ██║   ╚███╔███╔╝██║  ██║██║  ██║███████╗
╚═╝  ╚═╝╚═╝  ╚═╝╚═╝     ╚═╝╚══════╝   ╚═╝   ╚══════╝╚═╝  ╚═╝    ╚══════╝ ╚═════╝ ╚═╝        ╚═╝    ╚══╝╚══╝ ╚═╝  ╚═╝╚═╝  ╚═╝╚══════╝
-->
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Nolascorent') }} — Panel de Control</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=plus-jakarta-sans:300,400,500,600,700,800&family=outfit:400,500,600,700,800&display=swap" rel="stylesheet" />

        <script>
            window.dashI18n = {
                es: {
                    dash_badge_live: 'SISTEMA EN VIVO · PRODUCCIÓN',
                    dash_subtitle: 'Resumen de tu portafolio inmobiliario',
                    kpi_occupancy: 'ocupación',
                    act_generate_charges: 'Generar Cobros del Mes',
                    dash_filter_status: 'Filtrar por Estado',
                    dash_status_all: 'Todos los registros',
                    dash_status_available: 'Disponibles (Available)',
                    dash_status_occupied: 'Ocupadas (Occupied)',
                    dash_status_overdue: 'Pagos vencidos',
                    dash_filter_date: 'Rango de Fecha',
                    dash_date_placeholder: 'Selecciona una fecha',
                    dash_filter_apply: 'Aplicar',
                    kpi_properties: 'Propiedades',
                    kpi_occ_short: 'ocup.',
                    kpi_avail_short: 'disp.',
                    kpi_leases: 'Contratos',
                    kpi_active_contracts: 'Vigentes',
                    kpi_tenants: 'Inquilinos',
                    kpi_token_access: 'Con contrato en tus propiedades',
                    kpi_overdue: 'Vencidos',
                    kpi_action_required: 'Acción requerida',
                    kpi_all_current: 'Cartera al día',
                    kpi_pending: 'Pendientes',
                    kpi_awaiting_settlement: 'Por liquidar',
                    kpi_balance: 'Balance Total',
                    kpi_expenses: 'Gastos',
                    kpi_documents: 'Documentos',
                    kpi_maintenance: 'Mantenimiento',
                    kpi_reports: 'Reportes',
                    kpi_due_label: 'Exigible:',
                    act_add_property: '+ Propiedad',
                    act_add_tenant: '+ Inquilino',
                    act_add_lease: '+ Contrato',
                    act_add_payment: '+ Registrar Pago',
                    act_add_doc: '+ Documento',
                    act_view_maintenance: 'Mantenimiento',
                    act_nav_properties: 'Propiedades',
                    act_nav_tenants: 'Inquilinos',
                    act_nav_leases: 'Contratos',
                    act_nav_payments: 'Pagos',
                    act_nav_reports: 'Reportes',
                    act_nav_docs: 'Documentos',
                    dash_recent_payments_title: 'Últimos Pagos Registrados',
                    dash_recent_payments_subtitle: 'Movimientos recientes de recaudación y estado de cartera',
                    dash_view_all_payments: 'Ver todos',
                    tbl_property_lease: 'Inmueble / Contrato',
                    tbl_tenant: 'Arrendatario',
                    tbl_amount: 'Monto',
                    tbl_status: 'Estado',
                    tbl_due_date: 'Vencimiento',
                    tbl_actions: 'Acción',
                    status_paid: 'Pagado',
                    status_partial: 'Parcial',
                    status_pending: 'Pendiente',
                    dash_no_payments: 'No hay pagos registrados aún en el sistema.',
                    dash_recent_leases_title: 'Contratos Recientes',
                    dash_view_all_leases: 'Ver todos',
                    dash_no_leases: 'No hay contratos registrados aún.',
                    dash_health_title: 'Ocupación',
                    dash_occupancy_rate: 'Tasa de Ocupación',
                    dash_stat_total_balance: 'Por cobrar',
                    dash_stat_total_due: 'Total Exigible en Cartera:',
                    dash_btn_audit: 'Conciliación de Cartera',
                    swal_audit_title: 'Balance Consolidado del Portafolio',
                    swal_audit_due: 'Total Exigible:',
                    swal_audit_balance: 'Saldo Pendiente:',
                    swal_filter_applied: 'Filtro Aplicado',
                    props_title: 'Propiedades',
                    props_subtitle: 'Gestión de inmuebles, fotografías reales y asignaciones de contratos',
                    props_btn_new: 'Nueva Propiedad',
                    props_tbl_photo: 'Foto',
                    props_tbl_name: 'Propiedad',
                    props_tbl_location: 'Ubicación',
                    props_tbl_type: 'Tipo',
                    props_tbl_rent: 'Renta',
                    props_tbl_status: 'Estado',
                    props_tbl_actions: 'Acciones',
                    props_status_avail: 'Disponible',
                    props_status_occ: 'Ocupada',
                    props_status_maint: 'Mantenimiento',
                    props_empty_title: 'No tienes propiedades registradas aún.',
                    props_empty_btn: 'Registrar Primera Propiedad',
                    props_create_title: 'Nueva Propiedad',
                    props_create_subtitle: 'Registrar un nuevo inmueble en el catálogo con imagen real',
                    props_edit_title: 'Editar Propiedad',
                    props_edit_subtitle: 'Actualizar información y fotografía real del inmueble',
                    props_lbl_name: 'Nombre de la Propiedad',
                    props_lbl_type: 'Tipo de Inmueble',
                    props_lbl_photo: 'Fotografía Real del Inmueble (Sin fotos demo)',
                    props_lbl_photo_help: 'JPG, PNG, WEBP (Máx. 5MB)',
                    props_photo_dropzone: 'Haz clic para seleccionar o arrastra una imagen real aquí',
                    props_photo_desc: 'Esta foto se mostrará directamente en el landing page y en la administración.',
                    props_photo_current: 'Fotografía actual almacenada:',
                    props_photo_selected: 'Nueva imagen seleccionada:',
                    props_photo_remove: 'Eliminar',
                    props_photo_undo: 'Deshacer',
                    props_photo_remove_warn: 'La imagen actual se eliminará al guardar los cambios.',
                    props_photo_change_btn: 'Subir o reemplazar fotografía',
                    props_lbl_address: 'Dirección Completa',
                    props_lbl_city: 'Ciudad',
                    props_lbl_state: 'Estado / Región',
                    props_lbl_zip: 'Código Postal',
                    props_lbl_rent: 'Renta Mensual ($ USD)',
                    props_lbl_bedrooms: 'Habitaciones',
                    props_lbl_bathrooms: 'Baños',
                    props_lbl_status: 'Estado',
                    props_lbl_description: 'Descripción',
                    props_btn_cancel: 'Cancelar',
                    props_btn_save: 'Guardar Propiedad',
                    props_btn_update: 'Actualizar Propiedad',
                    props_btn_back: 'Volver',
                    props_btn_back_catalog: 'Volver al Catálogo',
                    props_show_no_photo: 'Sin fotografía cargada aún',
                    props_show_upload_btn: 'Subir Foto Real',
                    props_show_leases_title: 'Contratos de Arrendamiento',
                    props_show_maint_title: 'Solicitudes de Mantenimiento',
                    props_show_no_leases: 'No hay contratos registrados para esta propiedad.',
                    props_show_no_maint: 'No hay tickets de mantenimiento pendientes.',
                    props_type_apartment: 'Apartamento',
                    props_type_house: 'Casa',
                    props_type_condo: 'Condominio',
                    props_type_multifamily: 'Multifamiliar',
                    props_type_multifamiliar: 'Multifamiliar',
                    props_type_commercial: 'Comercial',
                    props_type_other: 'Otro',
                    tenants_title: 'Inquilinos',
                    tenants_subtitle: 'Gestión de arrendatarios, asignación de inmuebles y portales de autoservicio',
                    tenants_btn_new: 'Nuevo Inquilino',
                    tenants_stat_total: 'Total Inquilinos',
                    tenants_stat_active: 'Con Contrato Activo',
                    tenants_stat_portals: 'Portales de Acceso',
                    tenants_tbl_tenant: 'Arrendatario',
                    tenants_tbl_contact: 'Contacto',
                    tenants_tbl_lease: 'Propiedad / Contrato',
                    tenants_tbl_portal: 'Portal de Inquilino (Token Seguro)',
                    tenants_tbl_actions: 'Acciones',
                    tenants_no_active_lease: 'Sin contrato activo',
                    tenants_open_portal: 'Abrir Portal',
                    tenants_copy_link: 'Copiar Enlace',
                    tenants_copied: '¡Copiado!',
                    tenants_empty_title: 'No tienes inquilinos registrados aún en tu portafolio.',
                    tenants_empty_btn: 'Registrar Primer Inquilino',
                    leases_title: 'Contratos',
                    leases_subtitle: 'Administración de arrendamientos vigentes, vencimientos y recargos por mora',
                    leases_btn_new: 'Nuevo Contrato',
                    leases_stat_total: 'Total Contratos',
                    leases_stat_active: 'Vigentes',
                    leases_stat_expired: 'Vencidos',
                    leases_tbl_property: 'Inmueble',
                    leases_tbl_tenant: 'Arrendatario',
                    leases_tbl_rent: 'Renta Mensual',
                    leases_tbl_period: 'Vigencia',
                    leases_tbl_late: 'Cláusula de Mora',
                    leases_tbl_status: 'Estado',
                    leases_tbl_actions: 'Acciones',
                    leases_empty_title: 'No hay contratos registrados aún.',
                    leases_empty_btn: 'Crear Primer Contrato',
                    leases_status_active: 'Vigente',
                    leases_status_expired: 'Vencido',
                    leases_status_terminated: 'Finalizado',
                    leases_create_title: 'Nuevo Contrato de Arrendamiento',
                    leases_edit_title: 'Editar Contrato',
                    leases_show_title: 'Expediente del Contrato',
                    payments_title: 'Pagos y Cartera',
                    payments_subtitle: 'Libro mayor de recaudación, estados de cuenta y moras liquidadas',
                    payments_btn_new: 'Registrar Pago',
                    payments_stat_collected: 'Total Recaudado',
                    payments_stat_pending: 'Saldo Exigible',
                    payments_stat_overdue: 'Moras Aplicadas',
                    payments_tbl_lease: 'Contrato / Inmueble',
                    payments_tbl_amount: 'Importe Renta',
                    payments_tbl_due: 'Vencimiento',
                    payments_tbl_paid: 'Fecha de Pago',
                    payments_tbl_late: 'Recargo Mora',
                    payments_tbl_total: 'Total',
                    payments_tbl_status: 'Estado',
                    payments_tbl_actions: 'Acciones',
                    payments_empty_title: 'No hay registros de pagos aún.',
                    payments_empty_btn: 'Registrar Pago',
                    payments_create_title: 'Registrar Nuevo Pago',
                    payments_edit_title: 'Editar Pago',
                    payments_show_title: 'Comprobante de Pago',
                    expenses_title: 'Control de Gastos',
                    expenses_subtitle: 'Registro de egresos operativos, reparaciones, servicios e impuestos por propiedad',
                    expenses_btn_new: 'Registrar Gasto',
                    expenses_stat_total: 'Gastos Históricos',
                    expenses_stat_month: 'Gastos de Este Mes',
                    expenses_stat_filtered: 'Total Filtrado',
                    expenses_tbl_property: 'Propiedad',
                    expenses_tbl_category: 'Categoría',
                    expenses_tbl_date: 'Fecha',
                    expenses_tbl_desc: 'Descripción / Proveedor',
                    expenses_tbl_amount: 'Monto',
                    expenses_tbl_receipt: 'Comprobante',
                    expenses_tbl_actions: 'Acciones',
                    expenses_empty_title: 'No hay gastos registrados.',
                    expenses_empty_btn: 'Registrar Primer Gasto',
                    expenses_filter_all_properties: 'Todas las propiedades',
                    expenses_filter_all_categories: 'Todas las categorías',
                    expenses_filter_apply: 'Filtrar',
                    expenses_filter_clear: 'Limpiar',
                    docs_title: 'Documentos',
                    docs_subtitle: 'Repositorio oficial de contratos, adendas, recibos y notificaciones en PDF',
                    docs_btn_new: 'Generar Documento',
                    docs_tbl_type: 'Tipo de Documento',
                    docs_tbl_lease: 'Contrato',
                    docs_tbl_property: 'Inmueble',
                    docs_tbl_tenant: 'Arrendatario',
                    docs_tbl_date: 'Fecha de Emisión',
                    docs_tbl_actions: 'Acciones',
                    docs_empty_title: 'No hay documentos generados aún.',
                    docs_empty_btn: 'Generar Primer Documento',
                    docs_download: 'Descargar PDF',
                    docs_create_title: 'Generar Nuevo Documento',
                    maint_title: 'Mantenimiento',
                    maint_subtitle: 'Mesa de ayuda técnica, gestión de incidencias y reportes de inquilinos',
                    maint_stat_total: 'Total Solicitudes',
                    maint_stat_pending: 'Pendientes',
                    maint_stat_resolved: 'Resueltas',
                    maint_tbl_title: 'Incidencia / Título',
                    maint_tbl_property: 'Inmueble',
                    maint_tbl_tenant: 'Inquilino',
                    maint_tbl_priority: 'Prioridad',
                    maint_tbl_status: 'Estado',
                    maint_tbl_date: 'Fecha',
                    maint_tbl_actions: 'Acciones',
                    maint_empty_title: 'No hay reportes de mantenimiento.',
                    maint_priority_low: 'Baja',
                    maint_priority_medium: 'Media',
                    maint_priority_high: 'Alta',
                    maint_priority_emergency: 'Emergencia',
                    maint_status_pending: 'Pendiente',
                    maint_status_in_progress: 'En Proceso',
                    maint_status_completed: 'Completado',
                    maint_status_resolved: 'Resuelto',
                    maint_show_title: 'Detalle de Solicitud Técnica',
                    reports_title: 'Reportes Financieros y Operativos',
                    reports_subtitle: 'Compilación y exportación ejecutiva mensual, anual o por rango en formatos PDF y Excel',
                    reports_config_title: 'Consola de Generación de Reportes',
                    reports_type_monthly: 'Reporte Mensual',
                    reports_type_yearly: 'Reporte Anual',
                    reports_type_custom: 'Rango Específico',
                    reports_lbl_month: 'Mes a Evaluar',
                    reports_lbl_year: 'Año Fiscal',
                    reports_lbl_from: 'Fecha Inicial',
                    reports_lbl_to: 'Fecha Final',
                    reports_btn_pdf: 'Descargar PDF',
                    reports_btn_excel: 'Descargar Excel (.xls)',
                    reports_lang_notice: 'El reporte se descargará con la terminología y encabezados traducidos según el idioma activo seleccionado en la cabecera.',
                    reports_preview_title: 'Resumen Consolidado del Mes Actual (Vista Previa)',
                    reports_history_title: 'Historial de Reportes Generados',
                    act_send_email: 'Enviar Correo',
                    dash_email_modal_title: 'Enviar Correo Electrónico',
                    dash_email_modal_subtitle: 'Comunicación oficial y avisos automáticos a inquilinos',
                    dash_email_recipient_type: 'Tipo de Destinatario',
                    dash_email_registered_tenant: 'Inquilino Registrado',
                    dash_email_custom_email: 'Otro Correo',
                    dash_email_select_tenant: 'Seleccionar Inquilino...',
                    dash_email_recipient_email: 'Correo Electrónico',
                    dash_email_recipient_name: 'Nombre Completo',
                    dash_email_template_label: 'Plantilla Rápida',
                    dash_email_tpl_reminder: '⏰ Se Aproxima el Pago',
                    dash_email_tpl_overdue: '⚠️ No ha Pagado (Vencido)',
                    dash_email_tpl_lease: '📋 Renovación Contrato',
                    dash_email_tpl_maint: '🔧 Aviso Mantenimiento',
                    dash_email_tpl_custom: '✉️ Personalizado',
                    dash_email_subject: 'Asunto del Correo',
                    dash_email_message: 'Cuerpo del Mensaje',
                    dash_email_btn_send: 'Enviar Correo',
                    dash_email_btn_cancel: 'Cancelar',
                    act_send_reminders: 'Enviar Recordatorios',
                    act_add_report: '+ Reportes',
                    dash_welcome_greeting: 'Bienvenido(a),',
                    dash_kpi_revenue: 'Cobrado',
                    dash_kpi_expected: 'Renta Mensual Activa',
                    dash_tab_payments: 'Últimos pagos',
                    dash_tab_maintenance: 'Mantenimiento',
                    dash_maint_alert_title: 'Atención Requerida',
                    dash_maint_alert_text: 'solicitudes de mantenimiento abiertas o en proceso',
                    dash_btn_reports: 'Centro de Reportes'
                },
                en: {
                    dash_badge_live: 'LIVE SYSTEM · PRODUCTION',
                    dash_subtitle: 'Your real estate portfolio at a glance',
                    kpi_occupancy: 'occupancy',
                    act_generate_charges: 'Generate Monthly Charges',
                    dash_filter_status: 'Filter by Status',
                    dash_status_all: 'All records',
                    dash_status_available: 'Available Units',
                    dash_status_occupied: 'Occupied Units',
                    dash_status_overdue: 'Overdue Payments',
                    dash_filter_date: 'Date Range',
                    dash_date_placeholder: 'Select a date',
                    dash_filter_apply: 'Apply',
                    kpi_properties: 'Properties',
                    kpi_occ_short: 'occ.',
                    kpi_avail_short: 'avail.',
                    kpi_leases: 'Leases',
                    kpi_active_contracts: 'Active',
                    kpi_tenants: 'Tenants',
                    kpi_token_access: 'With a lease on your properties',
                    kpi_overdue: 'Overdue',
                    kpi_action_required: 'Action required',
                    kpi_all_current: 'Portfolio current',
                    kpi_pending: 'Pending',
                    kpi_awaiting_settlement: 'Awaiting payment',
                    kpi_balance: 'Total Balance',
                    kpi_expenses: 'Expenses',
                    kpi_documents: 'Documents',
                    kpi_maintenance: 'Maintenance',
                    kpi_reports: 'Reports',
                    kpi_due_label: 'Due:',
                    act_add_property: '+ Property',
                    act_add_tenant: '+ Tenant',
                    act_add_lease: '+ Lease',
                    act_add_payment: '+ Payment',
                    act_add_doc: '+ Document',
                    act_view_maintenance: 'Maintenance',
                    act_add_report: '+ Reports',
                    act_nav_properties: 'Properties',
                    act_nav_tenants: 'Tenants',
                    act_nav_leases: 'Leases',
                    act_nav_payments: 'Payments',
                    act_nav_reports: 'Reports',
                    act_nav_docs: 'Documents',
                    dash_welcome_greeting: 'Welcome back,',
                    dash_kpi_revenue: 'Collected',
                    dash_kpi_expected: 'Active Monthly Rent',
                    dash_tab_payments: 'Recent payments',
                    dash_tab_maintenance: 'Maintenance',
                    dash_maint_alert_title: 'Action Required',
                    dash_maint_alert_text: 'open or in-progress maintenance requests',
                    dash_btn_reports: 'Reports Center',
                    dash_recent_payments_title: 'Recent Payment Ledger',
                    dash_recent_payments_subtitle: 'Latest cash flow records and collection statuses',
                    dash_view_all_payments: 'View all',
                    tbl_property_lease: 'Property / Lease',
                    tbl_tenant: 'Tenant',
                    tbl_amount: 'Amount',
                    tbl_status: 'Status',
                    tbl_due_date: 'Due Date',
                    tbl_actions: 'Action',
                    status_paid: 'Paid',
                    status_partial: 'Partial',
                    status_pending: 'Pending',
                    dash_no_payments: 'No payments recorded yet in the database.',
                    dash_recent_leases_title: 'Recent Active Leases',
                    dash_view_all_leases: 'View all',
                    dash_no_leases: 'No leases recorded yet in the database.',
                    dash_health_title: 'Occupancy',
                    dash_occupancy_rate: 'Occupancy Rate',
                    dash_stat_total_balance: 'Outstanding',
                    dash_stat_total_due: 'Total Due across Leases:',
                    dash_btn_audit: 'Portfolio Reconciliation',
                    swal_audit_title: 'Consolidated Portfolio Balance',
                    swal_audit_due: 'Total Due:',
                    swal_audit_balance: 'Outstanding Balance:',
                    swal_filter_applied: 'Filter Applied',
                    props_title: 'Properties',
                    props_subtitle: 'Real estate portfolio management, authentic photography, and lease assignments',
                    props_btn_new: 'New Property',
                    props_tbl_photo: 'Photo',
                    props_tbl_name: 'Property',
                    props_tbl_location: 'Location',
                    props_tbl_type: 'Type',
                    props_tbl_rent: 'Rent',
                    props_tbl_status: 'Status',
                    props_tbl_actions: 'Actions',
                    props_status_avail: 'Available',
                    props_status_occ: 'Occupied',
                    props_status_maint: 'Maintenance',
                    props_empty_title: 'No properties registered yet in your portfolio.',
                    props_empty_btn: 'Add First Property',
                    props_create_title: 'New Property',
                    props_create_subtitle: 'Register a new property into the portfolio with authentic photography',
                    props_edit_title: 'Edit Property',
                    props_edit_subtitle: 'Update property specifications and authentic photography',
                    props_lbl_name: 'Property Name',
                    props_lbl_type: 'Property Type',
                    props_lbl_photo: 'Authentic Property Photography (No demo stock)',
                    props_lbl_photo_help: 'JPG, PNG, WEBP (Max 5MB)',
                    props_photo_dropzone: 'Click to select or drag an authentic property photo here',
                    props_photo_desc: 'This image will be displayed on the public catalog and management portal.',
                    props_photo_current: 'Currently stored photography:',
                    props_photo_selected: 'New image selected:',
                    props_photo_remove: 'Remove',
                    props_photo_undo: 'Undo',
                    props_photo_remove_warn: 'Current image will be deleted upon saving changes.',
                    props_photo_change_btn: 'Upload or replace photo',
                    props_lbl_address: 'Full Street Address',
                    props_lbl_city: 'City',
                    props_lbl_state: 'State / Region',
                    props_lbl_zip: 'Postal / ZIP Code',
                    props_lbl_rent: 'Monthly Rent ($ USD)',
                    props_lbl_bedrooms: 'Bedrooms',
                    props_lbl_bathrooms: 'Bathrooms',
                    props_lbl_status: 'Status',
                    props_lbl_description: 'Description',
                    props_btn_cancel: 'Cancel',
                    props_btn_save: 'Save Property',
                    props_btn_update: 'Update Property',
                    props_btn_back: 'Back',
                    props_btn_back_catalog: 'Back to Properties',
                    props_show_no_photo: 'No photo uploaded yet',
                    props_show_upload_btn: 'Upload Real Photo',
                    props_show_leases_title: 'Lease Agreements',
                    props_show_maint_title: 'Maintenance Requests',
                    props_show_no_leases: 'No leases registered for this property yet.',
                    props_show_no_maint: 'No pending maintenance tickets.',
                    props_type_apartment: 'Apartment',
                    props_type_house: 'House',
                    props_type_condo: 'Condo',
                    props_type_multifamily: 'Multi-family',
                    props_type_multifamiliar: 'Multi-family',
                    props_type_commercial: 'Commercial',
                    props_type_other: 'Other',
                    tenants_title: 'Tenants',
                    tenants_subtitle: 'Tenant roster management, unit assignments, and digital self-service portals',
                    tenants_btn_new: 'New Tenant',
                    tenants_stat_total: 'Total Tenants',
                    tenants_stat_active: 'Active Leases',
                    tenants_stat_portals: 'Portal Access',
                    tenants_tbl_tenant: 'Tenant',
                    tenants_tbl_contact: 'Contact',
                    tenants_tbl_lease: 'Assigned Property / Lease',
                    tenants_tbl_portal: 'Tenant Portal (Secure Token)',
                    tenants_tbl_actions: 'Actions',
                    tenants_no_active_lease: 'No active lease',
                    tenants_open_portal: 'Open Portal',
                    tenants_copy_link: 'Copy Link',
                    tenants_copied: 'Copied!',
                    tenants_empty_title: 'No tenants registered yet in your portfolio.',
                    tenants_empty_btn: 'Register First Tenant',
                    leases_title: 'Leases',
                    leases_subtitle: 'Active lease management, contract renewals, and automated late fees',
                    leases_btn_new: 'New Lease',
                    leases_stat_total: 'Total Leases',
                    leases_stat_active: 'Active',
                    leases_stat_expired: 'Expired',
                    leases_tbl_property: 'Property',
                    leases_tbl_tenant: 'Tenant',
                    leases_tbl_rent: 'Monthly Rent',
                    leases_tbl_period: 'Term Period',
                    leases_tbl_late: 'Late Fee Policy',
                    leases_tbl_status: 'Status',
                    leases_tbl_actions: 'Actions',
                    leases_empty_title: 'No leases registered yet in your portfolio.',
                    leases_empty_btn: 'Create First Lease',
                    leases_status_active: 'Active',
                    leases_status_expired: 'Expired',
                    leases_status_terminated: 'Terminated',
                    leases_create_title: 'New Lease Agreement',
                    leases_edit_title: 'Edit Lease',
                    leases_show_title: 'Lease Agreement File',
                    payments_title: 'Payments & Ledger',
                    payments_subtitle: 'Cash flow collection ledger, billing statements, and settlement status',
                    payments_btn_new: 'New Payment',
                    payments_stat_collected: 'Total Collected',
                    payments_stat_pending: 'Outstanding Due',
                    payments_stat_overdue: 'Late Fees Settled',
                    payments_tbl_lease: 'Lease / Property',
                    payments_tbl_amount: 'Rent Amount',
                    payments_tbl_due: 'Due Date',
                    payments_tbl_paid: 'Payment Date',
                    payments_tbl_late: 'Late Fee',
                    payments_tbl_total: 'Total',
                    payments_tbl_status: 'Status',
                    payments_tbl_actions: 'Actions',
                    payments_empty_title: 'No payment records found.',
                    payments_empty_btn: 'Record First Payment',
                    payments_create_title: 'Record New Payment',
                    payments_edit_title: 'Edit Payment Record',
                    payments_show_title: 'Payment Receipt Voucher',
                    expenses_title: 'Expense Management',
                    expenses_subtitle: 'Operating expenses, repairs, utilities, and tax tracking per property',
                    expenses_btn_new: 'Log Expense',
                    expenses_stat_total: 'All-Time Expenses',
                    expenses_stat_month: 'This Month Expenses',
                    expenses_stat_filtered: 'Filtered Total',
                    expenses_tbl_property: 'Property',
                    expenses_tbl_category: 'Category',
                    expenses_tbl_date: 'Date',
                    expenses_tbl_desc: 'Description / Vendor',
                    expenses_tbl_amount: 'Amount',
                    expenses_tbl_receipt: 'Receipt',
                    expenses_tbl_actions: 'Actions',
                    expenses_empty_title: 'No expenses recorded yet.',
                    expenses_empty_btn: 'Log First Expense',
                    expenses_filter_all_properties: 'All properties',
                    expenses_filter_all_categories: 'All categories',
                    expenses_filter_apply: 'Filter',
                    expenses_filter_clear: 'Clear',
                    docs_title: 'Documents',
                    docs_subtitle: 'Official legal repository of PDF leases, addenda, receipts, and notices',
                    docs_btn_new: 'Generate Document',
                    docs_tbl_type: 'Document Type',
                    docs_tbl_lease: 'Lease',
                    docs_tbl_property: 'Property',
                    docs_tbl_tenant: 'Tenant',
                    docs_tbl_date: 'Issue Date',
                    docs_tbl_actions: 'Actions',
                    docs_empty_title: 'No documents generated yet.',
                    docs_empty_btn: 'Generate First Document',
                    docs_download: 'Download PDF',
                    docs_create_title: 'Generate New Document',
                    maint_title: 'Maintenance',
                    maint_subtitle: 'Technical helpdesk, incident tracking, and tenant service requests',
                    maint_stat_total: 'Total Requests',
                    maint_stat_pending: 'Pending',
                    maint_stat_resolved: 'Resolved',
                    maint_tbl_title: 'Issue / Title',
                    maint_tbl_property: 'Property',
                    maint_tbl_tenant: 'Tenant',
                    maint_tbl_priority: 'Priority',
                    maint_tbl_status: 'Status',
                    maint_tbl_date: 'Date',
                    maint_tbl_actions: 'Actions',
                    maint_empty_title: 'No maintenance requests found.',
                    maint_priority_low: 'Low',
                    maint_priority_medium: 'Medium',
                    maint_priority_high: 'High',
                    maint_priority_emergency: 'Emergency',
                    maint_status_pending: 'Pending',
                    maint_status_in_progress: 'In Progress',
                    maint_status_completed: 'Completed',
                    maint_status_resolved: 'Resolved',
                    maint_show_title: 'Technical Service Request Details',
                    reports_title: 'Financial & Operational Reports',
                    reports_subtitle: 'Executive compilation and export (monthly, yearly, or custom date range) in PDF and Excel',
                    reports_config_title: 'Report Generation Console',
                    reports_type_monthly: 'Monthly Report',
                    reports_type_yearly: 'Yearly Report',
                    reports_type_custom: 'Custom Range',
                    reports_lbl_month: 'Target Month',
                    reports_lbl_year: 'Fiscal Year',
                    reports_lbl_from: 'Start Date',
                    reports_lbl_to: 'End Date',
                    reports_btn_pdf: 'Download PDF',
                    reports_btn_excel: 'Download Excel (.xls)',
                    reports_lang_notice: 'The report will download with terminology, tables, and headers matching your currently selected language in the header.',
                    reports_preview_title: 'Current Month Consolidated Summary (Live Preview)',
                    reports_history_title: 'Generated Reports Archive',
                    act_send_email: 'Send Email',
                    dash_email_modal_title: 'Send Email Notification',
                    dash_email_modal_subtitle: 'Official communication and automated notices to tenants',
                    dash_email_recipient_type: 'Recipient Type',
                    dash_email_registered_tenant: 'Registered Tenant',
                    dash_email_custom_email: 'Custom Email',
                    dash_email_select_tenant: 'Select Tenant...',
                    dash_email_recipient_email: 'Email Address',
                    dash_email_recipient_name: 'Full Name',
                    dash_email_template_label: 'Quick Template',
                    dash_email_tpl_reminder: '⏰ Payment Approaching',
                    dash_email_tpl_overdue: '⚠️ Has Not Paid (Past Due)',
                    dash_email_tpl_lease: '📋 Lease Renewal',
                    dash_email_tpl_maint: '🔧 Maintenance Notice',
                    dash_email_tpl_custom: '✉️ Custom',
                    dash_email_subject: 'Email Subject',
                    dash_email_message: 'Message Body',
                    dash_email_btn_send: 'Send Email',
                    dash_email_btn_cancel: 'Cancel',
                    act_send_reminders: 'Send Reminders'
                }
            };
            window.t = function(key) {
                const lang = localStorage.getItem('nolascorent_lang') || 'es';
                const dict = (window.dashI18n && window.dashI18n[lang]) || (window.dashI18n && window.dashI18n['es']) || {};
                return dict[key] || key;
            };
        </script>

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])

        <style>
            :root {
                --brand-primary: #12343b;
                --brand-primary-hover: #0c262c;
                --brand-accent: #10b981;
                --brand-dark: #090d16;
                --brand-navy: #0f172a;
            }
            body {
                font-family: 'Plus Jakarta Sans', sans-serif;
            }
            .heading-font {
                font-family: 'Outfit', sans-serif;
            }
            .odometer {
                font-family: 'Outfit', sans-serif !important;
                font-weight: 600;
            }
            .live-dot {
                width: 8px;
                height: 8px;
                border-radius: 50%;
                background-color: #10b981;
                display: inline-block;
                box-shadow: 0 0 0 0 rgba(16, 185, 129, 0.7);
                animation: pulse-green 2s infinite;
            }
            @keyframes pulse-green {
                0% { transform: scale(0.95); box-shadow: 0 0 0 0 rgba(16, 185, 129, 0.7); }
                70% { transform: scale(1); box-shadow: 0 0 0 8px rgba(16, 185, 129, 0); }
                100% { transform: scale(0.95); box-shadow: 0 0 0 0 rgba(16, 185, 129, 0); }
            }
            .lang-toggle-btn {
                background: #ffffff;
                border: 1px solid #e2e8f0;
                border-radius: 9999px;
                padding: 4px 6px;
                display: inline-flex;
                align-items: center;
                gap: 2px;
                cursor: pointer;
                user-select: none;
                transition: all 0.2s ease;
            }
            .lang-option {
                padding: 3px 8px;
                border-radius: 9999px;
                font-size: 0.72rem;
                font-weight: 700;
                transition: all 0.2s ease;
                color: #64748b;
            }
            .lang-option.active {
                background: #0f172a;
                color: #ffffff;
                box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
            }

            /* Global Responsive Tables & Anti-Overflow Protection */
            main, .flex-1, .row, [class*="col-"] {
                min-width: 0;
            }
            .table-responsive {
                display: block;
                width: 100%;
                max-width: 100%;
                min-width: 0;
                overflow-x: auto;
                -webkit-overflow-scrolling: touch;
                border-radius: 0.75rem;
                position: relative;
            }
            .table-responsive > .table {
                width: 100%;
                margin-bottom: 0;
            }
            @media (max-width: 991.98px) {
                .table-responsive > .table {
                    min-width: 660px;
                }
            }
            .table th, .table td {
                white-space: nowrap;
                vertical-align: middle;
            }
            .table td.allow-wrap, .table th.allow-wrap {
                white-space: normal;
            }
            /* Smooth Scrollbar for Mobile Tables */
            .table-responsive::-webkit-scrollbar {
                height: 5px;
            }
            .table-responsive::-webkit-scrollbar-track {
                background: #f8fafc;
                border-radius: 10px;
            }
            .table-responsive::-webkit-scrollbar-thumb {
                background: #cbd5e1;
                border-radius: 10px;
            }
            .table-responsive::-webkit-scrollbar-thumb:hover {
                background: #94a3b8;
            }
            .table-mobile-hint {
                display: flex;
                align-items: center;
                gap: 6px;
                padding: 6px 16px;
                background-color: #f8fafc;
                border-bottom: 1px solid #f1f5f9;
                font-size: 0.7rem;
                color: #64748b;
                user-select: none;
            }
            @media (min-width: 992px) {
                .table-mobile-hint {
                    display: none !important;
                }
            }

            /* Clickable Table Rows with Visual Feedback */
            .clickable-row {
                cursor: pointer;
                transition: background-color 0.15s ease-in-out, transform 0.1s ease-in-out;
            }
            .clickable-row:hover {
                background-color: #f1f5f9 !important;
            }
            .clickable-row:hover > td {
                background-color: transparent !important;
            }
            .clickable-row:active {
                background-color: #e2e8f0 !important;
            }
        </style>
        <x-ui-styles />
        <x-app-theme />
    </head>
    <body class="nr-app font-sans antialiased bg-slate-50 text-slate-900 min-h-full"
          x-data="{
              sidebarOpen: false,
              currentLang: localStorage.getItem('nolascorent_lang') || 'es',
              toggleAppLanguage() {
                  this.currentLang = this.currentLang === 'es' ? 'en' : 'es';
                  localStorage.setItem('nolascorent_lang', this.currentLang);
                  window.dispatchEvent(new CustomEvent('lang-changed', { detail: { lang: this.currentLang } }));
              },
              t(key) {
                  const dict = (window.dashI18n && window.dashI18n[this.currentLang]) || (window.dashI18n && window.dashI18n['es']) || {};
                  return dict[key] || key;
              }
          }">
        <div class="min-h-screen bg-slate-50 dark:bg-gray-900">
            <!-- Sidebar Navigation (Desktop Sidebar & Mobile Drawer) -->
            @include('layouts.navigation')

            <!-- Main Content Canvas (Offset by lg:pl-64 for permanent desktop sidebar) -->
            <div class="lg:pl-64 flex flex-col min-h-screen">
                <!-- Sticky Top Header (Positioned perfectly inside canvas) -->
                <header class="sticky top-0 z-20 flex h-16 shrink-0 items-center justify-between border-b border-slate-200 bg-white/95 px-4 sm:px-6 lg:px-8 backdrop-blur-md shadow-2xs">
                    <!-- Left: Hamburger (Mobile) & Platform Status -->
                    <div class="flex items-center gap-3">
                        <!-- Mobile Hamburger Toggle Button -->
                        <button type="button" @click="sidebarOpen = true"
                                class="lg:hidden p-2 rounded-lg text-slate-600 hover:bg-slate-100 hover:text-slate-900 focus:outline-none transition"
                                aria-label="Abrir menú">
                            <i class="fa-solid fa-bars text-xl"></i>
                        </button>

                        <!-- Mobile Brand Logo -->
                        <div class="lg:hidden flex items-center gap-2">
                            <div class="w-8 h-8 rounded-lg bg-indigo-600 text-white flex items-center justify-center shadow-xs">
                                <i class="fa-solid fa-city text-xs"></i>
                            </div>
                            <span class="heading-font font-bold text-slate-900 text-base">Nolasco<span class="nr-brand-rent">rent</span></span>
                        </div>

                        <!-- Desktop Platform Breadcrumb & Live Status -->
                        <div class="hidden lg:flex items-center gap-3 text-sm">
                            <div class="flex items-center gap-2 text-slate-500">
                                <i class="fa-solid fa-building-user text-indigo-600"></i>
                                <span class="font-semibold text-slate-900 dark:text-white" x-text="currentLang === 'es' ? 'Portal de Gestión' : 'Management Portal'">Portal de Gestión</span>
                            </div>
                        </div>
                    </div>

                    <!-- Right Controls: Live Clock, Bilingual Toggle & User Menu -->
                    <div class="flex items-center gap-2 sm:gap-3">
                        <!-- Bilingual Switcher Toggle -->
                        <div class="lang-toggle-btn" @click="toggleAppLanguage()" role="button" :title="currentLang === 'es' ? 'Switch to English' : 'Cambiar a Español'">
                            <span class="lang-option" :class="{ 'active': currentLang === 'es' }">ES</span>
                            <span class="lang-option" :class="{ 'active': currentLang === 'en' }">EN</span>
                        </div>

                        <!-- User Profile Dropdown -->
                        <x-dropdown align="right" width="48">
                            <x-slot name="trigger">
                                <button class="inline-flex items-center px-2.5 py-1.5 border border-slate-200 text-xs font-semibold rounded-lg text-slate-700 bg-white hover:bg-slate-50 focus:outline-none transition shadow-2xs">
                                    <div class="w-6 h-6 rounded-full bg-indigo-600 text-white flex items-center justify-center font-bold me-2 text-xs">
                                        {{ substr(Auth::user()->name, 0, 1) }}
                                    </div>
                                    <span class="hidden sm:inline-block truncate" style="max-width: 120px;">{{ Auth::user()->name }}</span>
                                    <i class="fa-solid fa-chevron-down ms-1 text-xs text-slate-400"></i>
                                </button>
                            </x-slot>

                            <x-slot name="content">
                                <div class="px-4 py-2 border-b border-slate-100 text-xs text-slate-500">
                                    <div class="font-bold text-slate-900">{{ Auth::user()->name }}</div>
                                    <div class="truncate">{{ Auth::user()->email }}</div>
                                </div>

                                <x-dropdown-link :href="route('profile.edit')" class="text-xs">
                                    <i class="fa-solid fa-id-card me-1.5 text-slate-400"></i>
                                    <span x-text="currentLang === 'es' ? 'Mi Perfil' : 'Profile'">Mi Perfil</span>
                                </x-dropdown-link>

                                <!-- Authentication -->
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <x-dropdown-link :href="route('logout')"
                                            onclick="event.preventDefault(); this.closest('form').submit();" class="text-xs text-rose-600">
                                        <i class="fa-solid fa-right-from-bracket me-1.5"></i>
                                        <span x-text="currentLang === 'es' ? 'Cerrar Sesión' : 'Log Out'">Cerrar Sesión</span>
                                    </x-dropdown-link>
                                </form>
                            </x-slot>
                        </x-dropdown>
                    </div>
                </header>

                <!-- Page Subheader (for resource views that provide $header) -->
                @isset($header)
                    <div class="nr-page-header bg-white dark:bg-gray-800 border-b border-slate-200 dark:border-gray-700 px-4 sm:px-6 lg:px-8 py-3.5 shadow-2xs">
                        {{ $header }}
                    </div>
                @endisset

                @auth
                    @if(auth()->user()->shouldChangePassword() && ! request()->routeIs('profile.edit'))
                        <div class="nr-password-notice" role="status">
                            <i class="fa-solid fa-shield-halved" aria-hidden="true"></i>
                            <div class="flex-1 min-w-0">
                                <strong x-text="currentLang === 'es' ? 'Por su seguridad, cambie su contraseña.' : 'For your security, please change your password.'">Por su seguridad, cambie su contraseña.</strong>
                                <span x-text="currentLang === 'es' ? '{{ auth()->user()->password_changed_at ? 'Su contraseña tiene más de '.config('auth.password_max_age_days').' días.' : 'Le pedimos a todos los usuarios actualizarla.' }}' : '{{ auth()->user()->password_changed_at ? 'Your password is more than '.config('auth.password_max_age_days').' days old.' : 'We are asking every user to update it.' }}'">{{ auth()->user()->password_changed_at ? 'Su contraseña tiene más de '.config('auth.password_max_age_days').' días.' : 'Le pedimos a todos los usuarios actualizarla.' }}</span>
                            </div>
                            <a href="{{ route('profile.edit') }}#password" class="nr-password-notice-btn" x-text="currentLang === 'es' ? 'Cambiar contraseña' : 'Change password'">Cambiar contraseña</a>
                        </div>
                    @endif
                @endauth

                <!-- Main Content Slot -->
                <main class="flex-1 pb-20 lg:pb-0">
                    {{ $slot }}
                </main>

                <!-- Footer -->
                <footer class="py-4 px-4 sm:px-6 lg:px-8 border-t border-slate-200 dark:border-gray-700 text-center text-xs text-slate-400 bg-white dark:bg-gray-800 mb-16 lg:mb-0">
                    &copy; {{ date('Y') }} Nolascorent. <x-tr es="Todos los derechos reservados." en="All rights reserved." />
                </footer>
            </div>
        </div>

        <!-- Mobile App-Style Fixed Bottom Dock -->
        <nav class="lg:hidden fixed bottom-0 inset-x-0 z-40 bg-slate-900/95 backdrop-blur-md border-t border-slate-800 text-white shadow-2xl transition-all"
             style="padding-bottom: env(safe-area-inset-bottom, 6px);"
             aria-label="Navegación Móvil">
            <div class="grid grid-cols-5 h-16 items-center px-1">
                <!-- 1. Dashboard -->
                <a href="{{ route('dashboard') }}"
                   class="flex flex-col items-center justify-center py-1 text-decoration-none transition relative {{ request()->routeIs('dashboard') ? 'text-indigo-400 font-bold' : 'text-slate-400 hover:text-slate-200' }}">
                    @if(request()->routeIs('dashboard'))
                        <span class="absolute top-0 inset-x-3 h-0.5 bg-indigo-500 rounded-full shadow-[0_0_8px_rgba(99,102,241,0.8)]"></span>
                    @endif
                    <i class="fa-solid fa-gauge-high text-lg mb-0.5 {{ request()->routeIs('dashboard') ? 'scale-110' : '' }} transition"></i>
                    <span class="text-[10px] tracking-tight leading-tight" x-text="currentLang === 'es' ? 'Inicio' : 'Home'">Inicio</span>
                </a>

                <!-- 2. Propiedades -->
                <a href="{{ route('properties.index') }}"
                   class="flex flex-col items-center justify-center py-1 text-decoration-none transition relative {{ request()->routeIs('properties.*') ? 'text-indigo-400 font-bold' : 'text-slate-400 hover:text-slate-200' }}">
                    @if(request()->routeIs('properties.*'))
                        <span class="absolute top-0 inset-x-3 h-0.5 bg-indigo-500 rounded-full shadow-[0_0_8px_rgba(99,102,241,0.8)]"></span>
                    @endif
                    <i class="fa-solid fa-building text-lg mb-0.5 {{ request()->routeIs('properties.*') ? 'scale-110' : '' }} transition"></i>
                    <span class="text-[10px] tracking-tight leading-tight" x-text="currentLang === 'es' ? 'Inmuebles' : 'Properties'">Inmuebles</span>
                </a>

                <!-- 3. Contratos -->
                <a href="{{ route('leases.index') }}"
                   class="flex flex-col items-center justify-center py-1 text-decoration-none transition relative {{ request()->routeIs('leases.*') ? 'text-indigo-400 font-bold' : 'text-slate-400 hover:text-slate-200' }}">
                    @if(request()->routeIs('leases.*'))
                        <span class="absolute top-0 inset-x-3 h-0.5 bg-indigo-500 rounded-full shadow-[0_0_8px_rgba(99,102,241,0.8)]"></span>
                    @endif
                    <i class="fa-solid fa-file-signature text-lg mb-0.5 {{ request()->routeIs('leases.*') ? 'scale-110' : '' }} transition"></i>
                    <span class="text-[10px] tracking-tight leading-tight" x-text="currentLang === 'es' ? 'Contratos' : 'Leases'">Contratos</span>
                </a>

                <!-- 4. Pagos -->
                <a href="{{ route('payments.index') }}"
                   class="flex flex-col items-center justify-center py-1 text-decoration-none transition relative {{ request()->routeIs('payments.*') ? 'text-indigo-400 font-bold' : 'text-slate-400 hover:text-slate-200' }}">
                    @if(request()->routeIs('payments.*'))
                        <span class="absolute top-0 inset-x-3 h-0.5 bg-indigo-500 rounded-full shadow-[0_0_8px_rgba(99,102,241,0.8)]"></span>
                    @endif
                    <i class="fa-solid fa-money-bill-wave text-lg mb-0.5 {{ request()->routeIs('payments.*') ? 'scale-110' : '' }} transition"></i>
                    <span class="text-[10px] tracking-tight leading-tight" x-text="currentLang === 'es' ? 'Pagos' : 'Payments'">Pagos</span>
                </a>

                <!-- 5. Más / Menú Lateral -->
                <button type="button" @click="sidebarOpen = true"
                        class="flex flex-col items-center justify-center py-1 text-decoration-none transition relative text-slate-400 hover:text-white focus:outline-none">
                    <i class="fa-solid fa-bars text-lg mb-0.5"></i>
                    <span class="text-[10px] tracking-tight leading-tight" x-text="currentLang === 'es' ? 'Más' : 'More'">Más</span>
                </button>
            </div>
        </nav>
    </body>
</html>
