@inject('carbon', 'Carbon\Carbon')
<section id="resume" class="grey-section"> 
    <div class="row section-intro">
        <div class="col-twelve">

            <h5>Resume</h5>
            <h1>{{@$getWorkExperience[0]->resum->title}}</h1>

            <p class="lead">{{@$getWorkExperience[0]->resum->intro}}</p>

        </div>   		
       </div> <!-- /section-intro--> 

    <div class="row resume-timeline">

        <div class="col-twelve resume-header">

            <h2>Work Experience</h2>

        </div> <!-- /resume-header -->

        <div class="col-twelve">

            <div class="timeline-wrap">
                @foreach ($getWorkExperience as $item)
                <div class="timeline-block">

                    <div class="timeline-ico">
                        <i class="fa fa-briefcase"></i>
                    </div>

                    <div class="timeline-header">
                        <h3>{{$item->jotTitle}} </h3>
                        <p>{{$carbon::parse($item->form)->format('M Y')}} -   
                        {{ isset($item->to) ? 
                        $carbon::parse($item->to)->format('M Y')  
                        : 'Up to Now ' }}
                        </p>
                    </div>

                    <div class="timeline-content">
                        <h4>{{$item->companyName}}</h4>
                        <p>{{$item->description}}</p>
                    </div>

                </div> <!-- /timeline-block -->
                @endforeach
                


            </div> <!-- /timeline-wrap -->   			

        </div> <!-- /col-twelve -->
        
    </div> <!-- /resume-timeline -->
   
    <div class="row resume-timeline">

        <div class="col-twelve resume-header">

            <h2>Education</h2>

        </div> <!-- /resume-header -->

        <div class="col-twelve">

            <div class="timeline-wrap">
                @foreach($getEducation as $item)
                <div class="timeline-block">

                    <div class="timeline-ico">
                        <i class="fa fa-graduation-cap"></i>
                    </div>

                    <div class="timeline-header">
                        <h3>{{$item->degree}}</h3>
                        <p>{{$carbon::parse($item->form)->format('M Y')}} -   
                            {{ isset($item->to) ? 
                            $carbon::parse($item->to)->format('M Y')  
                            : 'Up to Now ' }}
                            </p>
                    </div>

                    <div class="timeline-content">
                        <h4>{{$item->universityName}}</h4>
                        <p>| {{$item->collageName}} |</p>
                        <p>{{$item->description}}</p>
                    </div>

                </div>
                @endforeach
                 <!-- /timeline-block -->

            </div> <!-- /timeline-wrap -->   			

        </div> <!-- /col-twelve -->
        
    </div> <!-- /resume-timeline -->
    
</section>