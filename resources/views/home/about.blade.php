<section id="about">  

    <div class="row section-intro">
        <div class="col-twelve">

            <h5>About</h5>
            <h1>Let me introduce myself.</h1>

            <div class="intro-info">

                <img src="{{asset('/public/images/'.@$getAbout[0]->profileImage)}}" alt="Profile Picture">

                <p class="lead">{{@$getAbout[0]->description}}</p>
            </div>   			

        </div>   		
    </div> <!-- /section-intro -->

    <div class="row about-content">

        <div class="col-six tab-full">

            <h3>Profile</h3>
            <p>{{@$getAbout[0]->profileInfo}}</p>

            <ul class="info-list">
                <li>
                    <strong>Fullname:</strong>
                    <span>{{@$getAbout[0]->fullName}}</span>
                </li>
                <li>
                    <strong>Birth Date:</strong>
                    <span>{{@$getAbout[0]->birthDate}}</span>
                </li>
                <li>
                    <strong>Job:</strong>
                    <span>{{@$getAbout[0]->job}}</span>
                </li>
                <li>
                    <strong>Website:</strong>
                    <span>{{@$getAbout[0]->website}}</span>
                </li>
                <li>
                    <strong>Email:</strong>
                    <span>{{@$getAbout[0]->email}}</span>
                </li>

            </ul> <!-- /info-list -->

        </div>

        <div class="col-six tab-full">

            <h3>Skills</h3>
            <p>{{@$getAbout[0]->skillsInfo}}</p>

             <ul class="skill-bars">
                @foreach ($getSkills as $skill)
                <li>
                    <div class="progress percent{{$skill->percent}}"><span>{{$skill->percent}}%</span></div>
                    <strong>{{$skill->name}}</strong>
                </li>
                @endforeach 
             </ul> <!-- /skill-bars -->		

        </div>

    </div>

    <div class="row button-section">
        <div class="col-twelve">
            <a href="#contact" title="Hire Me" class="button stroke smoothscroll">Hire Me</a>
            <a href="{{url('/public/images/FatimaKamalCV.pdf')}}" download title="Download CV" class="button button-primary">Download CV</a>
        </div>   		
    </div>

</section>