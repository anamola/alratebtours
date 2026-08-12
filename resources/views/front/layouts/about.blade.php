<!DOCTYPE html>
<html lang="en-US">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="google-site-verification" content="LgVNMTEhmpWTOU3DCoXlW-ZRHJC6Vsa4mObtKAN0RN4" />
    <title> Design </title>
    <!--<link rel="Shortcut icon" href="/img/bkng_favicon.png" />-->
    <link rel="profile" href="http://gmpg.org/xfn/11" />

    <link href="//netdna.bootstrapcdn.com/bootstrap/3.0.0/css/bootstrap.min.css" rel="stylesheet" id="bootstrap-css">
    <script src="//netdna.bootstrapcdn.com/bootstrap/3.0.0/js/bootstrap.min.js"></script>
    <script src="//code.jquery.com/jquery-1.11.1.min.js"></script>
    <!------ Include the above in your HEAD tag ---------->

    <link href="//maxcdn.bootstrapcdn.com/font-awesome/4.1.0/css/font-awesome.min.css" rel="stylesheet">
    <link href='https://fonts.googleapis.com/css?family=Roboto' rel='stylesheet'>
</head>

<body class="home page-template-default page page-id-8">



@include('front.layouts.header')

    <!-- Main content -->
    <section class="content">
     	@yield ('content')
    </section>
    <!-- /.content -->



@include('front.layouts.footer')



<script src="{{asset('front/assets/vendor/jquery/jquery-3.3.1.min.js')}}"></script>
<script src="{{asset('front/assets/vendor/timeline/jquery.timelify.js')}}"></script>
<!--<script src="{{asset('front/assets/vendor/loadscreen/js/ju-loading-screen.js')}}"></script>-->
<script src="{{asset('front/assets/vendor/jquery-circle-progress/circle-progress.min.js')}}"></script>
<script src="{{asset('front/assets/vendor/popper/popper.min.js')}}"></script>
<script src="{{asset('front/assets/vendor/bootstrap/js/bootstrap.min.js')}}"></script>
<script src="{{asset('front/assets/vendor/bootstrap/js/bootstrap-4-navbar.js')}}"></script>
<script src="{{asset('front/assets/vendor/owlcarousel/owl.carousel.min.js')}}"></script>
<script src="{{asset('front/assets/vendor/fancybox-master/jquery.fancybox.min.js')}}"></script>
<script src="{{asset('front/assets/vendor/video-background/jquery.mb.YTPlayer.js')}}"></script>
<script src="{{asset('front/assets/vendor/WOW-master/dist/wow.min.js')}}"></script>
<script src="{{asset('front/assets/custom/js/custom.js')}}"></script>

<script>
    const nav = document.querySelector('.fables-navigation');
    let navTop = nav.offsetTop;

    function fixedNav() {
        if (window.scrollY >= navTop) {
            nav.classList.add('fixed');
        } else {
            nav.classList.remove('fixed');
        }
    }

    window.addEventListener('scroll', fixedNav);

    $(".testimonial-content").owlCarousel({
        loop: true,
        items: 2,
        margin: 50,
        dots: true,
        autoplay:true,
        autoplayTimeout:3000,
        autoplayHoverPause:true,
    });




    $('#myModal').on('shown.bs.modal', function () {
        $('#myInput').trigger('focus')
    })
</script>
<script>
    $(".slider").owlCarousel({
        loop: true,
        autoplay: true,
        autoplayTimeout: 2000, //2000ms = 2s;
        autoplayHoverPause: true,
    });



