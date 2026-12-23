import "./dataTables.bootstrap5.min.css"
import "./buttons.dataTables.min.css"

import jQuery from "jquery";
window.$ = jQuery;

import JSZip from 'jszip'
window.JSZip = JSZip
//import pdfMake from "pdfmake";
//window.pdfMake = pdfMake;
//import * as pdfFonts from 'pdfmake/build/vfs_fonts';

import DataTable from 'datatables.net-bs5'
import 'datatables.net-buttons-bs5'
//DataTable(window, $)

//import columnVisibility from 'datatables.net-buttons/js/buttons.colVis.js'
// columnVisibility(window, $)
import buttonsHtml5 from 'datatables.net-buttons/js/buttons.html5.js'
import {isNumber} from "chart.js/helpers";
//buttonsHtml5(window, $)
//import buttonsPrint from 'datatables.net-buttons/js/buttons.print.js'
//buttonsPrint(window, $)

$(function() {

	let d = $('.admin_datatable');
	if(d.length > 0){

		// Get config
		const obj = JSON.parse(d.attr('config'));
		const filter = JSON.parse(d.attr('filter'));
		// console.log(filter)
		// console.log(obj)

		// set filter
		$('.filter-js').on('click', function () {
			table.search( '' ).draw();
		});
        // reset filter
        $('.filter-clear-js').on('click', function () {
            let url = window.location.href;

            if (url.indexOf('reset=1') > -1){
                return window.location.href = url;
            }

            if (url.indexOf('?') > -1){
                url += '&reset=1'
            } else {
                url += '?reset=1'
            }
            window.location.href = url;
        });
		// set config
		let columnDefsOption = [];
		if(obj.config){

			for (const [key, value] of Object.entries(obj.config)) {

				for (const [key1 , value1] of Object.entries(value)) {
					if(key1 === 'more'){
						obj.config[key] = Object.assign(value, value1)
					}
				}

				if(value.renderHtml === 'image'){

					columnDefsOption.push({
						'render' : function (data, type, row) {

							if(data == null)
								data = '/static/noimage.png'

							return  "<a href=\"javascript:void(0)\"  data-src='"+data+"' data-bs-toggle=\"modal\" data-bs-target=\"#singleModal\">"+
										"<img src='"+data+"' style=\"height:50px\" >"+
									"</a>";
						},
						'targets' : parseInt(key)
					});
				}

                if(value.renderHtml === 'link'){

                    columnDefsOption.push({
                        'render' : function (data, type, row) {

                            let temp = '';
                            data.forEach(element => {
                                if(typeof value.btnTxt !== 'undefined')
                                    temp += "<a href='"+element+"' target='_blank'>"+value.btnTxt+"</a><br>"
                                else
                                    temp += "<a href='"+element+"' target='_blank'>"+element+"</a><br>"
                            });
                            return  temp;
                        },
                        'targets' : parseInt(key)
                    });
                }

				if(value.renderHtml === 'badge'){

					columnDefsOption.push({
						'render' : function (data, type, row) {

							let temp = '';
							data.forEach(element => {
								temp += "<label class=\"badge "+ element.class + " me-2 \">"+element.data+"</label>"
							});
							return  temp;
						},
						'targets' : parseInt(key)
					});
				}

				if(value.renderHtml === 'switch'){

					columnDefsOption.push({
						'render' : function (data, type, row) {

							let checked = '';
							if(parseInt(data) === 1)
								checked = "checked";
							return  "<div class=\"form-check form-switch\">\n" +
								"<input data-name='"+value.name+"' class=\"form-check-input statusSwitch\" type=\"checkbox\" "+checked+">\n" +
								"<label class=\"form-check-label\" for=\"statusSwitch\">" +
								"</div>";
						},
						'targets' : parseInt(key)
					});
				}
				if(value.renderHtml === 'custom'){

                    columnDefsOption.push({
                        'render' : function (data, type, row) {
                            let cl = 'bg-success';
                            if(data === 'CHƯA XEM' || data === 'Không'){cl = 'bg-danger'}
                            return  "<span class='badge "+ cl +"'>"+data+"</span>";
                        },
                        'targets' : parseInt(key)
                    });
				}

			}

		}
		
		if(typeof obj.autoWidth == "undefined"){
			obj.autoWidth = true;
		}

		// console.log(columnDefsOption)

		// DataTable intinitation
		window.DataTable = DataTable;
		var table = d.DataTable({
			processing: true,
			serverSide: true,
			order: [obj.order],
			ajax: {
				'url': obj.url,
				'data': function (data) {

					let temp = [];
					// set filter
					for (const [key, value] of Object.entries(filter)) {

						// Read values
						let code = $('#'+ value.name).val();
						let type = $('.'+ value.name).attr('data-type');


						if(type == 'select' || type == 'number'){
							// Read values
							code = $('#'+ value.name).val();
						}

						if(type == 'radio'){
							// Read values
							code = $('.'+ value.name + ":checked").val();
						}
						if(type == 'date'){
							// Read values
							let start = $('#'+ value.name + "1").val();
							let end = $('#'+ value.name + "2").val();
							if(start != "" && typeof start !== 'undefined')
								temp.push({ [value.name] : [{'start': start, 'end': end}] });
							continue;
						}

						// Append to data
						if(code != "" && typeof code !== 'undefined'){
							temp.push({ [value.name] : code });
						}

					}
					//console.log(temp);
					data.searchBy = temp;
				},
			},
            layout: {
                topStart: {
                    buttons: ['excelHtml5']
                }
            },
			lengthMenu: [
				// [20, 50, 100,200 ,500 ,1000, -1],
				// [20, 50, 100,200 ,500 ,1000, 'All'],
                [20, 50, 100,200 ,500 ,1000],
                [20, 50, 100,200 ,500 ,1000],
			],
			columns: obj.config,
			columnDefs: columnDefsOption,
			autoWidth: obj.autoWidth,
            "language": {
                "search": "Search (Name | ID):"
            }
		});

		if(typeof obj.export != "undefined"){
            let c = [];
            if(typeof obj.export.excel != "undefined"){
                const d = new Date();
                var datestring = d.getDate()  + "-" + (d.getMonth()+1) + "-" + d.getFullYear() + "-" +
                    d.getHours() + "-" +(d.getMinutes()<10?'0':'') + d.getMinutes() + "-" + (d.getMinutes()<10?'0':'') + d.getMinutes();
                c.push( {
                    "extend": 'excel',
                    "text": obj.export.excel.text,
                    "titleAttr": obj.export.excel.titleAttr,
                    "title": obj.export.excel.title + '-' + datestring,
                    "exportOptions": {
                        "columns": "thead th:not(.noExport)"
                    },
                    "action": newexportaction,
                    customize: function( xlsx ) {
                        var sheet = xlsx.xl.worksheets['sheet1.xml'];
                        // Loop over all cells in sheet
                        $('row c', sheet).each( function () {

                            // if cell starts with http
                            if ( $('is t', this).text().indexOf("http") === 0 ) {

                                // (2.) change the type to `str` which is a formula
                                $(this).attr('t', 'str');
                                //append the formula
                                $(this).append('<f>' + 'HYPERLINK("'+$('is t', this).text()+'","'+$('is t', this).text()+'")'+ '</f>');
                                //remove the inlineStr
                                $('is', this).remove();
                                // (3.) underline
                                $(this).attr( 's', '4' );
                            }
                        });
                    }
                });
            }
			new $.fn.dataTable.Buttons( table, {
				buttons: [
					//obj.export
                    c
				]
			} );
			table.buttons().container().appendTo('#tableActions');
		}

        function newexportaction(e, dt, button, config) {
            var self = this;
            var oldStart = dt.settings()[0]._iDisplayStart;
            dt.one('preXhr', function (e, s, data) {
                // Just this once, load all data from the server...
                data.start = 0;
                data.length = 2147483647;
                dt.one('preDraw', function (e, settings) {
                    // Call the original action function
                    if (button[0].className.indexOf('buttons-copy') >= 0) {
                        $.fn.dataTable.ext.buttons.copyHtml5.action.call(self, e, dt, button, config);
                    } else if (button[0].className.indexOf('buttons-excel') >= 0) {
                        $.fn.dataTable.ext.buttons.excelHtml5.available(dt, config) ?
                            $.fn.dataTable.ext.buttons.excelHtml5.action.call(self, e, dt, button, config) :
                            $.fn.dataTable.ext.buttons.excelFlash.action.call(self, e, dt, button, config);
                    } else if (button[0].className.indexOf('buttons-csv') >= 0) {
                        $.fn.dataTable.ext.buttons.csvHtml5.available(dt, config) ?
                            $.fn.dataTable.ext.buttons.csvHtml5.action.call(self, e, dt, button, config) :
                            $.fn.dataTable.ext.buttons.csvFlash.action.call(self, e, dt, button, config);
                    } else if (button[0].className.indexOf('buttons-pdf') >= 0) {
                        $.fn.dataTable.ext.buttons.pdfHtml5.available(dt, config) ?
                            $.fn.dataTable.ext.buttons.pdfHtml5.action.call(self, e, dt, button, config) :
                            $.fn.dataTable.ext.buttons.pdfFlash.action.call(self, e, dt, button, config);
                    } else if (button[0].className.indexOf('buttons-print') >= 0) {
                        $.fn.dataTable.ext.buttons.print.action(e, dt, button, config);
                    }
                    dt.one('preXhr', function (e, s, data) {
                        // DataTables thinks the first item displayed is index 0, but we're not drawing that.
                        // Set the property to what it was before exporting.
                        settings._iDisplayStart = oldStart;
                        data.start = oldStart;
                    });
                    // Reload the grid with the original page. Otherwise, API functions like table.cell(this) don't work properly.
                    setTimeout(dt.ajax.reload, 0);
                    // Prevent rendering of the full data to the DOM
                    return false;
                });
            });
            // Requery the server with the new one-time export settings
            dt.ajax.reload();
        };
        //For Export Buttons available inside jquery-datatable "server side processing" - End

		/* Formatting function for row details - modify as you need */
		function format(d) {

			for (const [key, value] of Object.entries(d)) {
				if(Array.isArray(value)){
					let temp = '';
					value.forEach(element => {
						temp += "<label class=\"badge "+ element.class + " me-2 \">"+element.data+"</label>"
					});
					return  temp;
				}
			}
		}

		// Add event listener for opening and closing details
		$('.admin_datatable tbody').on('click', 'td.dt-control', function () {
			var tr = $(this).closest('tr');
			var row = table.row(tr);
			if (row.child.isShown()) {
				// This row is already open - close it
				row.child.hide();
				tr.removeClass('shown');
			} else {
				// Open this row
				row.child(format(row.data())).show();
				tr.addClass('shown');
			}
		});

        // delete
        $('.admin_datatable tbody').on('click', '.delete-js', function () {

            let data = table.row( $(this).parents('tr') ).data();
            const response = confirm("Bạn muốn xóa??");

            if (response) {
                $.ajax({
                    type: "DELETE",
                    url: obj.url,
                    dataType: "json",
                    data: {
                        id: $(this).attr('data-id'),
                        "_token": data['token'],
                    },
                    success: function (msg) {
                        if (msg == 1) {
                            alert("Delete thành công!");
                            table.ajax.reload( null, false );
                        } else {
                            alert("error!");
                        }
                    },
                });

            } else {
                // add code if the user pressed the Cancel button
                console.log("Cancel was pressed");
            }


        });

		// event
		$('.admin_datatable tbody').on('click', '.statusSwitch', function () {

			let data = table.row( $(this).parents('tr') ).data();

			$.ajax({
				type: "DELETE",
				url: obj.url,
				dataType: "json",
				data: {
					id: data['id'],
                    name: $(this).attr('data-name'),
					"_token": data['token'],
				},
				success: function (msg) {
					if (msg) {
						alert("Đổi trạng thái thành công!");
						table.ajax.reload( null, false );
					} else {
						alert("error!");
					}
				},
			});

		});

	}
});
