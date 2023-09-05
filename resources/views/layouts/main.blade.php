<!DOCTYPE html>
<!--[if IE 8 ]><html class="no-js oldie ie8" lang="en"> <![endif]-->
<!--[if IE 9 ]><html class="no-js oldie ie9" lang="en"> <![endif]-->
<!--[if (gte IE 9)|!(IE)]><!--><html class="no-js" lang="en"> <!--<![endif]-->
<head>

   <!--- basic page needs
   ================================================== -->
   <meta charset="utf-8">
	<title>FAIMA KAMAL ABOSALB</title>
	<meta name="description" content="">  
	<meta name="author" content="">

   <!-- mobile specific metas
   ================================================== -->
	<meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1">

 	<!-- CSS
   ================================================== -->
   <link rel="stylesheet" href="{{url('public/css/base.css')}}">  
   <link rel="stylesheet" href="{{url('public/css/main.css')}}">
   <link rel="stylesheet" href="{{url('public/css/vendor.css')}}">     

   <!-- script
   ================================================== -->   
	<script src="{{url('public/js/modernizr.js')}}"></script>
	<script src="{{url('public/js/pace.min.js')}}"></script>

   <!-- favicons
	================================================== -->
	<link rel="icon" type="image/png" href="{{url('public/logo.png')}}">

</head>

<body id="top">
    <!-- header 
    ================================================== -->
    @include('layouts._header')
    <!-- /header -->
    <!-- content 
    ================================================== -->
    @yield('content')
    <!-- /content -->
    <!-- footer
   ================================================== -->
   @include('layouts._footer')
   <!-- /footer -->

<div id="preloader"> 
   <div id="loader"></div>
</div> 

<!-- Java Script
================================================== --> 
<script src="{{url('public/js/jquery-2.1.3.min.js')}}"></script>
<script src="{{url('public/js/plugins.js')}}"></script>
<script src="{{url('public/js/main.js')}}"></script>

</body>

</html>