</script>
<script>
    /*----------------slider-----------------*/

    /*----------------slider-----------------*/

    jQuery.fn.liScroll = function(settings) {
        settings = jQuery.extend({
            travelocity: 0.03
        }, settings);
        return this.each(function(){
            var $strip = jQuery(this);
            $strip.addClass("newsticker")
            var stripHeight = 1;
            $strip.find("li").each(function(i){
                stripHeight += jQuery(this, i).outerHeight(true); // thanks to Michael Haszprunar and Fabien Volpi
            });
            var $mask = $strip.wrap("<div class='mask'></div>");
            var $tickercontainer = $strip.parent().wrap("<div class='tickercontainer'></div>");
            var containerHeight = $strip.parent().parent().height();	//a.k.a. 'mask' width
            $strip.height(stripHeight);
            var totalTravel = stripHeight;
            var defTiming = totalTravel/settings.travelocity;	// thanks to Scott Waye
            function scrollnews(spazio, tempo){
                $strip.animate({top: '-='+ spazio}, tempo, "linear", function(){$strip.css("top", containerHeight); scrollnews(totalTravel, defTiming);});
            }
            scrollnews(totalTravel, defTiming);
            $strip.hover(function(){
                    jQuery(this).stop();
                },
                function(){
                    var offset = jQuery(this).offset();
                    var residualSpace = offset.top + stripHeight;
                    var residualTime = residualSpace/settings.travelocity;
                    scrollnews(residualSpace, residualTime);
                });
        });
    };

    $(function(){
        $("ul#ticker01").liScroll();
    });
</script>
<script>
    $(".player").mb_YTPlayer();

    $(".hover").mouseleave(
        function () {
            $(this).removeClass("hover");
        }
    );

