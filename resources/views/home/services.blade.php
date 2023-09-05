<section id="services">

    <div class="overlay"></div>

    <div class="row section-intro">
       <div class="col-twelve">

           <h5>Services</h5>
           <h1>What Can I Do For You?</h1>

           <p class="lead">I'll do great to serve your needs.</p>

       </div>   		
   </div> <!-- /section-intro -->

   <div class="row services-content">

       <div id="owl-slider" class="owl-carousel services-list">
            @foreach ($getService as $item)
            <div class="service">	

                <span class="icon"><i class="icon-{{$item->icon}}"></i></span>            
  
              <div class="service-content">	
  
                   <h3>{{$item->title}}</h3>
  
                  <p class="desc">{{$item->description}}</p>
                   
               </div> 	 
              </div> <!-- /service -->
            @endforeach
      </div> <!-- /services-list -->
       
   </div> <!-- /services-content -->
    
</section> 