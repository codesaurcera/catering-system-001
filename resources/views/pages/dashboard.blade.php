<!-- layout -->
@extends('layouts.default')
<!-- style -->
@section('css_link')

@endsection
<!-- content -->
@section('page_content')
    @include('components.page-heading')
@endsection
<!-- script -->
@section('page_script')
<script type="module">
    $(document).ready(function(){
        //  $('#downloadServiceReport').click(function(){
        //     $.get(`routes('service.export') `, {
        //         id: 1
        //     }, function(data){
        //         // console.log(data.data);
        //         const titleRow = `${data.title} Requirements A.Y 2023-2024`;
        //         let csvContent = `${titleRow}\n\n`; 
        //         const tableData = data.data;
        //         csvContent += tableData.map((row) => row.join(',')).join('\n'); 
        //         const currentDate = new Date().toISOString().slice(0, 10);
        //         const filename = `${data.title}_report_data_${currentDate}.csv`;

        //         const blob = new Blob([csvContent], { type: 'text/csv' });
        //         const url = window.URL.createObjectURL(blob);

        //         const link = document.createElement('a');
        //         link.href = url;
        //         link.setAttribute('download', filename);

        //         document.body.appendChild(link);
        //         link.click();

        //         document.body.removeChild(link);
        //     });
        // });

        // $('#downloadButton').on('click', function() {
        //     // Sample data, replace with your actual data
        //     const modifiedColumnDwnld = ['Column1', 'Column2']; // Replace with your actual data
        //     const props = {
        //         model: 'your_model', // Replace with your model name
        //         items: [
        //             { column1: 'Data1', column2: 'Data2' },
        //             { column1: 'Data3', column2: 'Data4' }
        //         ],
        //         columnsForDownload: ['column1', 'column2']
        //     };

        //     const headerRow = ['#', ...modifiedColumnDwnld];
        //     const tableData = [headerRow, ...props.items.map((item, rowIndex) => {
        //         const rowData = [rowIndex + 1];
        //         props.columnsForDownload.forEach((column) => {
        //             rowData.push(item[column]);
        //         });
        //         return rowData;
        //     })];

        //     const csvContent = tableData.map((row) => row.join(',')).join('\n');
        //     const currentDate = new Date().toISOString().slice(0, 10);
        //     const filename = `${props.model}_table_data_${currentDate}.csv`;

        //     const blob = new Blob([csvContent], { type: 'text/csv' });
        //     const url = window.URL.createObjectURL(blob);

        //     const link = document.createElement('a');
        //     link.href = url;
        //     link.setAttribute('download', filename);

        //     document.body.appendChild(link);
        //     link.click();

        //     document.body.removeChild(link);
        // });
        
    });
</script>
@endsection