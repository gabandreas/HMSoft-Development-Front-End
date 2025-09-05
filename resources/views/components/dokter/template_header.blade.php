<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>HMSoft - Dokter</title>
    <link rel="stylesheet" type="text/css" href="{{ asset('css-dokter/dashboard.css')}}">
    <link rel="stylesheet" type="text/css" href="{{ asset('bootstrap/css/bootstrap.min.css')}}">
    <link rel="icon" href="/HMS-icon.png" type="image/png" sizes="16x16">
    <link href="https://maxcdn.bootstrapcdn.com/font-awesome/4.2.0/css/font-awesome.min.css" rel="stylesheet" media="screen" />
    <link rel="stylesheet" href="https://pro.fontawesome.com/releases/v5.13.0/css/all.css">
    <link rel='stylesheet' href='https://cdn.jsdelivr.net/npm/sweetalert2@7.12.15/dist/sweetalert2.min.css'>
    <link href="https://maxcdn.bootstrapcdn.com/font-awesome/4.2.0/css/font-awesome.min.css" rel="stylesheet" media="screen" />
     <link rel="stylesheet" type="text/css" href="{{ asset('css-dokter/custom.css')}}">
</head> 


<style>
a,
a:hover,
a:focus {
    color: inherit;
    text-decoration: none;
    transition: all 0.3s;
}

select.select-option:enabled {
  background: #fff;
}
select.select-option:disabled {
  background: #E1E8E8;
}

.text-tosca {
  /* color:  rgba(0, 173, 132, 0.8); */
  color: rgba(0, 173, 132, 1);
}

.btn-tosca{
  background-color: #4F8EFF !important;
  color: #FFF;
  -webkit-text-stroke: 1.00px rgba(0, 0, 0, 0);
  font-size: 16.00px; 
  font-style: normal;
  font-family: source-sans-pro_regular, Arial;
  margin-right: 10px;
  border: 2px solid #4F8EFF !important; 
}
.btn-tosca:hover {
  text-decoration: none;
  color: #333333;
}

.btn-default.active{
  color: white;
  background-color: rgba(0, 173, 132, 1) !important;
  border: 2px solid rgba(0, 173, 132, 1) !important; 
}

dd {
  margin: 0;
  display: inline;
}

dt {
  display: inline-block;
  margin: 0 5px 5px 0;
}

dd:after {
  content: '\a';
  white-space: pre;
}


select.form-control.select-option, option.option{
  box-sizing: border-box;
  -ms-transform: rotate(0.00deg);
  -webkit-transform: rotate(0.00deg);
  transform: rotate(0.00deg);
  -ms-transform-origin: center;
  -webkit-transform-origin: center;
  transform-origin: center;
  opacity: 1;
  cursor: default;
  margin-top: 0.00px;
  margin-right: 0.00px;
  margin-bottom: 0.00px;
  margin-left: 0.00px;
  padding-top: 0.00px;
  padding-right: 0.00px;
  padding-bottom: 0.00px;
  padding-left: 0.00px;
  background-color: rgba(255, 255, 255, 1);
  border-bottom-color: rgba(228, 228, 228, 1);
  border-bottom-style: solid;
  border-bottom-width: 1.50px;
  border-left-color: rgba(228, 228, 228, 1);
  border-left-style: solid;
  border-left-width: 1.50px;
  border-right-color: rgba(228, 228, 228, 1);
  border-right-style: solid;
  border-right-width: 1.50px;
  border-top-color: rgba(228, 228, 228, 1);
  border-top-style: solid;
  border-top-width: 1.50px;
  border-radius: 5px;
  box-shadow: none;
  font-size: 14.00px; 
  font-style: normal;
  font-family: source-sans-pro_regular, Arial;
  line-height: 42.00px;
  height: 40px;
  padding-left: 10px;
}

.slider {
  width: 100%;
  text-align: center;
  overflow: hidden;
}

