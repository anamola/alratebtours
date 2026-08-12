(function ($) {
    'use strict';

    if (!$ || !$.fn.dataTable) {
        return;
    }

    var dtApi = $.fn.dataTable;
    var dtLang = {
        sProcessing: 'جاري التحميل...',
        sLengthMenu: 'عرض _MENU_ سجل',
        sZeroRecords: 'لا توجد نتائج مطابقة',
        sInfo: 'عرض _START_ إلى _END_ من _TOTAL_ سجل',
        sInfoEmpty: 'لا توجد سجلات',
        sInfoFiltered: '(تمت تصفية _MAX_ سجل)',
        sSearch: 'بحث:',
        sSearchPlaceholder: 'ابحث في الجدول...',
        oPaginate: {
            sFirst: 'الأول',
            sPrevious: 'السابق',
            sNext: 'التالي',
            sLast: 'الأخير'
        },
        sEmptyTable: 'لا توجد بيانات في الجدول'
    };

    function initAdminTables() {
        $('.admin-datatable').each(function () {
            var table = this;

            if (dtApi.isDataTable(table)) {
                return;
            }

            var $table = $(table);
            var orderCol = $table.data('order-col');
            var orderDir = $table.data('order-dir') || 'asc';
            var noSort = $table.data('no-sort');

            var options = {
                language: dtLang,
                responsive: true,
                autoWidth: false,
                scrollX: true,
                pageLength: 25,
                lengthMenu: [[10, 25, 50, 100, -1], [10, 25, 50, 100, 'الكل']],
                dom: '<"dt-toolbar row mb-2"<"col-sm-12 col-md-6"l><"col-sm-12 col-md-6"f>>rt<"dt-footer row mt-2"<"col-sm-12 col-md-5"i><"col-sm-12 col-md-7"p>>',
                initComplete: function () {
                    var $wrapper = $table.closest('.dataTables_wrapper');
                    $wrapper.find('.dataTables_filter input').addClass('form-control form-control-sm');
                    $wrapper.find('.dataTables_length select').addClass('custom-select custom-select-sm');
                }
            };

            if (orderCol !== undefined && orderCol !== '') {
                options.order = [[parseInt(orderCol, 10), orderDir]];
            }

            if (noSort !== undefined && noSort !== '') {
                options.columnDefs = [{
                    orderable: false,
                    targets: String(noSort).split(',').map(function (v) {
                        return parseInt(v, 10);
                    })
                }];
            }

            try {
                $table.DataTable(options);
            } catch (e) {
                console.error('DataTables init failed:', e);
            }
        });
    }

    $(document).ready(initAdminTables);
    $(document).on('init.dt', function () {
        // re-run if needed after dynamic content
    });

})(window.jQuery);
