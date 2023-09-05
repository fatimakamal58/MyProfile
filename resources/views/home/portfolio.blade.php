<section id="portfolio">

    <div class="row section-intro">
        <div class="col-twelve">

            <h5>Portfolio</h5>
            <h1>Check Out Some of {{@$getPortfolioContent[0]->portfolio->portfolioName}}.</h1>

            <p class="lead">{{@$getPortfolioContent[0]->portfolio->portfolioIntro}}</p>

        </div>   		
       </div> <!-- /section-intro--> 

    <div class="row portfolio-content">

        <div class="col-twelve">

            <!-- portfolio-wrapper -->
            <div id="folio-wrapper" class="block-1-2 block-mob-full stack">

                @foreach ($getPortfolioContent as $item)
                <div class="bgrid folio-item">
                    <div class="item-wrap">
                        <img src="{{url('public/images/portfolio/'.$item->portfolioImage)}}" alt="{{$item->titel}}">
                        <a href="#modal-{{$item->id}}" class="overlay">	                  	           
                            <div class="folio-item-table">
                                <div class="folio-item-cell">
                                        <h3 class="folio-title">{{$item->titel}}</h3>	     					    
                                            <span class="folio-types">
                                                {{$item->type}}
                                        </span>
                                    </div>	                      	
                            </div>                    
                        </a>
                    </div>	               
                </div> <!-- /folio-item -->
                @endforeach
               

                <!-- modal popups - begin
                    @foreach ($getPortfolioContent as $modal)
                ============================================================= -->
                <div id="modal-{{$modal->id}}" class="popup-modal slider mfp-hide">	

                        <div class="media">
                            <img src="{{url('public/images/portfolio/'.$modal->portfolioImage)}}" alt="{{$item->titel}}" />
                        </div>      	

                    <div class="description-box">
                        <h4>{{$modal->titel}}</h4>		      
                        <p>{{$modal->description}}</p>

                        <div class="categories">{{$modal->type}}</div>			               
                    </div>

                    <div class="link-box">
                        <a href="{{$modal->link}}">Details</a>
                        <a href="#" class="popup-modal-dismiss">Close</a>
                    </div>		      

                </div> <!-- /modal-01 -->


                <!-- modal popups - end
                ============================================================= -->
                @endforeach
            </div> <!-- /portfolio-wrapper --> 

        </div>  <!-- /twelve -->   

    </div> <!-- /portfolio-content --> 
    
</section>