import DataTable from 'datatables.net-bs5';

const roomsTable = document.getElementById('roomsTable');
if (roomsTable) {
    new DataTable(roomsTable, {
        serverSide: true,
        processing: true,
        ajax: '/admin/rooms-data',
        columns: [
            { data: 'id', name: 'id', visible: false },
            { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false },
            { data: 'room_number', name: 'room_number' },
            { data: 'room_type_name', name: 'roomType.name', orderable: false },
            { data: 'floor', name: 'floor' },
            { data: 'formatted_price', name: 'price' },
            { data: 'status_badge', name: 'status' },
            { data: 'active_tenant_name', name: 'active_tenant_name', orderable: false, searchable: false },
            { data: 'actions', name: 'actions', orderable: false, searchable: false },
        ],
        order: [[2, 'asc']],
        lengthMenu: [10, 25, 50, { label: 'Semua', value: -1 }],
    });
}

const tenantsTable = document.getElementById('tenantsTable');
if (tenantsTable) {
    new DataTable(tenantsTable, {
        serverSide: true,
        processing: true,
        ajax: '/admin/tenants-data',
        columns: [
            { data: 'id', name: 'id', visible: false },
            { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false },
            { data: 'name', name: 'name' },
            { data: 'phone', name: 'phone' },
            { data: 'room_label', name: 'room.room_number', orderable: false },
            { data: 'period', name: 'check_in_date' },
            { data: 'status_badge', name: 'status' },
            { data: 'actions', name: 'actions', orderable: false, searchable: false },
        ],
        order: [[0, 'desc']],
        lengthMenu: [10, 25, 50, { label: 'Semua', value: -1 }],
    });
}

const paymentsTable = document.getElementById('paymentsTable');
if (paymentsTable) {
    new DataTable(paymentsTable, {
        serverSide: true,
        processing: true,
        ajax: '/admin/payments-data',
        columns: [
            { data: 'id', name: 'id', visible: false },
            { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false },
            { data: 'invoice_number', name: 'invoice_number' },
            { data: 'tenant_name', name: 'tenant.name', orderable: false },
            { data: 'room_number', name: 'room.room_number', orderable: false },
            { data: 'month_label', name: 'billing_month' },
            { data: 'formatted_amount', name: 'amount' },
            { data: 'status_badge', name: 'status' },
            { data: 'actions', name: 'actions', orderable: false, searchable: false },
        ],
        order: [[0, 'desc']],
        lengthMenu: [10, 25, 50, { label: 'Semua', value: -1 }],
    });
}

const complaintsTable = document.getElementById('complaintsTable');
if (complaintsTable) {
    new DataTable(complaintsTable, {
        serverSide: true,
        processing: true,
        ajax: '/admin/complaints-data',
        columns: [
            { data: 'id', name: 'id', visible: false },
            { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false },
            { data: 'ticket_number', name: 'ticket_number' },
            { data: 'room_number', name: 'room.room_number', orderable: false },
            { data: 'reporter_name', name: 'reporter_name', orderable: false, searchable: false },
            { data: 'category', name: 'category' },
            { data: 'title', name: 'title' },
            { data: 'created_label', name: 'created_at' },
            { data: 'status_badge', name: 'status' },
            { data: 'actions', name: 'actions', orderable: false, searchable: false },
        ],
        order: [[0, 'desc']],
        lengthMenu: [10, 25, 50, { label: 'Semua', value: -1 }],
    });
}

