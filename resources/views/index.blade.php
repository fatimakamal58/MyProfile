@extends('layouts.main')

@section('content')

	<!-- intro section
   ================================================== -->
   @include('home.intro')
   <!-- /intro -->

   <!-- about section
   ================================================== -->
   @include('home.about')  
   <!-- /about-->    

   <!-- resume Section
   ================================================== -->
   @include('home.resume') 
   <!-- /resume -->

	<!-- Portfolio Section
   ================================================== -->
   @include('home.portfolio') 
   <!-- /portfolio --> 


	
	<!-- services Section
   ================================================== -->
   @include('home.services') 
   <!-- /services -->	

	<!-- stats Section
   ================================================== -->
	@include('home.stats')	
   <!-- /stats -->

	
   <!-- contact
   ================================================== -->
   @include('home.contact') 
   <!-- /contact -->

@endsection