</script>
<script>
    (function() {

        var $$ = function(selector, context) {
            var context = context || document;
            var elements = context.querySelectorAll(selector);
            return [].slice.call(elements);
        };

        function _fncSliderInit($slider, options) {
            var prefix = ".fnc-";

            var $slider = $slider;
            var $slidesCont = $slider.querySelector(prefix + "slider__slides");
            var $slides = $$(prefix + "slide", $slider);
            var $controls = $$(prefix + "nav__control", $slider);
            var $controlsBgs = $$(prefix + "nav__bg", $slider);
            var $progressAS = $$(prefix + "nav__control-progress", $slider);

            var numOfSlides = $slides.length;
            var curSlide = 1;
            var sliding = false;
            var slidingAT = +parseFloat(getComputedStyle($slidesCont)["transition-duration"]) * 1000;
            var slidingDelay = +parseFloat(getComputedStyle($slidesCont)["transition-delay"]) * 1000;

            var autoSlidingActive = false;
            var autoSlidingTO;
            var autoSlidingDelay = 5000; // default autosliding delay value
            var autoSlidingBlocked = false;

            var $activeSlide;
            var $activeControlsBg;
            var $prevControl;

            function setIDs() {
                $slides.forEach(function($slide, index) {
                    $slide.classList.add("fnc-slide-" + (index + 1));
                });

                $controls.forEach(function($control, index) {
                    $control.setAttribute("data-slide", index + 1);
                    $control.classList.add("fnc-nav__control-" + (index + 1));
                });

                $controlsBgs.forEach(function($bg, index) {
                    $bg.classList.add("fnc-nav__bg-" + (index + 1));
                });
            };

            setIDs();

            function afterSlidingHandler() {
                $slider.querySelector(".m--previous-slide").classList.remove("m--active-slide", "m--previous-slide");
                $slider.querySelector(".m--previous-nav-bg").classList.remove("m--active-nav-bg", "m--previous-nav-bg");

                $activeSlide.classList.remove("m--before-sliding");
                $activeControlsBg.classList.remove("m--nav-bg-before");
                $prevControl.classList.remove("m--prev-control");
                $prevControl.classList.add("m--reset-progress");
                var triggerLayout = $prevControl.offsetTop;
                $prevControl.classList.remove("m--reset-progress");

                sliding = false;
                var layoutTrigger = $slider.offsetTop;

                if (autoSlidingActive && !autoSlidingBlocked) {
                    setAutoslidingTO();
                }
            };

            function performSliding(slideID) {
                if (sliding) return;
                sliding = true;
                window.clearTimeout(autoSlidingTO);
                curSlide = slideID;

                $prevControl = $slider.querySelector(".m--active-control");
                $prevControl.classList.remove("m--active-control");
                $prevControl.classList.add("m--prev-control");
                $slider.querySelector(prefix + "nav__control-" + slideID).classList.add("m--active-control");

                $activeSlide = $slider.querySelector(prefix + "slide-" + slideID);
                $activeControlsBg = $slider.querySelector(prefix + "nav__bg-" + slideID);

                $slider.querySelector(".m--active-slide").classList.add("m--previous-slide");
                $slider.querySelector(".m--active-nav-bg").classList.add("m--previous-nav-bg");

                $activeSlide.classList.add("m--before-sliding");
                $activeControlsBg.classList.add("m--nav-bg-before");

                var layoutTrigger = $activeSlide.offsetTop;

                $activeSlide.classList.add("m--active-slide");
                $activeControlsBg.classList.add("m--active-nav-bg");

                setTimeout(afterSlidingHandler, slidingAT + slidingDelay);
            };



            function controlClickHandler() {
                if (sliding) return;
                if (this.classList.contains("m--active-control")) return;
                if (options.blockASafterClick) {
                    autoSlidingBlocked = true;
                    $slider.classList.add("m--autosliding-blocked");
                }

                var slideID = +this.getAttribute("data-slide");

                performSliding(slideID);
            };

            $controls.forEach(function($control) {
                $control.addEventListener("click", controlClickHandler);
            });

            function setAutoslidingTO() {
                window.clearTimeout(autoSlidingTO);
                var delay = +options.autoSlidingDelay || autoSlidingDelay;
                curSlide++;
                if (curSlide > numOfSlides) curSlide = 1;

                autoSlidingTO = setTimeout(function() {
                    performSliding(curSlide);
                }, delay);
            };

            if (options.autoSliding || +options.autoSlidingDelay > 0) {
                if (options.autoSliding === false) return;

                autoSlidingActive = true;
                setAutoslidingTO();

                $slider.classList.add("m--with-autosliding");
                var triggerLayout = $slider.offsetTop;

                var delay = +options.autoSlidingDelay || autoSlidingDelay;
                delay += slidingDelay + slidingAT;

                $progressAS.forEach(function($progress) {
                    $progress.style.transition = "transform " + (delay / 1000) + "s";
                });
            }

            $slider.querySelector(".fnc-nav__control:first-child").classList.add("m--active-control");

        };

        var fncSlider = function(sliderSelector, options) {
            var $sliders = $$(sliderSelector);

            $sliders.forEach(function($slider) {
                _fncSliderInit($slider, options);
            });
        };

        window.fncSlider = fncSlider;
    }());

    /* not part of the slider scripts */

    /* Slider initialization
    options:
    autoSliding - boolean
    autoSlidingDelay - delay in ms. If audoSliding is on and no value provided, default value is 5000
    blockASafterClick - boolean. If user clicked any sliding control, autosliding won't start again
    */
    fncSlider(".example-slider", {autoSlidingDelay: 4000});

    var $demoCont = document.querySelector(".demo-cont");

    [].slice.call(document.querySelectorAll(".fnc-slide__action-btn")).forEach(function($btn) {
        $btn.addEventListener("click", function() {
            $demoCont.classList.toggle("credits-active");
        });
    });

    document.querySelector(".demo-cont__credits-close").addEventListener("click", function() {
        $demoCont.classList.remove("credits-active");
    });

    document.querySelector(".js-activate-global-blending").addEventListener("click", function() {
        document.querySelector(".example-slider").classList.toggle("m--global-blending-active");
    });



    $(document).ready(function () {
        $('.dropdown-toggle').mouseover(function() {
            $('.dropdown-menu').show();
        })

        $('.dropdown-toggle').mouseout(function() {
            t = setTimeout(function() {
                $('.dropdown-menu').hide();
            }, 100);

            $('.dropdown-menu').on('mouseenter', function() {
                $('.dropdown-menu').show();
                clearTimeout(t);
            }).on('mouseleave', function() {
                $('.dropdown-menu').hide();
            })
        })
    })



</script>

@yield('script')
</body>
</html>