.slides {
  display: flex;
  
  overflow-x: auto;
  scroll-snap-type: x mandatory;
  
  scroll-behavior: smooth;
  -webkit-overflow-scrolling: touch;
 
  /*
  scroll-snap-points-x: repeat(300px);
  scroll-snap-type: mandatory;
  */
}
.slides::-webkit-scrollbar {
  width: 10px;
  height: 10px;
}
.slides::-webkit-scrollbar-thumb {
  background: rgba(0, 173, 132, 1);
  border-radius: 10px;
}
.slides::-webkit-scrollbar-thumb:hover {
  background: rgba(0, 173, 132, 0.8);
  border-radius: 10px;
  width: 10px;
}
.slides::-webkit-scrollbar-track {
  background: transparent;
}
.slides > div {
  scroll-snap-align: start;
  flex-shrink: 0;
  width: 100%;
  height: 100%;
  margin-right: 50px;
  border-radius: 10px;
  background: none;
  transform-origin: left center;
  transform: scale(1);
  transition: transform 0.5s;
  position: relative;
  /* display: flex; */
  justify-content: center;
  /* align-items: center; */
  /* font-size: 100px; */
}
/* .slides > div:target {
  transform: scale(0.8);
} */


.slider > a {
  display: inline-flex;
  /* width: 1.5rem;
  height: 1.5rem; */
  /* background: white; */
  text-decoration: none;
  align-items: center;
  justify-content: center;
  border: none;
  border-radius: 30px;
  margin: 0 0 0.5rem 0;
  position: relative;
}
.slider > a:active {
  top: 1px;
}
.slider > a:focus {
  background: #000;
}

/* Don't need button navigation */
/* @supports (scroll-snap-type) {
  .slider > a {
    display: none;
  }
} */

/* custom-scroll
*  https://gist.github.com/flekschas/a817fd1a67aaca511964
*  not worked on firefox
*/
::-webkit-scrollbar {
    width: 14px;
    /* height: 0; */
}
::-webkit-scrollbar-thumb {
    height: 6px;
    border: 4px solid rgba(0, 0, 0, 0);  
    background-clip: padding-box;
    -webkit-border-radius: 10px;
    background-color: #9f9f9f;
    -webkit-box-shadow: inset 0 0 0 1px rgba(0, 0, 0, 0.025);
}
::-webkit-scrollbar-button {
    width: 0;
    height: 0;
    display: none;
}
::-webkit-scrollbar-corner {
    background-color: transparent;
}

::-webkit-scrollbar-track {
  background: #fff; 
}

::-webkit-scrollbar-thumb:hover {
    height: 6px;
    border: 4px solid rgba(0, 0, 0, 0); 
    background-clip: padding-box;
    -webkit-border-radius: 10px;
    background-color: rgba(0, 173, 132, 1);
    -webkit-box-shadow: inset 0 0 0 1px rgba(0, 0, 0, 0.025);
}

/* end custom-scroll */
</style>

<body>  
  
  <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
  <!-- <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script> -->
  <!-- <script src="https://code.jquery.com/jquery-1.11.3.min.js"></script> -->
  <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/v/bs4-4.1.1/dt-1.10.18/datatables.min.css" />

  <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
  <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.9.0/js/bootstrap-datepicker.min.js"></script>

  <!-- <script src="bootstrap/js/jquery-3.3.1.min.js"></script> -->
  <script src="https://cdn.datatables.net/1.10.21/js/jquery.dataTables.min.js"></script>
  <script src="https://cdn.datatables.net/1.10.21/js/dataTables.bootstrap4.min.js"></script>
  <script src="https://cdn.datatables.net/fixedcolumns/4.3.0/js/dataTables.fixedColumns.min.js"></script>
  <script src="https://code.jquery.com/ui/1.12.1/jquery-ui.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.16.0/umd/popper.min.js"></script>
  
  <script type="text/javascript">
    var BASE_URL = "";
    var Broadcast = {
            POST : "",
            BROADCAST_URL : "",
            BROADCAST_PORT : "",
            };
  </script> 
  <script type="text/javascript">
      $(function() {
      $('[data-toggle="tooltip"]').tooltip();
      // console.log('test');
    })
  </script>
  <script type="text/javascript" src="{{ asset('/app/Connection2.js')}}"></script>